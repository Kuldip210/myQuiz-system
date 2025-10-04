<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Admin Categories Page</title>
         @vite('resources/css/app.css')
    </head>
    <body>
       <x-user-navbar ></x-user-navbar>

       <div class="bg-gray-100 flex flex-col items-center min-h-screen pt-5">
        <h1 class="text-4xl text-center text-green-800 mb-6 font-bold">
            {{$quizName}}
        </h1>
        <h2 class="text-lg text-center text-green-800 mb-6 font-bold">
            This Quiz contains {{$quizCount}} Questions and there is no time limit </h2>

            <h1 class="text-2xl text-center text-green-800 mb-6 font-bold">
            Good Luck
        </h1>
       <a type="submit" href="/user-signup"
                    class=" bg-blue-600 text-white px-4 py-2 my-5 rounded-md font-medium hover:bg-blue-700 transition">
                Login/SignUp to Start Quiz
        </a>
       </div>
    </body>
</html>




