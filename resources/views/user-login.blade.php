<!DOCTYPE html>
<html lang="en">
<head>
    <title>User Login</title>
    @vite('resources/css/app.css')
</head>
<body>
    <x-user-navbar></x-user-navbar>
<div class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white p-8 rounded-2xl shadow-2xl w-96">
        <h2 class="text-2xl font-bold text-center mb-6">User Login</h2>
        @error('user')
                <div class="text-red-500">{{$message}}</div>
                @enderror
        <form action="/user-login" method="post" class="space-y-4">
        @csrf

            <div>
                <label for="" class="block text-sm font-medium text-gray-700 mb-1">User Email</label>
                <input type="text"  name="email" placeholder="Enter User email"
                       class="w-full px-4 py-2 border border-gray-300 hover:border-blue-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('email')
                <div class="text-red-500">{{$message}}</div>
                @enderror
            </div>
            
            <!-- Password -->
            <div>
                <label for="" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input type="password" name="password" placeholder="Enter User password"
                       class="w-full px-4 py-2 border border-gray-300 hover:border-blue-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('password')
                <div class="text-red-500">{{$message}}</div>
                @enderror
            </div>
            
            
            <!-- Button -->
            <button type="submit"
                    class="w-full bg-blue-600 text-white py-2 rounded-lg font-medium hover:bg-blue-700 transition">
                Login
            </button>
        </form>
    </div>
</div>
</body>
</html>


