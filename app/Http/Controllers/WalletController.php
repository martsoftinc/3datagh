<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;


class WalletController extends Controller
{
      // Load wallet page
    public function index()
    {
        $recentTransactions = Transaction::where('user_id', auth()->id())
            ->where('type', 'credit')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
            
        return view('user.payments.wallet', compact('recentTransactions'));
    }

    // Initialize Paystack payment
    public function initializePayment(Request $request)
{
    $request->validate([
        'amount' => 'required|numeric|min:1|max:5000'
    ]);

    // Calculate transaction fee (3%)
    $originalAmount = $request->amount;
    $transactionFee = $originalAmount * 0.03;
    $totalAmount = round($originalAmount + $transactionFee, 2);
    $amountInKobo = $totalAmount * 100;

    $reference = 'TXN_' . Str::random(15);
    
    // Create pending transaction (store only original amount)
    Transaction::create([
        'user_id' => auth()->id(),
        'amount' => $originalAmount, // Only the amount that will be credited
        'reference' => $reference,
        'type' => 'credit',
        'status' => 'pending',
        'metadata' => [] // Empty metadata
    ]);

    // Paystack API call
    $response = Http::withToken(config('services.paystack.secret_key'))
        ->post('https://api.paystack.co/transaction/initialize', [
            'email' => auth()->user()->email,
            'amount' => $amountInKobo,
            'reference' => $reference,
            'callback_url' => route('payment.callback')
        ]);

    if ($response->successful()) {
        return response()->json([
            'success' => true,
            'message' => "Payment initialized successfully. Total amount including 3% fee: {$totalAmount}",
            'data' => $response->json()['data']
        ]);
    }

    return response()->json([
        'success' => false,
        'message' => 'Failed to initialize payment'
    ], 500);
}



    // Paystack callback/webhook handler
    public function handleCallback(Request $request)
    {
        $reference = $request->reference;
        
        if (!$reference) {
            return redirect()->route('load-wallet')
                ->with('error', 'Invalid payment reference');
        }

        // Verify payment with Paystack
        $verify = Http::withToken(config('services.paystack.secret_key'))
            ->get("https://api.paystack.co/transaction/verify/{$reference}");

        if ($verify->successful() && $verify->json()['status']) {
            $data = $verify->json()['data'];
            
            if ($data['status'] === 'success') {
                $transaction = Transaction::where('reference', $reference)->first();
                
                if ($transaction && $transaction->status === 'pending') {
                    // Update transaction status
                    $transaction->update([
                        'status' => 'completed',
                        'metadata' => array_merge($transaction->metadata ?? [], [
                            'paystack_data' => $data,
                            'verified_at' => now()
                        ])
                    ]);

                    // Update user balance
                    $user = User::find($transaction->user_id);
                    $user->increment('balance', $transaction->amount);

                    return redirect()->route('load-wallet')
                        ->with('success', 'Payment successful! Your wallet has been credited with ₵' . number_format($transaction->amount, 2));
                }
            }
        }

        // Mark transaction as failed
        Transaction::where('reference', $reference)
            ->update(['status' => 'failed']);

        return redirect()->route('load-wallet')
            ->with('error', 'Payment failed or could not be verified');
    }

    // Webhook for Paystack (for real-time updates)
    public function webhook(Request $request)
    {
        $signature = $request->header('x-paystack-signature');
        $payload = $request->getContent();
        
        // Verify webhook signature
        if ($this->verifyWebhookSignature($signature, $payload)) {
            $event = json_decode($payload, true);
            
            if ($event['event'] === 'charge.success') {
                $data = $event['data'];
                $reference = $data['reference'];
                
                $transaction = Transaction::where('reference', $reference)->first();
                
                if ($transaction && $transaction->status === 'pending') {
                    $transaction->update([
                        'status' => 'completed',
                        'metadata' => array_merge($transaction->metadata ?? [], [
                            'webhook_data' => $data,
                            'processed_at' => now()
                        ])
                    ]);

                    $user = User::find($transaction->user_id);
                    $user->increment('balance', $transaction->amount);
                }
            }
            
            return response()->json(['status' => 'success']);
        }
        
        return response()->json(['status' => 'invalid signature'], 400);
    }

    private function verifyWebhookSignature($signature, $payload)
    {
        $hash = hash_hmac('sha512', $payload, config('services.paystack.secret_key'));
        return hash_equals($hash, $signature);
    }
}
