@extends('admin')

@section('title', 'Add Quiz Page')

@section('content')
<main class="d-flex justify-content-center align-items-start mt-4" style="min-height: 80vh; padding-top: 40px;">

    <div class="w-100" style="max-width: 600px;">

        {{-- ==================== ADD QUIZ FORM ==================== --}}
        @if(!session('quizDetails'))
            <div class="card shadow rounded-lg p-4 mb-4">
                <h2 class="card-title text-2xl text-center mb-4 font-semibold">Add Quiz</h2>

                {{-- Alert Messages --}}
                @if(session('error'))
                    <div class="alert alert-danger text-center">{{ session('error') }}</div>
                @endif
                @if(session('success'))
                    <div class="alert alert-success text-center">{{ session('success') }}</div>
                @endif

                {{-- Add Quiz Form --}}
                <form action="/add-quiz" method="get" class="space-y-3">
                    <input type="text" name="quiz" required placeholder="Enter Quiz name"
                        class="form-control mb-2" />
                    
                    <select name="category_id" class="form-control mb-2">
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>

                    <button type="submit" class="btn btn-primary w-100">Add</button>
                </form>
            </div>

        {{-- ==================== ADD MCQs FORM ==================== --}}
        @else
            <div class="card shadow rounded-lg p-4 mb-4 mt-2">
                <div class="mb-4 text-center">
                    <h3 class="text-success font-bold">Quiz: {{ session('quizDetails')->name }}</h3>
                </div>

                <h2 class="text-2xl text-center text-gray-800 mb-4 font-semibold">Add MCQs</h2>

                <form action="/add-mcq" method="post" class="space-y-3">
                    @csrf

                    {{-- Question --}}
                    <textarea name="question" placeholder="Enter your Question" class="form-control mb-4"></textarea>
                    @error('question') <div class="text-danger ">{{ $message }}</div> @enderror

                    {{-- Options --}}
                    <input type="text" name="a" placeholder="Option A" class="form-control mb-4" />
                    @error('a') <div class="text-danger">{{ $message }}</div> @enderror

                    <input type="text" name="b" placeholder="Option B" class="form-control mb-4" />
                    @error('b') <div class="text-danger">{{ $message }}</div> @enderror

                    <input type="text" name="c" placeholder="Option C" class="form-control mb-4" />
                    @error('c') <div class="text-danger">{{ $message }}</div> @enderror

                    <input type="text" name="d" placeholder="Option D" class="form-control mb-4" />
                    @error('d') <div class="text-danger">{{ $message }}</div> @enderror

                    {{-- Correct Answer --}}
                    <select name="correct_ans" class="form-control mb-4">
                        <option value="">Select Correct Answer</option>
                        <option value="a">A</option>
                        <option value="b">B</option>
                        <option value="c">C</option>
                        <option value="d">D</option>
                    </select>
                    @error('correct_ans') <div class="text-danger">{{ $message }}</div> @enderror

                    {{-- Action Buttons --}}
                    <div class="d-grid gap-2 mt-4">
                        <button type="submit" name="submit" value="add-more" class="btn btn-primary mb-3">Add More</button>
                        <button type="submit" name="submit" value="done" class="btn btn-success mb-3">Add and Submit</button>
                        <a href="/end-quiz" class="btn btn-danger mb-3">Finish Quiz</a>
                    </div>

                    {{-- MCQ Count --}}
                    <p class="text-center text-success font-weight-bold mt-3">Total MCQs: {{ $totalMCQs }}</p>

                    {{-- Show MCQs --}}
                    @if($totalMCQs > 0)
                        <div class="text-center mt-1">
                            <a href="{{ url('/show-quiz/'.session('quizDetails')->id.'/'.urlencode(session('quizDetails')->name)) }}"
                               class="text-warning font-weight-bold">Show MCQs</a>
                        </div>
                    @endif
                </form>
            </div>
        @endif

    </div>
</main>
@endsection
