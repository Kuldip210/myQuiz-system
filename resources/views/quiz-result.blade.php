<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Quiz Result</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">
    <x-user-navbar></x-user-navbar>

    <div class="flex flex-col items-center flex-grow py-10 px-4">
        <h1 class="text-3xl font-bold font-serif text-green-900 mb-6">Quiz Result</h1>
          <p class="text-gray-600 text-lg mb-8 font-serif font-semibold">Great job completing the quiz!</p>
        <div class="w-full max-w-4xl bg-white shadow-lg rounded-2xl p-6">
            <h2 class="text-2xl text-green-900 font-semibold text-center mb-8">
                {{$correctAnswers}} out of {{count($resultData)}} Correct
            </h2>
                 <div class="text-center mb-8">
                    @if($correctAnswers*100/count($resultData)>70)
                     <a href="/certificate"
                        class="inline-block bg-green-600 hover:bg-green-700 text-white font-medium py-3 px-6 rounded-lg shadow-md hover:shadow-lg transition-all duration-300">
                        🎓 View & Download Certificate
                    </a>
                     @endif
                 </div>
           
                    
                
            <div class="overflow-x-auto">
                <ul class="border border-gray-300 rounded-lg divide-y divide-gray-200">
                    <li class="bg-green-100 p-3 font-semibold">
                        <ul class="grid grid-cols-3 text-center">
                            <li>S.No</li>
                            <li>Question</li>
                            <li>Result</li>
                        </ul>
                    </li>

                    @foreach($resultData as $key => $item)
                        <li class="p-3 even:bg-gray-50 hover:bg-green-50 transition-colors">
                            <ul class="grid grid-cols-3 text-center items-center">
                                <li class="font-medium">{{$key + 1}}</li>
                                <li class="px-2">{{$item->question}}</li>
                                @if($item->is_correct)
                                    <li class="text-green-700 font-semibold">✔ Correct</li>
                                @else
                                    <li class="text-red-600 font-semibold">✘ Incorrect</li>
                                @endif
                            </ul>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>

    <x-footer-user></x-footer-user>
</body>
</html>
