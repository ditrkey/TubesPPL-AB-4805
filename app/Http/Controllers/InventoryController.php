<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Inventory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InventoryController extends Controller
{
    public function index()
    {
        $inventories = Inventory::latest()->get();
        return view('admin.inventories', compact('inventories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'item_name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'quantity' => 'required|integer|min:0',
            'condition_status' => 'required|in:baik,perbaikan,rusak',
            'storage_location' => 'required|string|max:100',
        ]);

        Inventory::create([
            'user_id' => Auth::id(),
            'item_name' => $request->item_name,
            'category' => $request->category,
            'quantity' => $request->quantity,
            'condition_status' => $request->condition_status,
            'storage_location' => $request->storage_location,
        ]);

        AuditLog::recordLog("Menambah inventaris alat: {$request->item_name} ({$request->quantity} unit)", 'Inventaris');

        return back()->with('success', 'Alat penanggulangan bencana berhasil ditambahkan.');
    }
}