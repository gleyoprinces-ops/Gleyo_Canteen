@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <section class="col-span-1 md:col-span-3 bg-[#600000] p-8 rounded-2xl shadow-lg text-white flex justify-between items-center">
            <div>
                <p class="uppercase text-xs font-bold tracking-widest opacity-70">Inventory Audit</p>
                <h2 class="text-4xl font-extrabold tracking-tight mt-1">Stock Movement History</h2>
                <p class="text-sm opacity-80 mt-1">View all recent inventory arrivals and updates.</p>
            </div>

            <div class="relative">
                <input type="text" id="logSearch" onkeyup="filterLogs()" placeholder="Search product or supplier..." 
                       class="pl-10 pr-4 py-3 bg-white/10 border border-white/20 rounded-xl text-sm text-white placeholder-white/50 focus:ring-2 focus:ring-white focus:outline-none w-64 md:w-80 backdrop-blur-sm transition-all">
            </div>
        </section>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between border-b-4 border-b-[#600000]">
            <div>
                <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block">Total Deliveries</label>
                <div class="text-3xl font-black text-gray-800 mt-1">{{ $stockLogs->count() }}</div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
                <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block">Units Received</label>
                <div class="text-3xl font-black text-[#600000] mt-1">{{ $stockLogs->sum('quantity') }}</div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
                <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block">Latest Supplier</label>
                <div class="text-lg font-black text-gray-800 mt-1">
                    {{ $stockLogs->first()->supplier_name ?? 'N/A' }}
                </div>
            </div>
        </div>
        <section class="col-span-1 md:col-span-3 bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-[11px] font-bold text-gray-400 uppercase tracking-widest border-b border-gray-100">
                            <th class="pb-4 px-2">Timestamp</th>
                            <th class="pb-4 px-2">Product Name</th>
                            <th class="pb-4 px-2">Ref Number</th>
                            <th class="pb-4 px-2">Supplier</th>
                            <th class="pb-4 px-2 text-right">Qty Added</th>
                        </tr>
                    </thead>

                    <tbody id="logTable" class="divide-y divide-gray-50">
                        @forelse($stockLogs as $log)
                        <tr class="hover:bg-gray-50/50 transition-all group">
                            <td class="py-5 px-2">
                                <span class="text-xs text-gray-500 font-medium">
                                    {{ \Carbon\Carbon::parse($log->created_at)->format('M d, Y') }}
                                </span>
                                <span class="block text-[10px] text-gray-400">
                                    {{ \Carbon\Carbon::parse($log->created_at)->format('h:i A') }}
                                </span>
                            </td>

                            <td class="py-5 px-2">
                                <div class="font-bold text-gray-800 group-hover:text-[#600000] transition-colors">
                                    {{ $log->product_name }}
                                </div>
                            </td>

                            <td class="py-5 px-2 text-sm">
                                <span class="bg-gray-100 text-gray-600 px-2 py-1 rounded font-mono text-[11px] font-bold">
                                    #{{ $log->delivery_reference }}
                                </span>
                            </td>

                            <td class="py-5 px-2 text-sm text-gray-600 font-medium">
                                {{ $log->supplier_name }}
                            </td>

                            <td class="py-5 px-2 text-right font-black text-[#600000]">
                                +{{ $log->quantity }}
                            </td>
                        </tr>
                        @empty

                        <tr>
                            <td colspan="5" class="py-20 text-center">
                                <div class="text-gray-300 font-medium italic text-lg">No stock logs found.</div>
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
function filterLogs() 
{
    let input = document.getElementById("logSearch");
    let filter = input.value.toUpperCase();
    let tr = document.getElementById("logTable").getElementsByTagName("tr");
    for (let i = 0; i < tr.length; i++) {
        let txt = tr[i].innerText.toUpperCase();
        tr[i].style.display = txt.indexOf(filter) > -1 ? "" : "none";
    }
}
</script>
@endsection