@extends('admin')

@section('title', 'MCQs of ' . $quizName)

@section('content')
<div class="flex flex-col items-center pt-5 w-full bg-gray-100 min-h-screen">

    <!-- Quiz Title with Back Button -->
    <div class="w-full max-w-3xl px-4 mb-6 relative">
        <h2 class="text-2xl text-gray-800 font-bold text-center mb-4">
            Quiz Name: {{ urldecode($quizName) }}
        </h2>

        <a href="/quiz-list/{{ $categoryId }}/{{ urlencode($categoryName) }}" 
           class="absolute top-0 right-0 flex items-center space-x-1 text-gray-700 font-bold text-sm hover:text-blue-600 mt-1">
           <img width="25" height="25" src="https://img.icons8.com/ios-glyphs/30/circled-left-2.png" alt="Back Icon"/>
           <span>Back</span>
        </a>
    </div>

    <!-- MCQ List -->
    <div class="w-full max-w-3xl px-4">
        @if($mcqs->count() > 0)
            <ul class="border border-gray-300 rounded-2xl overflow-hidden shadow-md bg-white">

                <!-- Header -->
                <li class="bg-gray-100 p-3 font-bold grid grid-cols-[50px_1fr_auto] text-gray-800 border-b border-gray-300">
                    <span>ID</span>
                    <span>Question</span>
                    <span class="text-center">Action</span>
                </li>

                <!-- MCQs -->
                @foreach($mcqs as $mcq)
                    <li class="p-4 even:bg-gray-50 hover:bg-blue-50 transition grid grid-cols-[50px_1fr_auto] items-start gap-4 border-b border-gray-200">
                        <!-- ID -->
                        <span class="font-medium text-gray-700">{{ $mcq->id }}</span>

                        <!-- Question + Options + Correct Answer -->
                        <div class="space-y-2">
                            <div class="text-gray-900 font-semibold">
                                <span class="text-blue-600">Q:</span> {{ $mcq->question }}
                            </div>
                            <div class="ml-4 text-gray-700">
                                <span class="font-semibold text-gray-800">Options:</span>
                                <ul class="ml-2 list-disc space-y-1">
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

                        <!-- ✅ Edit Button -->
                        @if(Session::has('admin'))
                            <a href="{{ url('/edit-mcq/'.$mcq->id) }}" 
                               class="self-start bg-blue-600 text-white text-sm px-3 py-1 rounded-lg hover:bg-blue-700 transition">
                                ✏️ Edit
                            </a>
                        @endif
                    </li>
                @endforeach
            </ul>
        @else
            <p class="text-red-500 font-bold text-center mt-6">No MCQs added yet for this quiz.</p>
        @endif
    </div>

</div>
@endsection
