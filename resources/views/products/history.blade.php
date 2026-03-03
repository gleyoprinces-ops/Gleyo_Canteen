@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <section class="bg-[#600000] p-8 rounded-2xl shadow-lg text-white mb-8 flex justify-between items-center">
        <div>
            <p class="uppercase text-[10px] font-bold tracking-widest opacity-70">Audit Logs</p>
            <h2 class="text-4xl font-extrabold tracking-tight mt-1">Stock Delivery History</h2>
            <p class="text-sm opacity-80 mt-1 font-medium italic">Verified log of all incoming canteen supplies.</p>
        </div>

        <a href="{{ route('products.index') }}" class="bg-white/10 hover:bg-white/20 px-6 py-2 rounded-xl text-xs font-bold transition-all border border-white/10 backdrop-blur-sm">
            ← Back to Inventory
        </a>
    </section>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-gray-50 text-[11px] font-bold text-gray-400 uppercase tracking-widest">
                    <th class="py-4 px-6">Date</th>
                    <th class="py-4 px-6">Reference ID</th>
                    <th class="py-4 px-6">Product Item</th>
                    <th class="py-4 px-6">Supplier Source</th>
                    <th class="py-4 px-6 text-right">Qty Received</th>
                </tr>
            </thead>
            
            <tbody class="divide-y divide-gray-100">
                @foreach($products as $product)
                @foreach($product->suppliers as $delivery)
                <tr class="hover:bg-gray-50/50 transition-colors">
                    <td class="py-4 px-6 text-sm text-gray-500">
                        {{ $delivery->pivot->created_at->format('M d, Y') }}
                        <span class="text-[10px] block opacity-50">{{ $delivery->pivot->created_at->format('h:i A') }}</span>
                    </td>
                    
                    <td class="py-4 px-6">
                        <span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-md font-mono text-xs font-bold border border-gray-200">
                            #{{ $delivery->pivot->delivery_reference }}
                        </span>
                    </td>
                    
                    <td class="py-4 px-6">
                        <div class="font-bold text-gray-800 uppercase text-sm">{{ $product->product_name }}</div>
                        <div class="text-[10px] text-gray-400 font-medium">Code: {{ $product->product_code }}</div>
                    </td>
                    
                    <td class="py-4 px-6">
                        <div class="text-sm font-semibold text-[#600000]">{{ $delivery->supplier_name }}</div>
                    </td>
                    
                    <td class="py-4 px-6 text-right">
                        <span class="text-lg font-black text-green-600">+{{ $delivery->pivot->quantity }}</span>
                    </td>
                </tr>
                @endforeach
                @endforeach
            </tbody>
        </table>

        @if($products->isEmpty())
            <div class="py-20 text-center">
                <p class="text-gray-400 italic">No delivery history found.</p>
            </div>
        @endif
    </div>
</div>
@endsection