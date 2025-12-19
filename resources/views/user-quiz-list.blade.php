<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title> Category: {{ str_replace('_',' ',$category) }}</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100">

<x-user-navbar></x-user-navbar>

<div class="flex flex-col items-center min-h-screen pt-8 px-4">

    <!-- Page Header -->
    <h2 class="text-3xl text-green-800 font-bold mb-8 text-center">
        Category: {{ str_replace('_',' ',$category) }}
    </h2>

    <!-- Quiz Table -->
    <div class="w-full max-w-4xl bg-white rounded-2xl shadow-lg overflow-hidden">
        <ul class="divide-y divide-gray-200">
            <!-- Table Header -->
            <li class="bg-gray-100 p-4 font-bold grid grid-cols-[80px_1fr_80px_150px] text-center">
                <span>Quiz ID</span>
                <span>Name</span>
                <span>MCQs</span>
                <span>Action</span>
            </li>

            <!-- Table Rows -->
            @foreach($quizData as $item)
            <li class="p-4 even:bg-gray-50 grid grid-cols-[80px_1fr_80px_150px] items-center text-center hover:bg-blue-50 transition">
                <span>{{ $item->id }}</span>
                <span class="truncate">{{ $item->name }}</span>
                <span>{{ $item->mcq_count }}</span>
                <span>
                    <a href="/start-quiz/{{ $item->id }}/{{ urlencode(str_replace(' ','_',$item->name)) }}"
                       class="inline-block bg-green-500 text-white px-2 py-2 rounded-lg font-medium hover:bg-green-600 transition">
                        Attempt Quiz
                    </a>
                </span>
            </li>
            @endforeach
        </ul>
    </div>

    @if($quizData->isEmpty())
        <p class="text-red-500 mt-6 font-semibold text-center">No quizzes available in this category.</p>
    @endif

</div>

</body>
</html>
