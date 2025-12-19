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
            <h2 class="text-3xl font-bold text-center text-gray-800 mb-6">Welcome Back</h2>
            <p class="text-center text-gray-500 mb-8">Login to your account to continue</p>

            @if(session('message-success'))
  <div class="max-w-xl mx-auto mt-6 bg-green-100 text-green-800 text-center py-3 px-5 rounded-xl shadow-sm border border-green-200">
        {{session('message-success')}}
  </div>
  @endif
            <!-- Error Message -->
             @if($errors->has('login_error'))
              <div class="text-red-500 mb-4 text-center">{{ $errors->first('login_error') }}</div>
             @endif


            <!-- Login Form -->
            <form action="/user-login" method="post" class="space-y-6">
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
                    @error('email')
                    <div class="text-red-500 text-sm mt-1">{{$message}}</div>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                    <div class="relative">
                        <input type="password" name="password" placeholder="Enter your password"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition pr-10">
                        <!-- Optional icon -->
                        <span class="absolute right-3 top-3 text-gray-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0 .667.333 1 1 1s1-.333 1-1-.333-1-1-1-1 .333-1 1z" />
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11V7m0 8v-1m0 0H9m3 0h3" />
                            </svg>
                        </span>
                    </div>
                    @error('password')
                    <div class="text-red-500 text-sm mt-1">{{$message}}</div>
                    @enderror
                </div>

                <!-- Forgot Password -->
                <div class="text-right">
                    <a href="/user-forgot-password" class="text-blue-600 hover:text-blue-800 text-sm font-medium transition">Forgot password?</a>
                </div>

                <!-- Login Button -->
                <button type="submit"
                        class="w-full bg-blue-600 text-white py-3 rounded-xl font-semibold hover:bg-blue-700 transition-all duration-300">
                    Login
                </button>
            </form>

            <!-- Optional Sign Up -->
            <p class="mt-6 text-center text-gray-500 text-sm">
                Don’t have an account? 
                <a href="/user-signup" class="text-blue-600 hover:text-blue-800 font-medium transition">Sign Up</a>
            </p>
        </div>
    </div>

</body>
</html>
