<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Set New Password - Quiz System</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gradient-to-br from-blue-50 to-white min-h-screen flex flex-col">

<x-user-navbar></x-user-navbar>

<div class="flex items-center justify-center flex-grow px-4 py-10">
    <div class="bg-white shadow-2xl rounded-3xl w-full max-w-md p-10 border border-blue-100">

        <!-- Header -->
        <div class="text-center mb-6">
            <h2 class="text-3xl font-extrabold text-gray-800 mb-2">Set New Password</h2>
            <p class="text-gray-500 text-sm">Enter a new password to regain access to your account.</p>
        </div>

        <!-- Error Message -->
        @error('user')
        <div class="text-red-500 text-sm mb-4 text-center bg-red-50 border border-red-200 rounded-lg py-2">
            {{$message}}
        </div>
        @enderror

        <!-- Form -->
        <form action="/user-set-forgot-password" method="post" class="space-y-6">
            @csrf

            <!-- Hidden Email -->
            <input type="hidden" name="email" value="{{$email}}">

            <!-- Password -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">New Password</label>
                <div class="relative">
                    <input type="password" name="password" placeholder="Enter new password"
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition placeholder-gray-400">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 11c0-.828-.895-1.5-2-1.5S8 10.172 8 11v3c0 .828.895 1.5 2 1.5s2-.672 2-1.5v-3z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 11V7a4 4 0 118 0v4m-8 0h12m-6 0v6" />
                    </svg>
                </div>
                @error('password')
                <div class="text-red-500 text-sm mt-1">{{$message}}</div>
                @enderror
            </div>

            <!-- Confirm Password -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Confirm Password</label>
                <input type="password" name="password_confirmation" placeholder="Confirm new password"
                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition placeholder-gray-400">
            </div>

            <!-- Submit Button -->
            <button type="submit"
                    class="w-full bg-blue-600 text-white py-3 rounded-xl font-semibold shadow-md hover:bg-blue-700 hover:shadow-lg transition-all duration-300">
                Update Password
            </button>

            <!-- Footer -->
            <div class="text-center mt-4">
                <p class="text-sm text-gray-500">
                    Remembered your password? 
                    <a href="/user-login" class="text-blue-600 hover:underline font-medium">Login</a>
                </p>
            </div>
        </form>

    </div>
</div>

</body>
</html>
