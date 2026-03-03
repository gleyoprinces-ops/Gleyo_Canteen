@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <section class="col-span-1 md:col-span-3 bg-[#600000] p-8 rounded-2xl shadow-lg text-white flex justify-between items-center">
            <div>
                <p class="uppercase text-xs font-bold tracking-widest opacity-70">Inventory Dashboard</p>
                <h2 class="text-4xl font-extrabold tracking-tight mt-1">Stock Masterlist</h2>
            </div>
            
            <div class="hidden md:block text-right">
                <span class="text-[10px] font-bold uppercase tracking-widest opacity-60">Inventory Status</span>
                <div class="text-2xl font-black">Active</div>
            </div>
        </section>
        
        <div class="md:col-span-1 space-y-6">
            <section class="bg-[#fffcf0] p-6 rounded-2xl shadow-sm border border-[#e5c100]/30">
                <h3 class="text-lg font-bold text-[#600000] mb-4 flex items-center">
                    Record Delivery
                </h3>
                
                <form action="{{ route('stock.receive') }}" method="POST" class="space-y-3">
                    @csrf
                    <select name="product_id" required class="w-full p-3 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#600000] focus:outline-none text-sm appearance-none">
                        <option value="">Select Product...</option>
                        @foreach($products as $product)
                        <option value="{{ $product->id }}">{{ $product->product_name }}</option>
                        @endforeach
                    </select>
                    
                    <select name="supplier_id" required class="w-full p-3 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#600000] focus:outline-none text-sm appearance-none">
                        <option value="">Select Supplier...</option>
                        @foreach(\App\Models\Supplier::all() as $supplier)
                        <option value="{{ $supplier->id }}">{{ $supplier->supplier_name }}</option>
                        @endforeach
                    </select>
                    
                    <div class="grid grid-cols-2 gap-3">
                        <input type="text" name="delivery_reference" placeholder="Ref #" required class="w-full p-3 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#600000] focus:outline-none text-sm">
                        <input type="number" name="quantity" placeholder="Qty" min="1" required class="w-full p-3 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#600000] focus:outline-none text-sm">
                    </div>
                    
                    <button type="submit" class="w-full bg-[#600000] text-white font-bold py-3 rounded-xl hover:bg-black transition-all shadow-md">
                        Update Stock Level
                    </button>
                </form>
            </section>
        
            <section class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 border-t-4 border-t-green-600">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                    Quick Sale
                </h3>
            
                <form action="{{ route('sales.store') }}" method="POST" class="space-y-3">
                    @csrf
                
                    <select name="product_id" required class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-green-600 focus:outline-none text-sm appearance-none">
                        <option value="">Select Item...</option>
                        @foreach($products as $product)
                        <option value="{{ $product->id }}">{{ $product->product_name }} ({{ $product->current_stock }} left)</option>
                        @endforeach
                    </select>
                
                    <div class="flex gap-2">
                        <input type="number" name="quantity" placeholder="Qty" min="1" required class="flex-1 p-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-green-600 focus:outline-none text-sm">
                        <button type="submit" class="bg-green-600 text-white font-bold px-6 rounded-xl hover:bg-green-700 transition-all shadow-sm">Process</button>
                    </div>
                </form>
            </section>

            <section class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                    New Product
                </h3>
                
                <form action="{{ route('products.store') }}" method="POST" class="space-y-3">
                    @csrf
                    <input type="text" name="product_code" placeholder="Product Code" required class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#600000] focus:outline-none text-sm">
                    <input type="text" name="product_name" placeholder="Description/Name" required class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#600000] focus:outline-none text-sm">
                    
                    <div class="grid grid-cols-2 gap-3">
                        <input type="number" step="0.01" name="price" placeholder="Price (₱)" required class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#600000] focus:outline-none text-sm">
                    </div>
                    
                    <button type="submit" class="w-full bg-gray-800 text-white font-bold py-3 rounded-xl hover:bg-black transition-all">Add to Masterlist</button>
                </form>
            </section>
        </div>
    
        <section class="md:col-span-2 bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col h-fit">
    <div class="flex justify-between items-center mb-6">
        <h3 class="text-xl font-bold text-gray-800 underline decoration-[#600000] decoration-4 underline-offset-8">Stock Masterlist</h3>
    
        <div class="relative">
            <input type="text" id="searchInput" onkeyup="filterTable()" placeholder="Search products..." 
            class="pl-10 pr-4 py-2 bg-gray-50 border border-gray-200 rounded-full text-sm focus:ring-2 focus:ring-[#600000] focus:outline-none w-48 md:w-64 transition-all">
        </div>
    </div>

    <div class="overflow-y-auto max-h-[850px] pr-2 custom-scrollbar">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-separate border-tools-0">
                <thead class="sticky top-0 bg-white z-10"> <tr class="text-[11px] font-bold text-gray-400 uppercase tracking-widest border-b border-gray-50">
                        <th class="pb-3 px-2 bg-white">Code</th>
                        <th class="pb-3 px-2 bg-white">Description</th>
                        <th class="pb-3 px-2 bg-white">Price</th>
                        <th class="pb-3 px-2 bg-white">Level</th>
                        <th class="pb-3 px-2 text-right bg-white">Action</th>
                    </tr>
                </thead>
            
                <tbody id="productTable" class="divide-y divide-gray-50">
                    @foreach($products as $product)
                    <tr class="hover:bg-gray-50/50 transition-all group">
                        <td class="py-4 px-2 text-sm font-bold text-[#600000]">{{ $product->product_code }}</td>
                        <td class="py-4 px-2 text-sm font-medium text-gray-700">{{ $product->product_name }}</td>
                        <td class="py-4 px-2 text-sm font-bold">₱{{ number_format($product->price, 2) }}</td>
                        <td class="py-4 px-2">
                            <span class="px-3 py-1 rounded-full text-[10px] font-black tracking-tighter {{ $product->current_stock <= 5 ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }}">
                                {{ $product->current_stock }} {{ $product->current_stock <= 5 ? 'LOW' : 'HIGH' }}
                            </span>
                        </td>
                    
                        <td class="py-4 px-2 text-right space-x-2">
                                <a href="{{ route('products.show', $product->id) }}" class="text-[#600000] hover:underline text-xs font-bold uppercase">View Detail</a>
                                
                                <a href="{{ route('products.edit', $product->id) }}" class="text-blue-500 hover:text-blue-700 text-xs font-bold uppercase">Edit</a>
                                
                                <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="button" onclick="confirmDelete(this.closest('form'))" class="text-gray-300 hover:text-red-600 text-xs font-bold uppercase transition-colors">Delete</button>
                                </form>
                            </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    </section>
    
        <div class="md:col-span-1 bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
            <label class="text-xs font-bold text-gray-400 uppercase tracking-widest leading-none">Total Units</label>
            <div class="text-3xl font-black text-gray-800 leading-none">{{ $products->sum('current_stock') }}</div>
        </div>

        <div class="md:col-span-2 bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between border-r-4 border-r-[#600000]">
            <label class="text-xs font-bold text-gray-400 uppercase tracking-widest leading-none">Total Inventory Value</label>
            <div class="text-3xl font-black text-[#600000] leading-none">₱{{ number_format($products->sum(fn($p) => $p->current_stock * $p->price), 2) }}</div>
        </div>
    </div>
