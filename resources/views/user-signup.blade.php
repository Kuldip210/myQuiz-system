<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User SignUp</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100">

<x-user-navbar></x-user-navbar>

<div class="flex items-center justify-center min-h-screen px-4">
    <div class="bg-white shadow-2xl rounded-3xl w-full max-w-md p-10">

        <!-- Header -->
        <h2 class="text-3xl font-bold text-center text-gray-800 mb-4">Create Your Account</h2>
        <p class="text-center text-gray-500 mb-8">Sign up to get started with our platform</p>

        <!-- Error Message -->
        @error('user')
        <div class="text-red-500 text-sm mb-4 text-center">{{$message}}</div>
        @enderror

        <!-- Signup Form -->
        <form action="/user-signup" method="post" class="space-y-6">
            @csrf

            <!-- Name -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                <input type="text" name="name" placeholder="Enter your name"
                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                @error('name')
                <div class="text-red-500 text-sm mt-1">{{$message}}</div>
                @enderror
            </div>

            <!-- Email -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                <input type="email" name="email" placeholder="Enter your email"
                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                @error('email')
                <div class="text-red-500 text-sm mt-1">{{$message}}</div>
                @enderror
            </div>

            <!-- Password -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                <input type="password" name="password" placeholder="Enter your password"
                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                @error('password')
                <div class="text-red-500 text-sm mt-1">{{$message}}</div>
                @enderror
            </div>

            <!-- Confirm Password -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Confirm Password</label>
                <input type="password" name="password_confirmation" placeholder="Confirm your password"
                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
            </div>

            <!-- Sign Up Button -->
            <button type="submit"
                    class="w-full bg-blue-600 text-white py-3 rounded-xl font-semibold hover:bg-blue-700 transition-all duration-300">
                Sign Up
            </button>
        </form>

        <!-- Login Link -->
        <p class="mt-6 text-center text-gray-500 text-sm">
            Already have an account? 
            <a href="/user-login" class="text-blue-600 hover:text-blue-800 font-medium transition">Login</a>
        </p>

    </div>
</div>

</body>
</html>
