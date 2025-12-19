@extends('admin')

@section('title', 'Admin-Dashboard')

@section('content')
<div class="flex flex-col items-center min-h-screen pt-6 w-full mt-10">

    <div class="w-full max-w-4xl bg-white shadow-lg rounded-2xl p-6">

      <h2 class="text-2xl text-green-800 font-bold text-center mb-6 font-serif">
        Users List
    </h2>
        
        @if($users->isEmpty())
        <p class="text-red-500 font-semibold text-center">No users found.</p>
        @else

        <div class="overflow-x-auto">
            <ul class="border border-gray-300 rounded-lg divide-y divide-gray-200">

                <!-- Table Header -->
                <li class="bg-green-100 p-3 font-bold">
                    <ul class="grid grid-cols-3 text-center">
                        <span>S.No</span>
                        <span>Name</span>
                        <span>Email</span>
                    </ul>
                </li>

                <!-- Table Rows -->
                @foreach($users as $key=>$user)
                <li class="p-3 even:bg-gray-50 hover:bg-gray-100 transition-colors">
                    <ul class="grid grid-cols-3 text-center items-center">
                        <li class="font-medium">{{ $users->firstItem() + $key }}</li>
                        <li class="font-medium">{{ $user->name }}</li>
                        <li class="font-medium break-all px-2">{{ $user->email }}</li>
                    </ul>
                </li>
                @endforeach
            </ul>
        </div>
        @endif

              <!-- Pagination -->
    <div class="flex flex-col justify-center items-center my-6">
        <div class="inline-flex items-center space-x-1">
            {{-- Previous Page Link --}}
            @if ($users->onFirstPage())
                <span class="px-4 py-2 bg-gray-200 text-gray-500 rounded-full cursor-not-allowed">
                    ‹
                </span>
            @else
                <a href="{{ $users->previousPageUrl() }}" 
                   class="px-4 py-2 bg-blue-600 text-white rounded-full hover:bg-blue-700 transition">
                    ‹
                </a>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($users->getUrlRange(1, $users->lastPage()) as $page => $url)
                @if ($page == $users->currentPage())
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
            @if ($users->hasMorePages())
                <a href="{{ $users->nextPageUrl() }}" 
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
            <span class="font-semibold text-blue-700">{{ $users->firstItem() }}</span> 
            to 
            <span class="font-semibold text-blue-700">{{ $users->lastItem() }}</span> 
            of 
            <span class="font-semibold text-blue-700">{{ $users->total() }}</span> 
            users
        </div>
    </div>




    </div>
</div>
@endsection
