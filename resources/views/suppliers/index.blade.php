@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <section class="col-span-1 md:col-span-3 bg-[#600000] p-8 rounded-2xl shadow-lg text-white flex justify-between items-center">
            <div>
                <p class="uppercase text-xs font-bold tracking-widest opacity-70">Supply Chain</p>
                <h2 class="text-4xl font-extrabold tracking-tight mt-1">Vendor Management</h2>
                <p class="text-sm opacity-80 mt-1">Manage and track your official canteen suppliers.</p>
            </div>

            <div class="hidden md:block text-right">
                <span class="text-[10px] font-bold uppercase tracking-widest opacity-60">Database Status</span>
                <div class="text-2xl font-black">{{ $suppliers->count() }} Registered</div>
            </div>
        </section>

        <div class="md:col-span-1">
            <section class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 sticky top-8">
                <h3 class="text-lg font-bold text-[#600000] mb-2 flex items-center">Register New Supplier</h3>
                <p class="text-xs text-gray-400 mb-6 font-medium">Add official vendors for canteen restocks.</p>
                
                <form action="{{ route('suppliers.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1 ml-1">Supplier Code</label>
                        <input type="text" name="supplier_code" value="{{ old('supplier_code') }}" placeholder="e.g. SUP-001" 
                               class="w-full p-3 bg-gray-50 border @error('supplier_code') border-red-500 @else border-gray-200 @enderror rounded-xl focus:ring-2 focus:ring-[#600000] focus:outline-none text-sm transition-all">
                        @error('supplier_code') <p class="text-[#600000] text-[10px] mt-1 font-bold italic">⚠ Required/Unique</p> @enderror
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1 ml-1">Company Name</label>
                        <input type="text" name="supplier_name" value="{{ old('supplier_name') }}" placeholder="Business Name" 
                               class="w-full p-3 bg-gray-50 border @error('supplier_name') border-red-500 @else border-gray-200 @enderror rounded-xl focus:ring-2 focus:ring-[#600000] focus:outline-none text-sm transition-all">
                        @error('supplier_name') <p class="text-[#600000] text-[10px] mt-1 font-bold italic">⚠ Name required</p> @enderror
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1 ml-1">Email Address</label>
                        <input type="email" name="contact_email" value="{{ old('contact_email') }}" placeholder="email@vendor.com" 
                               class="w-full p-3 bg-gray-50 border @error('contact_email') border-red-500 @else border-gray-200 @enderror rounded-xl focus:ring-2 focus:ring-[#600000] focus:outline-none text-sm transition-all">
                        @error('contact_email') <p class="text-[#600000] text-[10px] mt-1 font-bold italic">⚠ Invalid email</p> @enderror
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1 ml-1">Contact Number</label>
                        <input type="text" name="contact_number" value="{{ old('contact_number') }}" placeholder="Phone Number" 
                               class="w-full p-3 bg-gray-50 border @error('contact_number') border-red-500 @else border-gray-200 @enderror rounded-xl focus:ring-2 focus:ring-[#600000] focus:outline-none text-sm transition-all">
                        @error('contact_number') <p class="text-[#600000] text-[10px] mt-1 font-bold italic">⚠ Required</p> @enderror
                    </div>
                    
                    <button type="submit" class="w-full bg-[#600000] text-white font-bold py-3 rounded-xl hover:bg-black transition-all shadow-md active:scale-95">
                        Register Supplier
                    </button>
                </form>
            </section>
        </div>

        <div class="md:col-span-2 space-y-6">
            <section class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
                <h3 class="text-sm font-bold text-gray-800 uppercase tracking-widest">Active Suppliers</h3>
                <div class="relative">
                    <input type="text" id="supplierSearch" onkeyup="filterSuppliers()" placeholder="Search..." 
                    class="pl-10 pr-4 py-2 bg-gray-50 border border-gray-200 rounded-full text-sm focus:ring-2 focus:ring-[#600000] focus:outline-none w-64 transition-all">
                </div>
            </section>

            <section class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="text-[11px] font-bold text-gray-400 uppercase tracking-widest border-b border-gray-100">
                                <th class="pb-4 px-2">Code</th>
                                <th class="pb-4 px-2">Company Name</th>
                                <th class="pb-4 px-2">Contact Info</th>
                                <th class="pb-4 px-2 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody id="supplierTable" class="divide-y divide-gray-50">
                            @foreach($suppliers as $supplier)
                            <tr class="hover:bg-gray-50/50 transition-all group">
                                <td class="py-5 px-2 text-sm font-bold text-gray-500">{{ $supplier->supplier_code }}</td>
                                <td class="py-5 px-2">
                                    <div class="font-bold text-gray-800 group-hover:text-[#600000] transition-colors uppercase">
                                        {{ $supplier->supplier_name }}
                                    </div>
                                </td>
                                <td class="py-5 px-2">
                                    <div class="text-xs text-[#600000] font-bold">{{ $supplier->contact_email }}</div>
                                    <div class="text-[10px] text-gray-400 font-mono mt-1">{{ $supplier->contact_number }}</div>
                                </td>
                                <td class="py-5 px-2 text-right">
                                    <div class="flex justify-end gap-3 items-center">
                                        <a href="{{ route('suppliers.show', $supplier->id) }}" class="text-[#600000] hover:text-black text-xs font-black uppercase transition-colors">View Profile</a>
                                        <form action="{{ route('suppliers.destroy', $supplier->id) }}" method="POST" class="inline">
                                            @csrf @method('DELETE')
                                            <button type="button" onclick="confirmDelete(this.closest('form'))" class="text-gray-300 hover:text-red-600 text-[10px] font-bold uppercase transition-colors">Remove</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
</div>

<div id="confirmModal" class="fixed inset-0 z-[100] hidden flex items-center justify-center bg-black/60 backdrop-blur-sm">
    <div class="bg-[#fffcf0] w-full max-w-md p-8 rounded-3xl shadow-2xl border border-[#e5c100]/30 text-center">
        <div class="w-20 h-20 bg-red-100 text-[#600000] rounded-full flex items-center justify-center mx-auto mb-6">
            <span class="text-3xl">⚠</span>
        </div>
        <h3 class="text-2xl font-black text-[#600000] uppercase tracking-tight mb-3">Confirm Removal</h3>
        <p class="text-sm text-gray-600 font-medium mb-10 px-4 leading-relaxed">
            This will permanently remove <b>this supplier</b> and their contact records from the database. This action cannot be undone.
        </p>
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
    if (activeForm) activeForm.submit();
});

function filterSuppliers() {
    let input = document.getElementById("supplierSearch");
    let filter = input.value.toUpperCase();
    let tr = document.getElementById("supplierTable").getElementsByTagName("tr");
    for (let i = 0; i < tr.length; i++) {
        let txt = tr[i].innerText.toUpperCase();
        tr[i].style.display = txt.indexOf(filter) > -1 ? "" : "none";
    }
}

window.onclick = function(event) {
    let modal = document.getElementById('confirmModal');
    if (event.target == modal) closeModal();
}
</script>
@endsection