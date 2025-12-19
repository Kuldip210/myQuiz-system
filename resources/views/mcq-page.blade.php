<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>MCQ Page</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gradient-to-b from-blue-50 to-white min-h-screen flex flex-col">

    <!-- Navbar -->
    <x-user-navbar></x-user-navbar>

    <!-- Flash Message -->
    @if(session('message'))
        <p class="text-green-600 text-center mt-4 font-semibold animate-pulse">
            {{ session('message') }}
        </p>
    @endif

    <!-- Quiz Section -->
    <div class="flex flex-col items-center flex-grow pt-8 pb-10">
        <div class="text-center space-y-2 mb-6">
            <h1 class="text-3xl font-bold text-green-700 tracking-wide">
                🧠 {{ urldecode($quizName) }}
            </h1>
            <h2 class="text-lg text-gray-700 font-medium">
                Total Questions:
                <span class="font-semibold text-blue-700">
                    {{ session('currentQuiz')['totalMcq'] }}
                </span>
            </h2>
            <h2 class="text-lg text-gray-700 font-medium">
                Question
                <span class="font-semibold text-blue-700">
                    {{ session('currentQuiz')['currentMcq'] }}
                </span>
                of
                <span class="font-semibold text-blue-700">
                    {{ session('currentQuiz')['totalMcq'] }}
                </span>
            </h2>
        </div>

        <!-- Question Card -->
        <div class="bg-white w-full max-w-2xl p-8 rounded-2xl shadow-2xl border border-blue-100 transition-all duration-300 hover:shadow-blue-200">
            <h3 class="text-xl md:text-2xl font-semibold text-green-900 mb-6 text-center">
                {{ $mcqData->question }}
            </h3>

            <form action="/submit-next/{{ $mcqData->id }}" method="post" id="mcqForm" class="space-y-4">
                @csrf
                <input type="hidden" name="id" value="{{ $mcqData->id }}">

                <!-- Options -->
                @php
                    $options = [
                        'a' => $mcqData->a,
                        'b' => $mcqData->b,
                        'c' => $mcqData->c,
                        'd' => $mcqData->d
                    ];
                @endphp

                @foreach ($options as $key => $option)
                    <label for="option_{{ $key }}"
                        class="flex items-center border border-gray-300 p-4 rounded-2xl shadow-sm cursor-pointer 
                               hover:border-blue-500 hover:bg-blue-50 transition-all duration-200 group">
                        <input id="option_{{ $key }}" type="radio" value="{{ $key }}" name="option"
                            class="text-blue-600 accent-blue-600 scale-125 cursor-pointer focus:ring-blue-400">
                        <span class="pl-3 text-gray-800 font-medium group-hover:text-blue-800 transition-colors duration-200">
                            {{ $option }}
                        </span>
                    </label>
                @endforeach

                <!-- Submit Button -->
                <button type="submit"
                    class="w-full bg-blue-600 text-white py-3 rounded-xl font-semibold hover:bg-blue-700 hover:scale-[1.02] 
                           transition-all duration-200 shadow-md focus:outline-none focus:ring-4 focus:ring-blue-300 mt-4">
                    🚀 Submit Answer & Next
                </button>
            </form>
        </div>
    </div>

    <!-- Footer -->
    <x-footer-user></x-footer-user>

    <!-- Validation Script -->
    <script>
        document.getElementById('mcqForm').addEventListener('submit', function(event) {
            const selectedOption = document.querySelector('input[name="option"]:checked');
            if (!selectedOption) {
                event.preventDefault();
                alert('⚠️ Please select an answer before submitting.');
            }
        });

        // Add subtle visual feedback when an option is selected
        const labels = document.querySelectorAll('label[for^="option_"]');
        labels.forEach(label => {
            const input = label.querySelector('input[type="radio"]');
            input.addEventListener('change', () => {
                labels.forEach(l => l.classList.remove('bg-blue-100', 'border-blue-500', 'shadow-md'));
                if (input.checked) {
                    label.classList.add('bg-blue-100', 'border-blue-500', 'shadow-md');
                }
            });
        });
    </script>
</body>
</html>
