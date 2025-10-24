@extends('layouts.app')

@section('title', 'Edit Promotion - ' . $promotion->title)

@section('content')
    <div class="container mx-auto px-4 py-8">
        <div class="bg-white rounded-lg shadow-md p-6">
            <h1 class="text-2xl font-bold mb-6">Edit Product: {{ $promotion->title }}</h1>
            
            <form action="{{ route('promotions.update', $promotion->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                 <!--- bagi jadi 2 kolom agar tampilan lebih rapi -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- kolom kiri -->
                    <div>
                        <div class="mb-4">
                            <label for="title" class="block text-sm font-medium text-gray-700">Product Title</label>
                            <input type="text" name="title" id="title" value="{{ old('title', $promotion->title) }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500">
                            @error('title')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                            <textarea name="description" id="description" rows="3"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500">{{ old('description', $promotion->description) }}</textarea>
                            @error('description')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="price" class="block text-sm font-medium text-gray-700">Price (Rp)</label>
                            <input type="number" name="price" id="price" value="{{ old('price', $promotion->price) }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500">
                            @error('price')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- kolom kanan -->
                    <div>
                        <div class="mb-4">
                            <label for="category" class="block text-sm font-medium text-gray-700">Category</label>
                            <select name="category" id="category"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500">
                                <option value="4 POT TWIN BLOCK" {{ old('category', $promotion->category) == '4 POT TWIN BLOCK' ? 'selected' : '' }}>4 POT TWIN BLOCK</option>
                                <option value="6 POT TWIN BLOCK" {{ old('category', $promotion->category) == '6 POT TWIN BLOCK' ? 'selected' : '' }}>6 POT TWIN BLOCK</option>
                                <option value="8 POT TWIN BLOCK" {{ old('category', $promotion->category) == '8 POT TWIN BLOCK' ? 'selected' : '' }}>8 POT TWIN BLOCK</option>
                                <option value="REAR CALIPER" {{ old('category', $promotion->category) == 'REAR CALIPER' ? 'selected' : '' }}>REAR CALIPER</option>
                                <option value="4 POT MONOBLOCK" {{ old('category', $promotion->category) == '4 POT MONOBLOCK' ? 'selected' : '' }}>4 POT MONOBLOCK</option>
                                <option value="6 POT MONOBLOCK" {{ old('category', $promotion->category) == '6 POT MONOBLOCK' ? 'selected' : '' }}>6 POT MONOBLOCK</option>
                            </select>
                            @error('category')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="rim_size" class="block text-sm font-medium text-gray-700">Rim Size</label>
                            <input type="text" name="rim_size" id="rim_size" value="{{ old('rim_size', $promotion->rim_size) }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500">
                            @error('rim_size')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="material" class="block text-sm font-medium text-gray-700">Material</label>
                            <input type="text" name="material" id="material" 
                                value="{{ old('material', $promotion->material) }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500">
                        </div>

                        <div class="mb-4">
                            <label for="type" class="block text-sm font-medium text-gray-700">Type</label>
                            <select name="type" id="type" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500">
                                <option value="">Select Type</option>
                                <option value="Twin Block" {{ old('type', $promotion->type) == 'Twin Block' ? 'selected' : '' }}>Twin Block</option>
                                <option value="Monoblock" {{ old('type', $promotion->type) == 'Monoblock' ? 'selected' : '' }}>Monoblock</option>
                                <option value="Rear Caliper" {{ old('type', $promotion->type) == 'Rear Caliper' ? 'selected' : '' }}>Rear Caliper</option>
                            </select>
                            @error('type')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="pot" class="block text-sm font-medium text-gray-700">Number of Pots</label>
                            <select name="pot" id="pot" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500">
                                <option value="">Select Pot</option>
                                <option value="4" {{ old('pot', $promotion->pot) == '4' ? 'selected' : '' }}>4 Pot</option>
                                <option value="6" {{ old('pot', $promotion->pot) == '6' ? 'selected' : '' }}>6 Pot</option>
                                <option value="8" {{ old('pot', $promotion->pot) == '8' ? 'selected' : '' }}>8 Pot</option>
                            </select>
                            @error('pot')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="image" class="block text-sm font-medium text-gray-700">Product Image</label>
                            <input type="file" name="image" id="image"
                                class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-red-50 file:text-red-700 hover:file:bg-red-100">
                            @error('image')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            @if($promotion->image)
                                <div class="mt-2">
                                    <span class="text-sm text-gray-500">Current Image:</span>
                                    <img src="{{ asset('storage/' . $promotion->image) }}" alt="Current promotion image" class="h-20 mt-1">
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="mt-8 flex justify-end space-x-4">
                    <a href="{{ route('promotions.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-md">
                        Cancel
                    </a>
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md">
                        Update Product
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection