<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class HubnetWebhookController extends Controller
{
    public function handleWebhook(Request $request)
    {
        // Log the incoming webhook for debugging
        Log::info('Hubnet Webhook Received', $request->all());
        
        // Get the reference (your transaction_id)
        $reference = $request->input('reference');
        
        // Find the order by transaction_id
        $order = Order::where('transaction_id', $reference)->first();
        
        if (!$order) {
            Log::warning('Order not found for reference: ' . $reference);
            return response()->json([
                'status' => false,
                'message' => 'Order not found'
            ], 404);
        }
        
        // Check the transaction status from webhook
        // Based on your API documentation sample response
        $statusCode = $request->input('code');
        $message = $request->input('message');
        $dataStatus = $request->input('data.status');
        $dataMessage = $request->input('data.message');
        
        // Determine order status
        if ($statusCode === '0000' || $dataStatus === true) {
            // Transaction successful
            $order->status = 'completed';
            $order->notes = 'Transaction completed successfully via webhook';
        } else {
            // Transaction failed
            $order->status = 'failed';
            $order->notes = 'Transaction failed: ' . ($message ?? $dataMessage ?? 'Unknown error');
        }
        
        // Store additional webhook data if needed
        $order->api_transaction_id = $request->input('transaction_id', $order->api_transaction_id);
        $order->api_payment_id = $request->input('payment_id', $order->api_payment_id);
        
        $order->save();
        
        Log::info('Order updated via webhook', [
            'order_id' => $order->id,
            'transaction_id' => $reference,
            'new_status' => $order->status
        ]);
        
        return response()->json([
            'status' => true,
            'message' => 'Webhook processed successfully'
        ]);
    }
}