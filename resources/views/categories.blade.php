@extends('admin')

@section('title', 'Admin Categories Page')

@section('content')

{{-- Flash Message --}}
@if(session('category'))
    @php
        $type = session('category_type', 'success');
        $bgColor = $type === 'error' ? 'bg-red-600' : 'bg-green-800';
    @endphp
    <div class="{{ $bgColor }} text-white pl-5 py-2 mb-3 w-full text-center font-medium">
        {{ session('category') }}
    </div>
@endif

<div class="flex flex-col items-center min-h-screen pt-5 w-full">

    {{-- Add Category Form --}}
    <div class="bg-white p-8 rounded-2xl shadow-sm w-96">
        <h2 class="text-2xl text-center text-gray-800 mb-6">Add Category</h2>
        <form action="/add-category" method="POST" class="space-y-4">
            @csrf
            <div>
                <input type="text" name="category" placeholder="Enter Category name"
                       class="w-full px-4 py-2 border border-gray-300 hover:border-blue-600 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('category')
                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit"
                class="w-full bg-blue-600 text-white py-2 rounded-lg font-medium hover:bg-blue-700 transition">
                Add
            </button>
        </form>
    </div>

    {{-- Category List --}}
    <div class="w-full max-w-5xl mt-10">
        <h1 class="text-2xl text-blue-700 pt-10 pb-3 text-center">Categories List</h1>

        <div class="border border-gray-200 rounded-lg overflow-hidden shadow-sm">
            {{-- Table Header --}}
            <div class="grid grid-cols-8 bg-gray-100 font-bold text-gray-800 p-3 border-b border-gray-300">
                <div class="col-span-1 text-center">S.No</div>
                <div class="col-span-3 text-center">Name</div>
                <div class="col-span-3 text-center">Creator</div>
                <div class="col-span-1 text-center">Action</div>
            </div>

            {{-- Table Body --}}
            @forelse($categories as $index => $category)
                <div class="grid grid-cols-8 items-center p-3 border-b border-gray-200 even:bg-gray-50 hover:bg-gray-100 transition">
                    <div class="col-span-1 text-center">{{ $categories->firstItem() + $index }}</div>
                    <div class="col-span-3 text-center truncate">{{ $category->name }}</div>
                    <div class="col-span-3 text-center truncate">{{ $category->creator }}</div>
                    <div class="col-span-1 flex justify-center space-x-3">

                        {{-- Delete Category --}}
                        <a href="{{ url('category/delete/' . $category->id) }}" onclick="return confirm('Are you sure you want to delete this category?')" class="text-red-600 hover:text-red-800">
                            <svg xmlns="http://www.w3.org/2000/svg" height="22px" viewBox="0 -960 960 960" width="22px" fill="currentColor">
                                <path d="M312-144q-29.7 0-50.85-21.15Q240-186.3 240-216v-480h-48v-72h192v-48h192v48h192v72h-48v479.57Q720-186 698.85-165T648-144H312Zm336-552H312v480h336v-480ZM384-288h72v-336h-72v336Zm120 0h72v-336h-72v336Z"/>
                            </svg>
                        </a>

                        {{-- View Quizzes --}}
                        <a href="{{ url('quiz-list/' . $category->id . '/' . $category->name) }}" class="text-blue-600 hover:text-blue-800">
                            <svg xmlns="http://www.w3.org/2000/svg" height="22px" viewBox="0 -960 960 960" width="22px" fill="currentColor">
                                <path d="M480-320q75 0 127.5-52.5T660-500q0-75-52.5-127.5T480-680q-75 0-127.5 52.5T300-500q0 75 52.5 127.5T480-320Zm0-72q-45 0-76.5-31.5T372-500q0-45 31.5-76.5T480-608q45 0 76.5 31.5T588-500q0 45-31.5 76.5T480-392Zm0 192q-146 0-266-81.5T40-500q54-137 174-218.5T480-800q146 0 266 81.5T920-500q-54 137-174 218.5T480-200Zm0-300Zm0 220q113 0 207.5-59.5T832-500q-50-101-144.5-160.5T480-720q-113 0-207.5 59.5T128-500q50 101 144.5 160.5T480-280Z"/>
                            </svg>
                        </a>
                    </div>
                </div>
            @empty
                <div class="p-4 text-center text-gray-600">No categories found.</div>
            @endforelse

            <!-- Pagination -->
@if($categories->hasPages())
    <div class="flex flex-col justify-center items-center my-6">
        <div class="inline-flex items-center space-x-1">
            {{-- Previous Page Link --}}
            @if ($categories->onFirstPage())
                <span class="px-4 py-2 bg-gray-200 text-gray-500 rounded-full cursor-not-allowed">
                    ‹
                </span>
            @else
                <a href="{{ $categories->previousPageUrl() }}" 
                   class="px-4 py-2 bg-blue-600 text-white rounded-full hover:bg-blue-700 transition">
                    ‹
                </a>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($categories->getUrlRange(1, $categories->lastPage()) as $page => $url)
                @if ($page == $categories->currentPage())
                    <span class="px-4 py-2 bg-blue-600 text-white rounded-full font-semibold">
                        {{ $page }}
                    </span>
                @else
                    <a href="{{ $url }}" 
                       class="px-4 py-2 bg-gray-100 text-gray-700 rounded-full hover:bg-green-100 hover:text-blue-800 transition">
                        {{ $page }}
                    </a>
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($categories->hasMorePages())
                <a href="{{ $categories->nextPageUrl() }}" 
                   class="px-4 py-2 bg-blue-600 text-white rounded-full hover:bg-blue-700 transition">
                    ›
                </a>
            @else
                <span class="px-4 py-2 bg-gray-200 text-gray-500 rounded-full cursor-not-allowed">
                    ›
                </span>
            @endif
        </div>

        {{-- Pagination Summary --}}
        <div class="text-gray-600 text-sm mt-3 font-sans font-semibold">
            Showing 
            <span class="font-semibold text-blue-700">{{ $categories->firstItem() }}</span> 
            to 
            <span class="font-semibold text-blue-700">{{ $categories->lastItem() }}</span> 
            of 
            <span class="font-semibold text-blue-700">{{ $categories->total() }}</span> 
            categories
        </div>
    </div>
@endif
        </div>
    </div>
</div>
@endsection
