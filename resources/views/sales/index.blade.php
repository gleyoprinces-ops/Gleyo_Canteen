@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <section class="col-span-1 md:col-span-3 bg-[#fffcf0] p-6 rounded-2xl shadow-sm border border-[#e5c100]/30">
            <h3 class="text-sm font-bold text-[#600000] uppercase tracking-widest mb-4 flex items-center">
                New Transaction
            </h3>
            <form action="{{ route('sales.store') }}" method="POST" class="flex flex-col md:flex-row gap-4 items-end">
                @csrf
                <div class="flex-grow w-full">
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1 ml-1">Select Item</label>
                    <select name="product_id" required class="w-full p-3 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#600000] focus:outline-none text-sm shadow-sm appearance-none">
                        <option value="">Choose a product...</option>
                        @foreach(\App\Models\Product::all() as $product)
                            <option value="{{ $product->id }}">{{ $product->product_name }} (₱{{ number_format($product->price, 2) }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="w-full md:w-32">
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1 ml-1">Qty</label>
                    <input type="number" name="quantity" min="1" required class="w-full p-3 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#600000] focus:outline-none text-sm shadow-sm">
                </div>

                <button type="submit" class="w-full md:w-48 bg-[#600000] text-white font-bold py-3 px-6 rounded-xl hover:bg-black transition-all shadow-md active:scale-95">
                    Confirm Sale
                </button>
            </form>
        </section>

        <div class="bg-[#600000] p-6 rounded-2xl shadow-lg flex items-center justify-between text-white">
            <div>
                <label class="text-[10px] font-bold uppercase tracking-widest opacity-70">Today's Revenue</label>
                <div class="text-3xl font-black text-[#e5c100] mt-1">₱{{ number_format($sales->sum('total_price'), 2) }}</div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
                <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block">Transactions</label>
                <div class="text-3xl font-black text-gray-800 mt-1">{{ $sales->count() }}</div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
                <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block">Items Sold</label>
                <div class="text-3xl font-black text-gray-800 mt-1">{{ $sales->sum('quantity') }}</div>
            </div>
        </div>

        <section class="col-span-1 md:col-span-3 bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
            <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
                <div>
                    <h3 class="text-2xl font-bold text-gray-800">Daily Sales Log</h3>
                    <p class="text-xs text-gray-400 mt-1">Real-time tracking of today's register activity.</p>
                </div>

                <div class="relative">
                    <input type="text" id="salesSearch" onkeyup="filterSales()" placeholder="Search transactions..." 
                    class="pl-10 pr-4 py-2 bg-gray-50 border border-gray-200 rounded-full text-sm focus:ring-2 focus:ring-[#600000] focus:outline-none w-64 transition-all">
                </div>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-[11px] font-bold text-gray-400 uppercase tracking-widest border-b border-gray-100">
                            <th class="pb-4 px-2">Time</th>
                            <th class="pb-4 px-2">Product</th>
                            <th class="pb-4 px-2">Unit Price</th>
                            <th class="pb-4 px-2">Qty Sold</th>
                            <th class="pb-4 px-2 text-right">Subtotal</th>
                        </tr>
                    </thead>

                    <tbody id="salesTable" class="divide-y divide-gray-50">
                        @forelse($sales as $sale)
                        <tr class="hover:bg-gray-50/50 transition-all group text-sm">
                            <td class="py-5 px-2 text-gray-400 font-medium">
                                {{ $sale->created_at->format('h:i A') }}
                            </td>

                            <td class="py-5 px-2">
                                <div class="font-bold text-gray-800 group-hover:text-[#600000] transition-colors">
                                    {{ $sale->product->product_name }}
                                </div>
                            </td>

                            <td class="py-5 px-2 text-gray-500">
                                ₱{{ number_format($sale->product->price, 2) }}
                            </td>

                            <td class="py-5 px-2">
                                <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-md font-bold text-xs">
                                    {{ $sale->quantity }}
                                </span>
                            </td>

                            <td class="py-5 px-2 text-right font-black text-[#600000]">
                                ₱{{ number_format($sale->total_price, 2) }}
                            </td>
                        </tr>
                        @empty

                        <tr>
                            <td colspan="5" class="py-20 text-center">
                                <div class="text-gray-300 font-medium italic">No sales recorded yet for today.</div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>

<script>
function filterSales() 
{
    let input = document.getElementById("salesSearch");
    let filter = input.value.toUpperCase();
    let tr = document.getElementById("salesTable").getElementsByTagName("tr");
    for (let i = 0; i < tr.length; i++) {
        let txt = tr[i].innerText.toUpperCase();
        tr[i].style.display = txt.indexOf(filter) > -1 ? "" : "none";
    }
}
</script>
@endsection