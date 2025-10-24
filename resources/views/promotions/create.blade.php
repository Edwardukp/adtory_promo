<!-- resources/views/promotions/create.blade.php -->
@extends('layouts.app')

@section('title', 'Add New Promotion')

@section('content')
    <div class="bg-white rounded-lg shadow-md p-6">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">Add New Brake Product</h1>
        
        <form action="{{ route('promotions.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <!--- bagi jadi 2 kolom agar tampilan lebih rapi -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- kolom kiri -->
                <div>
                    <div class="mb-4">
                        <label for="title" class="block text-sm font-medium text-gray-700">Product Title</label>
                        <input type="text" name="title" id="title" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500">
                    </div>
                    
                    <div class="mb-4">
                        <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                        <textarea name="description" id="description" rows="3" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500"></textarea>
                    </div>
                    
                    <div class="mb-4">
                        <label for="price" class="block text-sm font-medium text-gray-700">Harga (Rp)</label>
                        <input type="number" name="price" id="price" 
                            value="{{ old('price', $promotion->price ?? 0) }}" 
                            min="0" step="1000" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500">
                        @error('price')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div class="mb-4">
                        <label for="image" class="block text-sm font-medium text-gray-700">Product Image</label>
                        <input type="file" name="image" id="image"
                            class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-red-50 file:text-red-700 hover:file:bg-red-100">
                    </div>
                </div>
                
                <!-- kolom kanan -->
                <div>
                    <div class="mb-4">
                        <label for="category" class="block text-sm font-medium text-gray-700">Category</label>
                        <select name="category" id="category" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500">
                            <option value="">Select Category</option>
                            <option value="4 POT TWIN BLOCK">4 POT TWIN BLOCK</option>
                            <option value="6 POT TWIN BLOCK">6 POT TWIN BLOCK</option>
                            <option value="8 POT TWIN BLOCK">8 POT TWIN BLOCK</option>
                            <option value="REAR CALIPER">REAR CALIPER</option>
                            <option value="4 POT MONOBLOCK">4 POT MONOBLOCK</option>
                            <option value="6 POT MONOBLOCK">6 POT MONOBLOCK</option>
                        </select>
                    </div>
                    
                    <div class="mb-4">
                        <label for="type" class="block text-sm font-medium text-gray-700">Type</label>
                        <select name="type" id="type" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500">
                            <option value="">Select Type</option>
                            <option value="Twin Block">Twin Block</option>
                            <option value="Monoblock">Monoblock</option>
                            <option value="Rear Caliper">Rear Caliper</option>
                        </select>
                    </div>
                    
                    <div class="mb-4">
                        <label for="pot" class="block text-sm font-medium text-gray-700">Number of Pots</label>
                        <select name="pot" id="pot" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500">
                            <option value="">Select Pot</option>
                            <option value="4">4 Pot</option>
                            <option value="6">6 Pot</option>
                            <option value="8">8 Pot</option>
                        </select>
                    </div>
                    
                    <div class="mb-4">
                        <label for="rim_size" class="block text-sm font-medium text-gray-700">Rim Size</label>
                        <input type="text" name="rim_size" id="rim_size" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500">
                    </div>
                    
                    <div class="mb-4">
                        <label for="material" class="block text-sm font-medium text-gray-700">Material</label>
                        <input type="text" name="material" id="material" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500">
                    </div>
                </div>
            </div>
            
            <div class="mt-6 flex justify-end space-x-4">
                <a href="{{ route('promotions.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-md">
                    Cancel
                </a>
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md">
                    Save Product
                </button>
            </div>
        </form>
    </div>
@endsection