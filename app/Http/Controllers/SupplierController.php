<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index() 
    {
        $suppliers = Supplier::all();

        return view('suppliers.index', compact('suppliers'));
    }

    public function store(Request $request) 
    {
        $request->validate
        ([
            'supplier_code' => 'required|unique:suppliers',
            'supplier_name' => 'required',
            'contact_email' => 'required|email|unique:suppliers',
            'contact_number' => 'required'
        ]);
        
        Supplier::create($request->all());

        return redirect()->back()->with('success', 'Supplier added!');
    }

    public function destroy(Supplier $supplier) 
    {
        $supplier->delete();

        return redirect()->back()->with('success', 'Supplier deleted successfully!');
    }
    
    public function show($id)
    {
        $supplier = \App\Models\Supplier::with(['products' => function($query) 
        {
            $query->withPivot('quantity', 'delivery_reference', 'created_at')->latest('stock_entries.created_at');
        }
        ])->findOrFail($id);

    return view('suppliers.show', compact('supplier'));
}
}