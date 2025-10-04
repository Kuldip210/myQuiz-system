<!DOCTYPE html>
<html lang="en">
<head>
    <title>User SignUp</title>
    @vite('resources/css/app.css')
</head>
<body>
    <x-user-navbar></x-user-navbar>
<div class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white p-8 rounded-2xl shadow-2xl w-96">
        <h2 class="text-2xl font-bold text-center mb-6">User SignUp</h2>
        @error('user')
                <div class="text-red-500">{{$message}}</div>
                @enderror
        <form action="/user-signup" method="post" class="space-y-4">
        @csrf
        <!-- User Name -->
            <div>
                <label for="" class="block text-sm font-medium text-gray-700 mb-1">User Name</label>
                <input type="text"  name="name" placeholder="Enter User name"
                       class="w-full px-4 py-2 border border-gray-300 hover:border-blue-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('name')
                <div class="text-red-500">{{$message}}</div>
                @enderror
            </div>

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
            
             <!-- Password -->
            <div>
                <label for="" class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
                <input type="password" name="password_confirmation" placeholder="Enter Confirm password"
                       class="w-full px-4 py-2 border border-gray-300 hover:border-blue-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            
            <!-- Button -->
            <button type="submit"
                    class="w-full bg-blue-600 text-white py-2 rounded-lg font-medium hover:bg-blue-700 transition">
                SignUp
            </button>
        </form>
    </div>
</div>
</body>
</html>


