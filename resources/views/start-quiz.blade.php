<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Start Quiz - {{ $quizName }}</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100">

<x-user-navbar></x-user-navbar>

@if(session('message-success'))
  <div>
    <p class="text-green-500 font-bold">{{session('message-success')}}</p>
  </div>
  @endif

<div class="flex flex-col items-center justify-center min-h-screen px-4 py-10">

    <!-- Quiz Info Card -->
    <div class="bg-white rounded-2xl shadow-lg p-8 max-w-lg w-full text-center space-y-6">
        <h1 class="text-4xl font-bold text-green-800 break-words">{{ urldecode($quizName) }}</h1>
        <h2 class="text-lg text-green-700">
            This quiz contains <span class="font-semibold">{{ $quizCount }}</span> questions <br>
            There is <span class="font-semibold">no time limit</span>
        </h2>
        <h3 class="text-2xl font-semibold text-green-800">Good Luck!</h3>

        @if(session('user'))
            <a href="/mcq/{{ session('firstMCQ')->id . '/' . urlencode($quizName) }}"
               class="inline-block w-full bg-blue-600 text-white py-3 rounded-xl font-medium text-lg hover:bg-blue-700 transition transform hover:-translate-y-1 hover:shadow-lg">
                Start Quiz
            </a>
        @else
            <p class="text-green-800 font-semibold text-lg">To start your quiz, please:</p>
            
            <div class="flex flex-col space-y-4 mt-4">
                <a href="/user-signup-quiz"
                   class="inline-block w-full bg-blue-600 text-white py-3 rounded-xl font-medium text-lg hover:bg-blue-700 transition transform hover:-translate-y-1 hover:shadow-lg">
                    Sign Up
                </a>

                <span class="text-green-800 font-bold text-lg">OR</span>

                <a href="/user-login-quiz"
                   class="inline-block w-full bg-blue-600 text-white py-3 rounded-xl font-medium text-lg hover:bg-blue-700 transition transform hover:-translate-y-1 hover:shadow-lg">
                    Login
                </a>
            </div>
        @endif
    </div>

</div>

</body>
</html>
