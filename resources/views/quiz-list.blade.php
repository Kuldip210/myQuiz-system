@extends('admin')

@section('title', 'Quizzes for ' . $category)

@section('content')
<div class="flex flex-col items-center min-h-screen pt-5 w-full">
    <h2 class="text-2xl text-gray-800 mb-6 relative w-full text-center">
        Category Name: {{ $category }}

        <a class="text-gray-700 font-bold text-sm absolute top-0 right-32 flex items-center" href="{{ url('admin-categories') }}">
             <img width="25" height="25"
                 src="https://img.icons8.com/ios-glyphs/30/circled-left-2.png"
                 alt="Back Icon"/> 
                 Back
        </a>
    </h2>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="bg-green-100 text-green-800 px-4 py-2 mb-4 rounded">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 text-red-800 px-4 py-2 mb-4 rounded">
            {{ session('error') }}
        </div>
    @endif

    <div class="w-full max-w-4xl border border-gray-200 rounded-lg overflow-hidden shadow-sm">
        {{-- Table Header --}}
        <div class="grid grid-cols-6 bg-gray-100 font-bold text-gray-800 p-3 border-b border-gray-300">
            <div class="col-span-1 text-center">Quiz ID</div>
            <div class="col-span-4 text-center">Name</div>
            <div class="col-span-1 text-center">Action</div>
        </div>

        {{-- Table Body --}}
        @foreach($quizData as $item)
        <div class="grid grid-cols-6 items-center p-3 border-b border-gray-200 even:bg-gray-50 hover:bg-gray-100 transition">
            <div class="col-span-1 text-center">{{ $item->id }}</div>
            <div class="col-span-4 text-center truncate">{{ $item->name }}</div>
            <div class="col-span-1 flex justify-center space-x-3">

                {{-- View Quiz --}}
                <a href="/show-quiz/{{ $item->id }}/{{ $item->name }}" class="text-blue-600 hover:text-blue-800">
                    <svg xmlns="http://www.w3.org/2000/svg" height="22px" viewBox="0 -960 960 960" width="22px" fill="currentColor">
                        <path d="M480-320q75 0 127.5-52.5T660-500q0-75-52.5-127.5T480-680q-75 0-127.5 52.5T300-500q0 75 52.5 127.5T480-320Zm0-72q-45 0-76.5-31.5T372-500q0-45 31.5-76.5T480-608q45 0 76.5 31.5T588-500q0 45-31.5 76.5T480-392Zm0 192q-146 0-266-81.5T40-500q54-137 174-218.5T480-800q146 0 266 81.5T920-500q-54 137-174 218.5T480-200Zm0-300Zm0 220q113 0 207.5-59.5T832-500q-50-101-144.5-160.5T480-720q-113 0-207.5 59.5T128-500q50 101 144.5 160.5T480-280Z"/>
                    </svg>
                </a>

                {{-- Delete Quiz --}}
                <form action="{{ url('quiz/delete/' . $item->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this quiz?')" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-600 hover:text-red-800">
                        <svg xmlns="http://www.w3.org/2000/svg" height="22px" viewBox="0 -960 960 960" width="22px" fill="currentColor">
                            <path d="M312-144q-29.7 0-50.85-21.15Q240-186.3 240-216v-480h-48v-72h192v-48h192v48h192v72h-48v479.57Q720-186 698.85-165T648-144H312Zm336-552H312v480h336v-480ZM384-288h72v-336h-72v336Zm120 0h72v-336h-72v336Z"/>
                        </svg>
                    </button>
                </form>

            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
