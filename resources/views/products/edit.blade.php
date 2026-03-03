@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-12">
    <div class="mb-6">
        <a href="{{ route('products.index') }}" class="text-[#600000] font-bold text-xs uppercase tracking-widest hover:opacity-70 transition-all flex items-center">
            <span class="mr-2">←</span> Back to Inventory
        </a>
    </div>
    
    <section class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
        <div class="bg-[#600000] p-8 text-white">
            <p class="uppercase text-[10px] font-bold tracking-widest opacity-70">Update Records</p>
            <h2 class="text-3xl font-extrabold tracking-tight mt-1">Edit Product Details</h2>
            <p class="text-sm opacity-80 mt-2 italic">Modifying: {{ $product->product_name }}</p>
        </div>

        <form action="{{ route('products.update', $product->id) }}" method="POST" class="p-8 space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="col-span-1">
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2 ml-1">Product Code</label>
                    <input type="text" name="product_code" value="{{ old('product_code', $product->product_code) }}" required 
                           class="w-full p-4 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#600000] focus:outline-none text-sm font-mono transition-all">
                </div>

                <div class="col-span-1">
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2 ml-1">Description / Name</label>
                    <input type="text" name="product_name" value="{{ old('product_name', $product->product_name) }}" required 
                           class="w-full p-4 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#600000] focus:outline-none text-sm transition-all">
                </div>

                <div class="col-span-1">
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2 ml-1">Price (₱)</label>
                    <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" required 
                           class="w-full p-4 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#600000] focus:outline-none text-sm transition-all">
                </div>

                <div class="col-span-1">
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2 ml-1">Current Stock Level</label>
                    <input type="number" name="current_stock" value="{{ old('current_stock', $product->current_stock) }}" required 
                           class="w-full p-4 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#600000] focus:outline-none text-sm transition-all font-bold">
                </div>
            </div>

            <div class="pt-6 border-t border-gray-100 flex items-center justify-end gap-4">
                <a href="{{ route('products.index') }}" class="text-gray-400 font-bold text-xs uppercase tracking-widest hover:text-gray-600 transition-all">
                    Cancel
                </a>
                <button type="submit" class="bg-[#600000] text-white font-black py-4 px-10 rounded-xl hover:bg-black transition-all shadow-lg active:scale-95 uppercase text-xs tracking-widest">
                    Save Changes
                </button>
            </div>
        </form>
    </section>
</div>
@endsection