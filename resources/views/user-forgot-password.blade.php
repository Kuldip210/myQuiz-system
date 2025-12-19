<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Login</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100">

    <x-user-navbar></x-user-navbar>

    <div class="flex items-center justify-center min-h-screen px-4">
        <div class="bg-white shadow-2xl rounded-3xl w-full max-w-md p-10">
            
            <!-- Header -->
            <p class="text-center text-gray-500 mb-8">Forgot pasword?</p>

            <!-- Error Message -->
             @if($errors->has('email'))
    <div class="text-red-500 mb-4 text-center">
        {{ $errors->first('email') }}
    </div>
@endif

            <!-- Login Form -->
            <form action="/user-forgot-password" method="post" class="space-y-6">
                @csrf
                <!-- Email -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                    <div class="relative">
                        <input type="email" name="email" placeholder="Enter your email"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition pr-10">
                        <!-- Optional icon -->
                        <span class="absolute right-3 top-3 text-gray-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12H8m0 0l4-4m-4 4l4 4" />
                            </svg>
                        </span>
                    </div>
                </div>
                <!-- Login Button -->
                <button type="submit"
                        class="w-full bg-blue-600 text-white py-3 rounded-xl font-semibold hover:bg-blue-700 transition-all duration-300">
                    Send
                </button>
            </form>

        </div>
    </div>

</body>
</html>

