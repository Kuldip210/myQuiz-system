<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit MCQ</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 min-h-screen flex flex-col items-center p-6">

    <h1 class="text-2xl font-bold text-gray-800 mb-4">Edit MCQ</h1>

   <form action="/update-mcq/{{ $mcq->id }}" method="POST" class="bg-white shadow-md rounded-lg p-6 w-full max-w-md">
    @csrf

    <!-- Hidden Inputs -->
    <input type="hidden" name="quiz_id" value="{{ $quizId }}">
    <input type="hidden" name="quizName" value="{{ $quizName }}">

    <!-- Form Fields -->
    <label class="block mb-3">
        <span class="font-semibold text-gray-700">Question</span>
        <input type="text" name="question" value="{{ $mcq->question }}" class="w-full border p-2 rounded mt-1">
    </label>

    <label class="block mb-3">
        <span class="font-semibold text-gray-700">Option A</span>
        <input type="text" name="a" value="{{ $mcq->a }}" class="w-full border p-2 rounded mt-1">
    </label>

    <label class="block mb-3">
        <span class="font-semibold text-gray-700">Option B</span>
        <input type="text" name="b" value="{{ $mcq->b }}" class="w-full border p-2 rounded mt-1">
    </label>

    <label class="block mb-3">
        <span class="font-semibold text-gray-700">Option C</span>
        <input type="text" name="c" value="{{ $mcq->c }}" class="w-full border p-2 rounded mt-1">
    </label>

    <label class="block mb-3">
        <span class="font-semibold text-gray-700">Option D</span>
        <input type="text" name="d" value="{{ $mcq->d }}" class="w-full border p-2 rounded mt-1">
    </label>

    <label class="block mb-3">
        <span class="font-semibold text-gray-700">Correct Answer</span>
        <input type="text" name="correct_ans" value="{{ $mcq->correct_ans }}" class="w-full border p-2 rounded mt-1">
    </label>

    <!-- Submit -->
    <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded mt-3 hover:bg-blue-700">
        Update MCQ
    </button>

    <!-- ✅ Back Button -->
    <a href="/show-quiz/{{ $quizId }}/{{ urlencode($quizName) }}" 
       class="block text-center text-blue-600 mt-4 hover:underline">
       ← Back to Quiz
    </a>
</form>


</body>
</html>

