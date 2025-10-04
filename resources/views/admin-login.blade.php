<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Login</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white p-8 rounded-2xl shadow-2xl w-96">
        <h2 class="text-2xl font-bold text-center mb-6">Admin Login</h2>
        @error('user')
                <div class="text-red-500">{{$message}}</div>
                @enderror
        <form action="/admin-login" method="post" class="space-y-4">
        @csrf
        <!-- Admin Name -->
            <div>
                <label for="" class="block text-sm font-medium text-gray-700 mb-1">Admin name</label>
                <input type="text"  name="name" placeholder="Enter Admin name"
                       class="w-full px-4 py-2 border border-gray-300 hover:border-blue-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('name')
                <div class="text-red-500">{{$message}}</div>
                @enderror
            </div>
            
            <!-- Password -->
            <div>
                <label for="" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input type="password" name="password" placeholder="Enter Admin password"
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
</body>
</html>