</div>

<div id="confirmModal" class="fixed inset-0 z-[100] hidden flex items-center justify-center bg-black/60 backdrop-blur-sm">
    <div class="bg-[#fffcf0] w-full max-w-md p-8 rounded-3xl shadow-2xl border border-[#e5c100]/30 text-center">
        <div class="w-20 h-20 bg-red-100 text-[#600000] rounded-full flex items-center justify-center mx-auto mb-6">
            <span class="text-3xl">⚠</span>
        </div>
        <h3 class="text-2xl font-black text-[#600000] uppercase tracking-tight mb-3">Confirm Deletion</h3>
        <p class="text-sm text-gray-600 font-medium mb-10 px-4 leading-relaxed">This will permanently remove the item from the stock masterlist. This action cannot be undone.</p>
        <div class="flex gap-4">
            <button onclick="closeModal()" class="flex-1 px-6 py-4 rounded-2xl bg-gray-200 text-gray-700 font-bold uppercase text-xs tracking-widest hover:bg-gray-300 transition-all">Cancel</button>
            <button id="finalDeleteBtn" class="flex-1 px-6 py-4 rounded-2xl bg-[#600000] text-white font-bold uppercase text-xs tracking-widest hover:bg-black transition-all shadow-lg">Delete</button>
        </div>
    </div>
</div>

<script>
let activeForm = null;

function confirmDelete(form) {
    activeForm = form;
    document.getElementById('confirmModal').classList.remove('hidden');
}

function closeModal() {
    document.getElementById('confirmModal').classList.add('hidden');
    activeForm = null;
}

document.getElementById('finalDeleteBtn').addEventListener('click', function() {
    if (activeForm) {
        activeForm.submit();
    }
});

function filterTable() {
    let input = document.getElementById("searchInput");
    let filter = input.value.toUpperCase();
    let table = document.getElementById("productTable");
    let tr = table.getElementsByTagName("tr");

    for (let i = 0; i < tr.length; i++) {
        let codeCol = tr[i].getElementsByTagName("td")[0];
        let nameCol = tr[i].getElementsByTagName("td")[1];
        if (codeCol || nameCol) {
            let txt = (codeCol.textContent || codeCol.innerText) + (nameCol.textContent || nameCol.innerText);
            tr[i].style.display = txt.toUpperCase().indexOf(filter) > -1 ? "" : "none";
        }
    }
}
</script>

@endsection