<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>MCQs of {{ $quizName }}</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 min-h-screen">

    <!-- Navbar -->
    <x-navbar name="{{ $name }}"></x-navbar>

    <div class="flex flex-col items-center pt-5">

        <!-- Quiz Title with Back Button -->
        <div class="w-full max-w-3xl px-4 mb-6 relative">
            <h2 class="text-2xl text-gray-800 font-bold text-center">
                Quiz Name: {{ $quizName }}
            </h2>

            <a href="/add-quiz" 
               class="absolute top-0 right-0 flex items-center space-x-1 text-gray-700 font-bold text-sm hover:text-blue-600 mt-1">
                <img width="25" height="25" src="https://img.icons8.com/ios-glyphs/30/circled-left-2.png" alt="Back Icon"/>
                <span>Back</span>
            </a>
        </div>

        <!-- MCQ List -->
        <div class="w-full max-w-3xl px-4">
            @if($mcqs->count() > 0)
                <ul class="border border-gray-200 rounded-lg overflow-hidden shadow-sm">
                    
                    <!-- Header -->
                    <li class="bg-gray-100 p-3 font-bold grid grid-cols-[50px_1fr]">
                        <span>ID</span>
                        <span>Question</span>
                    </li>

                    <!-- MCQs -->
                    @foreach($mcqs as $mcq)
                        <li class="p-3 even:bg-gray-50 grid grid-cols-[50px_1fr]">
                            <span>{{ $mcq->id }}</span>
                            <div>
                                <div class="mb-1"><strong>Q:</strong> {{ $mcq->question }}</div>
                                <div class="ml-4 text-gray-700 mb-1">
                                    <strong>Options:</strong> 
                                    <ul class="ml-2 list-disc">
                                        <li>A: {{ $mcq->a }}</li>
                                        <li>B: {{ $mcq->b }}</li>
                                        <li>C: {{ $mcq->c }}</li>
                                        <li>D: {{ $mcq->d }}</li>
                                    </ul>
                                </div>
                                <div class="ml-4 text-green-600 font-semibold">
                                    Correct Answer: {{ strtoupper($mcq->correct_ans) }}
                                </div>
                            </div>
                        </li>
                    @endforeach

                </ul>
            @else
                <p class="text-red-500 font-bold text-center mt-6">No MCQs added yet for this quiz.</p>
            @endif
        </div>

    </div>

</body>
</html>
