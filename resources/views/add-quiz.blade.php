<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Add Quiz Page</title>
         @vite('resources/css/app.css')
    </head>
    <body>
       <x-navbar name={{$name}}></x-navbar>

        <div class="bg-gray-100 flex flex-col items-center min-h-screen pt-5">
        <div class="bg-white p-8 rounded-2xl shadow-lg w-full max-w-md">
        @if(!session('quizDetails'))
        <h2 class="text-2xl text-center text-gray-800 mb-6">Add Quiz</h2>
        @if(session('error'))
    <div class="bg-red-100 text-red-600 p-2 rounded mb-3 text-center">
        {{ session('error') }}
    </div>
@endif

@if(session('success'))
    <div class="bg-green-100 text-green-600 p-2 rounded mb-3 text-center">
        {{ session('success') }}
    </div>
@endif

        <form action="/add-quiz" method="get" class="space-y-4">
        <!-- Quiz Name -->
             <div>
                <input type="text"  name="quiz" required placeholder="Enter Quiz name"
                       class="w-full px-4 py-2 border border-gray-300 hover:border-blue-600 rounded-xl focus:outline-none">
             </div>

             <div>
                <select type="text"  name="category_id" 
                       class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:outline-none">
                       @foreach($categories as $category)
                       <option value={{$category->id}}>{{$category->name}}</option>
                       @endforeach
                 </select>
             
            </div>
            <!-- Button -->
            <button type="submit"
                      class="w-full bg-blue-600 text-white px-4 py-2 rounded-xl hover:bg-blue-700">
                Add
            </button>
        </form>
        @else

        <div class="flex justify-center">
           <span class="text-green-500 font-bold text-center">
            Quiz : {{ session('quizDetails')->name }}
           </span>
        </div>
       
        <!-- <span class="text-green-500 font-bold text-center">Quiz : {{session('quizDetails')->name}}</span> -->
        <h2 class="text-2xl text-center text-gray-800 mb-6 pt-2">Add MCQs</h2>
      <form action="add-mcq" method="post" class="space-y-4">
         <div>
            @csrf
                <textarea type="text"  name="question" placeholder="Enter your Quuestion name"
                       class="w-full px-4 py-2 border border-gray-300 hover:border-blue-600 rounded-xl focus:outline-none"></textarea>
                       @error('question')
                       <div class="text-red-500">{{$message}}</div>
                       @enderror
        </div> 

        <div>
                <input type="text"  name="a" placeholder="Enter First Option"
                       class="w-full px-4 py-2 border border-gray-300 hover:border-blue-600 rounded-xl focus:outline-none">
                       @error('a')
                       <div class="text-red-500">{{$message}}</div>
                       @enderror
        </div>

         <div>
                <input type="text"  name="b" placeholder="Enter Second Option"
                       class="w-full px-4 py-2 border border-gray-300 hover:border-blue-600 rounded-xl focus:outline-none">
                       @error('b')
                       <div class="text-red-500">{{$message}}</div>
                       @enderror
        </div>

         <div>
                <input type="text"  name="c" placeholder="Enter Third Option"
                       class="w-full px-4 py-2 border border-gray-300 hover:border-blue-600 rounded-xl focus:outline-none">
                       @error('c')
                       <div class="text-red-500">{{$message}}</div>
                       @enderror
        </div>

         <div>
                <input type="text"  name="d" placeholder="Enter Fourth Option"
                       class="w-full px-4 py-2 border border-gray-300 hover:border-blue-600 rounded-xl focus:outline-none">
                       @error('c')
                       <div class="text-red-500">{{$message}}</div>
                       @enderror
        </div>

        <div>
                <select  name="correct_ans" 
                       class="w-full px-4 py-2 border border-gray-300 hover:border-blue-600 rounded-xl focus:outline-none">
                    <option value="">Select Right Answer</option>
                    <option value="a">A</option>
                    <option value="b">B</option>
                    <option value="c">C</option>
                    <option value="d">D</option>
                </select>
                 @error('correct_ans')
                       <div class="text-red-500">{{$message}}</div>
                       @enderror
        </div>

        <button type="submit" name="submit" value="add-more"
                      class="w-full bg-blue-600 text-white px-4 py-2 rounded-xl hover:bg-blue-700">
                Add More
                 </button>

                  <button type="submit" name="submit"  value="done"
                      class="w-full bg-green-600 text-white px-4 py-2 rounded-xl hover:bg-green-700">
                Add and Submit
              </button>

                 <a  class="w-full bg-red-600 block text-center text-white px-4 py-2 rounded-xl hover:bg-red-700" href="/end-quiz">Finish Quiz</a>
              
                  <p class="text-green-500 font-bold text-center">Total MCQs :  {{$totalMCQs}} 
                  </p>
                  <div class="flex justify-center">
                  @if($totalMCQs>0)
                       <!-- <a href="/show-quiz/{{ session('quizDetails')->id}}" class=" text-yellow-500 font-bold text-center">Show MCQs</a>  -->
                       <a href="{{ url('/show-quiz/'.session('quizDetails')->id.'/'.urlencode(session('quizDetails')->name)) }}" 
                                 class="text-yellow-500 font-bold text-center">
                                 Show MCQs
                        </a>

                     @endif  
                  </div>
      </form>
        @endif
     </div>
    </div>
    </body>
