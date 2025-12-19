<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Quiz System Home Page</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100">

<x-user-navbar></x-user-navbar>

<div class="flex flex-col items-center min-h-screen pt-8 px-4">
  @if(session('message-success'))
  <div class="max-w-xl mx-auto mt-6 bg-green-100 text-green-800 text-center py-3 px-5 rounded-xl shadow-sm border border-green-200">
        {{session('message-success')}}
  </div>
  @endif

  @if(session('success'))
    <div class="max-w-xl mx-auto mt-6 bg-green-100 text-green-800 text-center py-3 px-5 rounded-xl shadow-sm border border-green-200">
        {{ session('success') }}
    </div>
@endif

    <!-- Page Header -->
    <h1 class="text-4xl font-bold text-green-900 mb-8 text-center font-serif mt-4">
        Check Your Skills
    </h1>

    <!-- Search Box -->
 <form action="search-quiz" method="get" class="relative w-full max-w-md mb-8">
    <input 
        type="text" 
        name="search"
        placeholder="Search quiz..." 
        class="w-full px-4 py-3 pr-12 border border-gray-300 rounded-2xl shadow-sm focus:ring-2 focus:ring-blue-500 focus:outline-none"
    >
    <button 
        type="submit" 
        class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 hover:text-blue-600 transition"
    >
        <svg xmlns="http://www.w3.org/2000/svg" height="22px" viewBox="0 -960 960 960" width="22px" fill="currentColor">
            <path d="M784-120 532-372q-30 24-69 38t-83 14q-109 0-184.5-75.5T120-580q0-109 75.5-184.5T380-840q109 0 184.5 75.5T640-580q0 44-14 83t-38 69l252 252-56 56ZM380-400q75 0 127.5-52.5T560-580q0-75-52.5-127.5T380-760q-75 0-127.5 52.5T200-580q0 75 52.5 127.5T380-400Z"/>
        </svg>
    </button>
</form>


    <!-- Category List -->
<div class="w-full max-w-4xl bg-white rounded-2xl shadow-lg overflow-hidden mt-4 mb-8">
    <h2 class="text-2xl text-green-900 font-semibold text-center py-4 border-b border-gray-200">
       Top Categories  
    </h2>
    <ul class="divide-y divide-gray-200">
        <!-- Header Row -->
        <li class="grid grid-cols-4 p-3 font-bold text-center bg-gray-100 items-center gap-4">
            <span>S.No</span>
            <span>Name</span>
            <span>Quiz Count</span>
            <span>Action</span>
        </li>

        <!-- Categories -->
        @foreach($categories as $key => $category)
            <li class="grid grid-cols-4 p-3 items-center text-center hover:bg-blue-50 transition gap-4">
                <span>{{ $key + 1 }}</span>
                <span class="truncate">{{ $category->name }}</span>
                <span>{{ $category->quizzes_count }}</span>
                <span class="flex justify-center">
    <a href="user-quiz-list/{{ $category->id }}/{{ urlencode (str_replace(' ','_',$category->name)) }}"
       class="text-green-600 hover:text-green-800 font-semibold transition">
        <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="currentColor">
            <path d="M480-320q75 0 127.5-52.5T660-500q0-75-52.5-127.5T480-680q-75 0-127.5 52.5T300-500q0 75 52.5 127.5T480-320Zm0-72q-45 0-76.5-31.5T372-500q0-45 31.5-76.5T480-608q45 0 76.5 31.5T588-500q0 45-31.5 76.5T480-392Zm0 192q-146 0-266-81.5T40-500q54-137 174-218.5T480-800q146 0 266 81.5T920-500q-54 137-174 218.5T480-200Zm0-300Zm0 220q113 0 207.5-59.5T832-500q-50-101-144.5-160.5T480-720q-113 0-207.5 59.5T128-500q50 101 144.5 160.5T480-280Z"/>
        </svg>
    </a>
  </span>
            </li>
        @endforeach
    </ul>

    @if($categories->isEmpty())
        <p class="text-red-500 text-center py-4 font-semibold">
            No categories found.
        </p>
    @endif
</div>

 
<!-- Top Quizzes Table -->
  <!-- Quiz Table -->
    <div class="w-full max-w-4xl bg-white shadow-lg rounded-2xl p-6">
        <h2 class="text-2xl text-green-900 font-semibold text-center mb-8">
       Top Quizzes  
    </h2>
    <div class="overflow-x-auto">
        <ul class="border border-gray-300 rounded-lg divide-y divide-gray-200 ">
            <!-- Table Header -->
            <li class="bg-green-100 p-3 font-bold">
                <ul class="grid grid-cols-3 text-center">
                <span>Quiz ID</span>
                <span>Name</span>
                <span>Action</span>
                </ul>
            </li>

            <!-- Table Rows -->
           @foreach($quizData as $item)
                        <li class="p-3 even:bg-gray-50 hover:bg-green-50 transition-colors">
                            <ul class="grid grid-cols-3 text-center items-center">
                                <li class="font-medium">{{ $item->id }}</li>
                                <li class="px-2">{{ $item->name }}</li>
                                <a href="/start-quiz/{{ $item->id }}/{{urlencode (str_replace(' ','_',$item->name))}}"
                       class="inline-block bg-green-500 text-white px-2 py-2 rounded-lg font-medium hover:bg-green-600 transition">
                        Attempt Quiz
                    </a>
                            </ul>
                        </li>
                    @endforeach
        </ul>
        </div>
    </div>

    @if($quizData->isEmpty())
        <p class="text-red-500 mt-6 font-semibold text-center">No quizzes available in this category.</p>
    @endif

</div>
<x-footer-user></x-footer-user>
</body>
</html>
