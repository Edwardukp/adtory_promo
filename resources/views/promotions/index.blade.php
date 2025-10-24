<!-- resources/views/promotions/index.blade.php -->
@extends('layouts.app')

@section('title', 'ADTORY Promotions')

@section('content')
    <div class="mb-6 flex justify-between items-center">
        <h1 class="text-3xl font-bold text-gray-800">ADTORY Brake Products</h1>
        <a href="{{ route('promotions.create') }}" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg">
            <i class="fas fa-plus mr-2"></i>Add New
        </a>
    </div>

    <!-- filter -->
    <div class="bg-white p-4 rounded-lg shadow mb-6">
        <h2 class="text-xl font-semibold mb-4">Filter Products</h2>
        <form action="{{ route('promotions.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
    <!-- filter pot -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Jumlah Pot</label>
                <select name="pot" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    <option value="">Semua</option>
                    <option value="4" {{ request('pot') == '4' ? 'selected' : '' }}>4 Pot</option>
                    <option value="6" {{ request('pot') == '6' ? 'selected' : '' }}>6 Pot</option>
                    <option value="8" {{ request('pot') == '8' ? 'selected' : '' }}>8 Pot</option>
                </select>
            </div>
            
            <!-- filter kategori -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Kategori</label>
                <select name="category" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    <option value="">Semua Kategori</option>
                    @foreach(['4 POT TWIN BLOCK', '6 POT TWIN BLOCK', '8 POT TWIN BLOCK', 'REAR CALIPER', '4 POT MONOBLOCK', '6 POT MONOBLOCK'] as $category)
                        <option value="{{ $category }}" {{ request('category') == $category ? 'selected' : '' }}>
                            {{ $category }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <!-- filter harga -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Range Harga</label>
                <select name="price_range" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    <option value="">Semua Harga</option>
                    <option value="0-20000000" {{ request('price_range') == '0-20000000' ? 'selected' : '' }}>
                        Dibawah 20jt
                    </option>
                    <option value="20000000-30000000" {{ request('price_range') == '20000000-30000000' ? 'selected' : '' }}>
                        20jt-30jt
                    </option>
                    <option value="30000000-999999999" {{ request('price_range') == '30000000-999999999' ? 'selected' : '' }}>
                        Diatas 30jt
                    </option>
                </select>
            </div>
            
            <div class="flex items-end">
                <button type="submit" class="bg-gray-800 hover:bg-gray-700 text-white px-4 py-2 rounded-md w-full">
                    Filter
                </button>
            </div>
        </form>
    </div>

    <!-- grid untuk menampilkan product yang sudah di add -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($promotions as $promotion)
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300">
                @if($promotion->image)
                    <img src="{{ asset('storage/' . $promotion->image) }}" alt="{{ $promotion->title }}" class="w-full h-48 object-cover">
                @else
                    <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                        <i class="fas fa-image text-gray-400 text-4xl"></i>
                    </div>
                @endif
                <div class="p-4">
                    <div class="flex justify-between items-start">
                        <h3 class="text-xl font-bold text-gray-800">{{ $promotion->title }}</h3>
                        <span class="bg-red-100 text-red-800 text-xs font-semibold px-2.5 py-0.5 rounded">
                            {{ $promotion->pot }} POT
                        </span>
                    </div>
                    <p class="text-gray-600 mt-2">{{ $promotion->category }}</p>
                    <div class="mt-2">
                        <span class="text-gray-500 text-sm">Rim Size:</span>
                        <span class="font-medium">{{ $promotion->rim_size }}</span>
                    </div>
                    <div class="mt-4 flex justify-between items-center">
                        <span class="text-xl font-bold text-red-600">Rp {{ number_format($promotion->price, 0, ',', '.') }}</span>
                        <div class="flex space-x-2">
                            <a href="{{ route('promotions.edit', $promotion->id) }}" class="text-blue-500 hover:text-blue-700">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('promotions.destroy', $promotion->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                    <a href="{{ route('promotions.show', $promotion->id) }}" class="mt-4 inline-block w-full text-center bg-gray-800 hover:bg-gray-700 text-white py-2 rounded-md">
                        View Details
                    </a>
                </div>
            </div>
        @endforeach
    </div>

    @if($promotions->isEmpty())
        <div class="bg-white p-8 rounded-lg shadow text-center">
            <i class="fas fa-exclamation-circle text-4xl text-gray-400 mb-4"></i>
            <h3 class="text-xl font-semibold text-gray-700">No promotions found</h3>
            <p class="text-gray-500 mt-2">Try adjusting your filters or add a new promotion</p>
        </div>
    @endif
@endsection