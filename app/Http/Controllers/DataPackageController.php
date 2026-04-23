<?php

namespace App\Http\Controllers;

use App\Models\DataPackage;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class DataPackageController extends Controller
{
    public function index()
    {
        $packages = DataPackage::orderBy('sort_order')->get();
        $networks = DataPackage::getNetworks();
        //$types = DataPackage::getTypes();
        
       return view('admin.data-packages.index', [
                    'packages' => $packages,
                    'networks' => $networks,
                    'users'    => collect(),
                ]);
    }



    public function create()
    {
        $networks = DataPackage::getNetworks();
        //$types = DataPackage::getTypes();
        
        return view('admin.data-packages.create', [ 
            'networks' => $networks,
            'users'    => collect(),
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'network' => 'required|in:mtn,telecel,airteltigo,',
            #'name' => 'required|string|max:255',
            'size' => 'required|string|max:50',
            'price' => 'required|numeric|min:0',
            'volume' => 'required|string|max:50',
            #'type' => 'required|in:regular,bigtime,ishare',
            'description' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $lastOrder = DataPackage::max('sort_order') ?? 0;

        DataPackage::create([
            'network' => $request->network,
            #'name' => $request->name,
            'size' => $request->size,
            'price' => $request->price,
            'volume' => $request->volume,
            //'type' => $request->type,
            'description' => $request->description,
            'is_active' => $request->boolean('is_active'),
            'sort_order' => $lastOrder + 1
        ]);

        return redirect()->route('data-packages.index')
            ->with('success', 'Data package created successfully.');
    }

    public function edit(DataPackage $dataPackage)
    {
        $networks = DataPackage::getNetworks();
        //$types = DataPackage::getTypes();
        
        return view('admin.data-packages.edit',[
                'users'    => collect(),
                'networks' => $networks,
                'dataPackage' => $dataPackage
        ]);
    }

    public function update(Request $request, DataPackage $dataPackage)
    {
        $validator = Validator::make($request->all(), [
            'network' => 'required|in:mtn,telecel,airtel,airteltigo',
            #'name' => 'required|string|max:255',
            'size' => 'required|string|max:50',
            'price' => 'required|numeric|min:0',
            'volume' => 'required|string|max:100',
            #'type' => 'required|in:regular,bigtime,ishare',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
            'sort_order' => 'integer'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $dataPackage->update([
            'network' => $request->network,
            'name' => $request->name,
            'size' => $request->size,
            'price' => $request->price,
            'volume' => $request->volume,
            #'type' => $request->type,
            'description' => $request->description,
            'is_active' => $request->boolean('is_active'),
            'sort_order' => $request->sort_order ?? $dataPackage->sort_order
        ]);

        return redirect()->route('data-packages.index')
            ->with('success', 'Data package updated successfully.');
    }

    public function destroy(DataPackage $dataPackage)
    {
        $dataPackage->delete();
        
        return redirect()->route('data-packages.index')
            ->with('success', 'Data package deleted successfully.');
    }

    public function toggleStatus(DataPackage $dataPackage)
    {
        $dataPackage->update([
            'is_active' => !$dataPackage->is_active
        ]);
        
        return response()->json([
            'success' => true,
            'is_active' => $dataPackage->is_active,
            'message' => 'Status updated successfully.'
        ]);
    }

    public function reorder(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*.id' => 'required|exists:data_packages,id',
            'items.*.sort_order' => 'required|integer'
        ]);

        foreach ($request->items as $item) {
            DataPackage::where('id', $item['id'])->update(['sort_order' => $item['sort_order']]);
        }

        return response()->json(['success' => true]);
    }

    // API Methods for frontend
    public function apiIndex()
    {
        $packages = DataPackage::active()->ordered()->get();
        
        return response()->json([
            'success' => true,
            'data' => $packages
        ]);
    }

    public function apiByNetwork($network)
    {
        $packages = DataPackage::active()
            ->byNetwork($network)
            ->ordered()
            ->get();
        
        return response()->json([
            'success' => true,
            'data' => $packages
        ]);
    }

    public function apiByNetworkAndType($network, $type)
    {
        $packages = DataPackage::active()
            ->byNetwork($network)
            ->byType($type)
            ->ordered()
            ->get();
        
        return response()->json([
            'success' => true,
            'data' => $packages
        ]);
    }
}