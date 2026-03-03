@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <section class="col-span-1 md:col-span-3 bg-[#600000] p-8 rounded-2xl shadow-lg flex justify-between items-center text-white">
            <div>
                <p class="uppercase text-xs font-bold tracking-widest opacity-70">Supplier Profile</p>
                <h2 class="text-4xl font-extrabold tracking-tight mt-1">{{ $supplier->supplier_name }}</h2>
            </div>

            <a href="{{ route('suppliers.index') }}" class="px-5 py-2.5 bg-white/10 hover:bg-white/20 border border-white/20 text-white rounded-lg transition-all text-sm font-semibold backdrop-blur-sm">
                ← Back to List
            </a>
        </section>

        <section class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 border-b-4 border-b-[#600000]">
            <div class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Supplier Code</div>
            <div class="text-2xl font-black mt-1 text-gray-800">{{ $supplier->supplier_code }}</div>
        </section>

        <section class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <div class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Email Address</div>
            <div class="text-lg font-semibold mt-1 text-[#600000] truncate">{{ $supplier->contact_email }}</div>
        </section>

        <section class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <div class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Contact Number</div>
            <div class="text-2xl font-black mt-1 text-gray-800">{{ $supplier->contact_number }}</div>
        </section>

        <section class="col-span-1 md:col-span-3 bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
            <div class="flex justify-between items-center mb-8 pb-6 border-b border-gray-50">
                <div>
                    <h3 class="text-2xl font-bold text-[#600000]">Stock Delivery History</h3>
                    <p class="text-sm text-gray-400 mt-1">Detailed log of all products supplied by this supplier.</p>
                </div>

                <div class="text-right bg-gray-50 px-6 py-3 rounded-xl border border-gray-100">
                    <span class="text-[10px] font-bold text-gray-400 uppercase block tracking-widest">Records Found</span>
                    <div class="text-3xl font-black text-gray-800 leading-none mt-1">{{ $supplier->products->count() }}</div>
                </div>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-[11px] font-bold text-gray-400 uppercase tracking-widest">
                            <th class="pb-4 px-2">Delivery Ref</th>
                            <th class="pb-4 px-2">Product Name</th>
                            <th class="pb-4 px-2">Qty</th>
                            <th class="pb-4 px-2 text-right">Date Received</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-50">
                        @forelse($supplier->products as $product)
                        <tr class="group hover:bg-gray-50/50 transition-all">
                            <td class="py-5 px-2 font-mono font-bold text-gray-500 text-sm italic">
                                #{{ $product->pivot->delivery_reference }}
                            </td>

                            <td class="py-5 px-2">
                                <div class="font-bold text-gray-800 group-hover:text-[#600000] transition-colors">{{ $product->product_name }}</div>
                                <div class="text-[10px] text-gray-400 font-medium tracking-tight">{{ $product->product_code }}</div>
                            </td>

                            <td class="py-5 px-2">
                                <span class="bg-red-50 text-[#600000] px-3 py-1 rounded-md text-xs font-bold border border-red-100">
                                    {{ $product->pivot->quantity }} units
                                </span>
                            </td>

                            <td class="py-5 px-2 text-right text-sm text-gray-500 font-medium">
                                {{ $product->pivot->created_at->format('M d, Y') }}
                            </td>
                        </tr>
                        @empty

                        <tr>
                            <td colspan="4" class="py-20 text-center">
                                <div class="text-gray-300 font-medium italic">No delivery history found for this supplier.</div>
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