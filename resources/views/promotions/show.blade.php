<!-- resources/views/promotions/show.blade.php -->
@extends('layouts.app')

@section('title', $promotion->title)

@section('content')
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4">
            <div class="flex items-center">
                <div class="py-1">
                    <svg class="w-6 h-6 mr-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <p class="font-bold">Success!</p>
                    <p>{{ session('success') }}</p>
                </div>
            </div>
        </div>
        @endif

        <div class="md:flex">
            <div class="md:w-1/2">
                @if($promotion->image)
                    <img src="{{ asset('storage/' . $promotion->image) }}" alt="{{ $promotion->title }}" class="w-full h-auto">
                @else
                    <div class="w-full h-64 bg-gray-200 flex items-center justify-center">
                        <i class="fas fa-image text-gray-400 text-6xl"></i>
                    </div>
                @endif
            </div>
            <div class="md:w-1/2 p-6">
                <div class="flex justify-between items-start">
                    <h1 class="text-3xl font-bold text-gray-800">{{ $promotion->title }}</h1>
                    <span class="bg-red-100 text-red-800 text-sm font-semibold px-2.5 py-0.5 rounded">
                        {{ $promotion->pot }} POT
                    </span>
                </div>
                
                <div class="mt-4">
                    <span class="text-2xl font-bold text-red-600">Rp {{ number_format($promotion->price, 0, ',', '.') }}</span>
                </div>
                
                <div class="mt-6 space-y-4">
                    <div>
                        <h3 class="text-sm font-medium text-gray-500">Category</h3>
                        <p class="text-lg">{{ $promotion->category }}</p>
                    </div>
                    
                    <div>
                        <h3 class="text-sm font-medium text-gray-500">Type</h3>
                        <p class="text-lg">{{ $promotion->type }}</p>
                    </div>
                    
                    <div>
                        <h3 class="text-sm font-medium text-gray-500">Rim Size</h3>
                        <p class="text-lg">{{ $promotion->rim_size }}</p>
                    </div>
                    
                    <div>
                        <h3 class="text-sm font-medium text-gray-500">Material</h3>
                        <p class="text-lg">{{ $promotion->material }}</p>
                    </div>
                </div>
                
                <div class="mt-6">
                    <h3 class="text-sm font-medium text-gray-500">Description</h3>
                    <p class="text-gray-700">{{ $promotion->description }}</p>
                </div>
                
                <div class="mt-8 flex space-x-4">
                    <a href="{{ route('promotions.edit', $promotion->id) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                        <i class="fas fa-edit mr-2"></i>Edit
                    </a>
                    <form action="{{ route('promotions.destroy', $promotion->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg">
                            <i class="fas fa-trash mr-2"></i>Delete
                        </button>
                    </form>
                    <a href="{{ route('promotions.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg">
                        <i class="fas fa-arrow-left mr-2"></i>Back
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection