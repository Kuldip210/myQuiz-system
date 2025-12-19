<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Details Page</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100">

<x-user-navbar></x-user-navbar>

<div class="flex flex-col items-center min-h-screen pt-8 px-4">

    <!-- Page Header -->
    <h1 class="text-4xl font-bold text-green-900 mb-8 text-center font-serif">
        Attempted Quizzes
    </h1>

    <div class="w-full max-w-4xl bg-white rounded-2xl shadow-lg overflow-hidden">
        <ul class="divide-y divide-gray-200">
            <!-- Header Row -->
            <li class="grid grid-cols-4 p-3 font-bold text-center bg-gray-100 items-center gap-4">
                <span>S.No</span>
                <span>Name</span>
                <span>Status</span>
                <span>Action</span>
            </li>

            <!-- Quizzes -->
            @foreach($quizRecord as $key => $record)
                <li class="grid grid-cols-4 p-3 items-center text-center hover:bg-blue-50 transition gap-4">
                    <span>{{ $key + 1 }}</span>
                    <span class="truncate">{{ $record->name }}</span>
                    <span>
                        @if($record->status == 2)
                            <span class="text-green-500">Completed</span>
                        @else
                            <span class="text-orange-500">Not Completed</span>
                        @endif
                    </span>

                    <div class="flex justify-center gap-2 items-center">
    <!-- View Result Button (Eye Icon) -->
    <a href="{{ url('quiz-result/' . $record->id) }}" 
       class="text-blue-600 hover:text-blue-800 p-2 rounded-full hover:bg-blue-100 transition"
       title="View Result">
        <svg xmlns="http://www.w3.org/2000/svg" height="22px" viewBox="0 -960 960 960" width="22px" fill="currentColor">
            <path d="M480-320q75 0 127.5-52.5T660-500q0-75-52.5-127.5T480-680q-75 0-127.5 52.5T300-500q0 75 52.5 127.5T480-320Zm0-72q-45 0-76.5-31.5T372-500q0-45 31.5-76.5T480-608q45 0 76.5 31.5T588-500q0 45-31.5 76.5T480-392Zm0 192q-146 0-266-81.5T40-500q54-137 174-218.5T480-800q146 0 266 81.5T920-500q-54 137-174 218.5T480-200Zm0-300Zm0 220q113 0 207.5-59.5T832-500q-50-101-144.5-160.5T480-720q-113 0-207.5 59.5T128-500q50 101 144.5 160.5T480-280Z"/>
        </svg>
    </a>

    <!-- Reattempt Icon (Only if Not Completed) -->
    @if($record->status != 2)
        <a href="{{ url('reattempt-quiz/' . $record->quiz_id) }}" 
           class="text-green-600 hover:text-green-800 p-2 rounded-full hover:bg-green-100 transition"
           title="Reattempt Quiz">
            <svg xmlns="http://www.w3.org/2000/svg" height="22px" viewBox="0 0 24 24" width="22px" fill="currentColor">
                <path d="M12 4V1L8 5l4 4V6c3.31 0 6 2.69 6 6 0 .89-.22 1.73-.6 2.48l1.46 1.46C19.19 14.48 20 12.33 20 10c0-4.42-3.58-8-8-8zm-6.85.85L3.29 6.71C2.06 8.14 1 9.97 1 12c0 4.42 3.58 8 8 8v3l4-4-4-4v3c-3.31 0-6-2.69-6-6 0-.89.22-1.73.6-2.48z"/>
            </svg>
        </a>
    @endif
</div>

                </li>
            @endforeach
        </ul>
    </div>
</div>

<x-footer-user></x-footer-user>
</body>
</html>
