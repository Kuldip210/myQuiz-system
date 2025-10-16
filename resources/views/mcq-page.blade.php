<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>MCQ Page</title>
         @vite('resources/css/app.css')
    </head>
    <body>
       <x-user-navbar ></x-user-navbar>
       @if(session('message'))
       <p class="text-green-500">{{'message'}}</p>
       @endif

       <div class="bg-gray-100 flex flex-col items-center min-h-screen pt-5">
        <h1 class="text-2xl text-center text-green-800 mb-6 font-bold">
            {{$quizName}}
        </h1>

        <h2 class="text-2xl text-center text-green-800 mb-6 font-bold">
         Total Questions :  {{session('currentQuiz')['totalMcq']}}
        </h2>
        <h2 class="text-xl text-center text-green-800 mb-6 font-bold">
        {{session('currentQuiz')['currentMcq']}} of {{session('currentQuiz')['totalMcq']}}
        </h2>

        <div class="mt-2 p-4 bg-white shadow-2xl rounded-xl  w-140">
            <h3 class="text-green-900 font-bold text-xl mb-1">{{$mcqData->question}}</h3>
            <form action="/submit-next/{{$mcqData->id}}" class="space-y-4"  method="post" id="mcqForm">
                @csrf
                <label for="option_1" class=" flex border p-3 mt-2 rounded-2xl shadow-lg cursor-pointer hover:bg-blue-50">
                    <input id="option_1"  class="form-radio text-blue-500" type="radio" name="option">
                    <span class="text-green-900 pl-2">{{$mcqData->a}}</span>
                </label>
                <label for="option_2" class=" flex border p-3 mt-2 rounded-2xl shadow-lg cursor-pointer hover:bg-blue-50">
                    <input id="option_2" class="form-radio text-blue-500" type="radio" name="option">
                    <span class="text-green-900 pl-2">{{$mcqData->b}}</span>
                </label>
                <label for="option_3" class=" flex border p-3 mt-2 rounded-2xl shadow-lg cursor-pointer hover:bg-blue-50">
                    <input id="option_3" class="form-radio text-blue-500" type="radio" name="option">
                    <span class="text-green-900 pl-2">{{$mcqData->c}}</span>
                </label>
                <label for="option_4" class=" flex border p-3 mt-2 rounded-2xl shadow-lg cursor-pointer hover:bg-blue-50">
                    <input id="option_4" class="form-radio text-blue-500" type="radio" name="option">
                    <span class="text-green-900 pl-2">{{$mcqData->d}}</span>
                </label>
                 <button type="submit"
                    class="w-full bg-blue-600 text-white py-2 rounded-lg font-medium hover:bg-blue-700 transition">
                Submit Answer and Next
            </button>
            <script>
            document.getElementById('mcqForm').addEventListener('submit', function(event) {
        // Check if any radio button is selected
          const selectedOption = document.querySelector('input[name="option"]:checked');
         if (!selectedOption) {
            event.preventDefault(); // Prevent form submission
            alert('Please select an answer before submitting.');
        }
           });
      </script>

            </form>
        </div>

       </div>
       <x-footer-user></x-footer-user>
    </body>
</html>




