@extends('admin')

@section('title', 'Add Quiz')

@section('content')
<div class="flex flex-col items-center min-h-screen pt-10  from-blue-50 to-white">

    <div class="bg-white p-8 rounded-2xl shadow-2xl w-full max-w-lg border border-blue-100">
        
        {{-- If quiz not yet created --}}
        @if(!session('quizDetails'))
            <h2 class="text-3xl text-center font-semibold text-blue-700 mb-6">🧩 Create a New Quiz</h2>

            {{-- Flash Messages --}}
            @if(session('error'))
                <div class="bg-red-100 text-red-600 p-3 rounded-xl mb-3 text-center shadow-sm">
                    {{ session('error') }}
                </div>
            @endif

            @if(session('success'))
                <div class="bg-green-100 text-green-600 p-3 rounded-xl mb-3 text-center shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Add Quiz Form --}}
            <form action="/add-quiz" method="get" class="space-y-5">
                @csrf

                <!-- Quiz Name -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Quiz Name</label>
                    <input type="text" name="quiz" required placeholder="Enter quiz name"
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl outline-none transition-all duration-200 hover:border-blue-500 focus:border-blue-600 focus:ring-2 focus:ring-blue-200">
                </div>

                <!-- Category Dropdown -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Select Category</label>
                    <select name="category_id"
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl outline-none transition-all duration-200 hover:border-blue-500 focus:border-blue-600 focus:ring-2 focus:ring-blue-200">
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Submit Button -->
                <button type="submit"
                        class="w-full bg-blue-600 text-white px-4 py-3 rounded-xl hover:bg-blue-700 hover:scale-[1.02] transition-transform duration-200 font-semibold shadow-md">
                    ➕ Create Quiz
                </button>
            </form>

        @else
            {{-- Quiz Created Section --}}
            <div class="text-center mb-4">
                <h3 class="text-xl text-green-600 font-bold">✅ Quiz Created Successfully</h3>
                <p class="text-gray-700 mt-1">Quiz Name: 
                    <span class="font-semibold text-blue-600">{{ session('quizDetails')->name }}</span>
                </p>
            </div>

            <h2 class="text-2xl text-center text-gray-800 mb-6 pt-2 font-semibold">Add MCQs</h2>

            <form action="add-mcq" method="post" class="space-y-5">
                @csrf

                <!-- Question -->
<div>
    <label class="block text-sm font-semibold text-gray-700 mb-1">Question</label>
    <textarea name="question" rows="3" placeholder="Enter your question..."
              class="w-full px-4 py-3 border border-gray-300 rounded-xl outline-none transition-all duration-200
                     hover:border-blue-700 hover:ring-1 hover:ring-blue-600 focus:border-blue-600 focus:ring-2 focus:ring-blue-600"></textarea>
    @error('question')
        <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
    @enderror
</div>

<!-- Options A–D -->
@foreach(['a'=>'First Option (A)','b'=>'Second Option (B)','c'=>'Third Option (C)','d'=>'Fourth Option (D)'] as $key => $label)
    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1">{{ $label }}</label>
        <input type="text" name="{{ $key }}" placeholder="Enter {{ $label }}"
               class="w-full px-4 py-3 border border-gray-300 rounded-xl outline-none transition-all duration-200
                      hover:border-blue-700 hover:ring-1 hover:ring-blue-600 focus:border-blue-600 focus:ring-2 focus:ring-blue-600">
        @error($key)
            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
        @enderror
    </div>
@endforeach

<!-- Correct Answer -->
<div>
    <label class="block text-sm font-semibold text-gray-700 mb-1">Correct Answer</label>
    <select name="correct_ans"
            class="w-full px-4 py-3 border border-gray-300 rounded-xl outline-none transition-all duration-200
                   hover:border-blue-700 hover:ring-1 hover:ring-blue-600 focus:border-blue-600 focus:ring-2 focus:ring-blue-600">
        <option value="">Select Correct Option</option>
        <option value="a">A</option>
        <option value="b">B</option>
        <option value="c">C</option>
        <option value="d">D</option>
    </select>
    @error('correct_ans')
        <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
    @enderror
</div>


                <!-- Buttons -->
                <div class="flex flex-col gap-3 mt-5">
                    <button type="submit" name="submit" value="add-more"
                            class="bg-blue-600 text-white px-4 py-3 rounded-xl hover:bg-blue-700 hover:scale-[1.02] transition-all duration-200 font-semibold shadow">
                        ➕ Add More
                    </button>

                    <button type="submit" name="submit" value="done"
                            class="bg-green-600 text-white px-4 py-3 rounded-xl hover:bg-green-700 hover:scale-[1.02] transition-all duration-200 font-semibold shadow">
                        ✅ Add & Submit
                    </button>

                    <a href="/end-quiz"
                       class="block text-center bg-red-600 text-white px-4 py-3 rounded-xl hover:bg-red-700 hover:scale-[1.02] transition-all duration-200 font-semibold shadow">
                        🛑 Finish Quiz
                    </a>
                </div>

                <p class="text-green-600 font-bold text-center mt-4">
                    Total MCQs: {{ $totalMCQs }}
                </p>

                <div class="flex justify-center mt-2">
                    @if($totalMCQs > 0)
                        <a href="{{ url('/show-quiz/' . session('quizDetails')->id . '/' . urlencode(session('quizDetails')->name)) }}"
                           class="text-yellow-600 font-semibold hover:underline hover:text-yellow-700 transition-colors">
                            📄 View All MCQs
                        </a>
                    @endif
                </div>
            </form>
        @endif
    </div>
</div>
@endsection
