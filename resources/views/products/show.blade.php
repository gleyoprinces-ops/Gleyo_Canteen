@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <section class="col-span-1 md:col-span-3 bg-[#600000] p-8 rounded-2xl shadow-lg text-white flex justify-between items-center">
            <div>
                <p class="uppercase text-xs font-bold tracking-widest opacity-70">Product Detail View</p>
                <h2 class="text-4xl font-extrabold tracking-tight mt-1">{{ $product->product_name }}</h2>
                <p class="text-sm opacity-80 mt-1 font-mono">Code: {{ $product->product_code }}</p>
            </div>
            
            <div class="text-right">
                <a href="{{ route('products.index') }}" class="bg-white/10 hover:bg-white/20 px-4 py-2 rounded-lg text-xs font-bold transition-all border border-white/20">
                    ← Back to Inventory
                </a>
            </div>
        </section>
        
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 border-b-4 border-b-[#600000]">
            <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Current Stock Level</label>
            <div class="text-4xl font-black text-gray-800 mt-1">{{ $product->current_stock }}</div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Unit Price</label>
            <div class="text-4xl font-black text-gray-800 mt-1">₱{{ number_format($product->price, 2) }}</div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Total Deliveries</label>
            <div class="text-4xl font-black text-gray-800 mt-1">{{ $product->suppliers->count() }}</div>
        </div>

        <section class="col-span-1 md:col-span-3 bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
            <h3 class="text-xl font-bold text-gray-800 mb-6">Delivery & Supplier History</h3>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-[11px] font-bold text-gray-400 uppercase tracking-widest border-b border-gray-100">
                            <th class="pb-4 px-2">Date Received</th>
                            <th class="pb-4 px-2">Supplier Name</th>
                            <th class="pb-4 px-2">Reference</th>
                            <th class="pb-4 px-2 text-right">Quantity Delivered</th>
                        </tr>
                    </thead>
                    
                    <tbody class="divide-y divide-gray-50">
                        @forelse($product->suppliers as $supplier)
                        <tr class="hover:bg-gray-50/50 transition-all">
                            <td class="py-5 px-2 text-sm text-gray-500">
                                {{ $supplier->pivot->created_at->format('M d, Y') }}
                            </td>

                            <td class="py-5 px-2">
                                <div class="font-bold text-[#600000] hover:underline uppercase text-sm">
                                    <a href="{{ route('suppliers.show', $supplier->id) }}">
                                        {{ $supplier->supplier_name }}
                                    </a>
                                </div>
                                
                                <div class="text-[10px] text-gray-400 italic">Code: {{ $supplier->supplier_code }}</div>
                            </td>

                            <td class="py-5 px-2">
                                <span class="bg-gray-100 text-gray-600 px-2 py-1 rounded font-mono text-[11px] font-bold">
                                    #{{ $supplier->pivot->delivery_reference }}
                                </span>
                            </td>

                            <td class="py-5 px-2 text-right font-black text-[#600000]">
                                +{{ $supplier->pivot->quantity }}
                            </td>
                        </tr>
                        @empty
                        
                        <tr>
                            <td colspan="4" class="py-20 text-center text-gray-300 font-medium italic">
                                No delivery records found for this product.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>
@endsection