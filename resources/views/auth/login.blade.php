@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500 px-4 py-10">

    <!-- Animated Background Circles -->
    <div class="absolute top-10 left-10 w-72 h-72 bg-pink-400 opacity-20 rounded-full blur-3xl animate-pulse"></div>
    <div class="absolute bottom-10 right-10 w-72 h-72 bg-blue-400 opacity-20 rounded-full blur-3xl animate-pulse"></div>

    <!-- Login Card -->
    <div class="relative w-full max-w-md backdrop-blur-lg bg-white/20 border border-white/30 shadow-2xl rounded-3xl p-8 text-white transform transition duration-500 hover:scale-105 hover:shadow-pink-500/40 animate-fadeIn">

        <!-- Heading -->
        <div class="text-center mb-6">
            <h1 class="text-4xl font-extrabold tracking-wide mb-2">
                Welcome Back 👋
            </h1>
            <p class="text-gray-200 text-sm">
                Login to continue your journey
            </p>
        </div>

        <!-- Errors -->
        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-500/20 border border-red-300 text-red-100 rounded-xl animate-bounce">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <!-- Form -->
        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <!-- Email -->
            <div>
                <label class="block mb-2 font-semibold">Email</label>
                <input 
                    type="email" 
                    name="email" 
                    value="{{ old('email') }}"
                    placeholder="Enter your email"
                    class="w-full px-4 py-3 rounded-xl bg-white/20 border border-white/30 text-white placeholder-gray-200 focus:outline-none focus:ring-2 focus:ring-pink-400 transition duration-300 @error('email') border-red-400 @enderror"
                    required
                >

                @error('email')
                    <span class="text-red-200 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <!-- Password -->
            <div>
                <label class="block mb-2 font-semibold">Password</label>
                <input 
                    type="password" 
                    name="password"
                    placeholder="Enter your password"
                    class="w-full px-4 py-3 rounded-xl bg-white/20 border border-white/30 text-white placeholder-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-400 transition duration-300 @error('password') border-red-400 @enderror"
                    required
                >

                @error('password')
                    <span class="text-red-200 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <!-- Remember & Forgot -->
            <div class="flex items-center justify-between text-sm">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" class="rounded">
                    Remember me
                </label>

                <a href="#" class="text-pink-200 hover:text-white transition duration-300">
                    Forgot Password?
                </a>
            </div>

            <!-- Button -->
            <button 
                type="submit"
                class="w-full py-3 rounded-xl bg-gradient-to-r from-pink-500 to-purple-500 font-bold text-lg shadow-lg hover:from-purple-500 hover:to-pink-500 transition-all duration-500 hover:scale-105"
            >
                Login
            </button>

            <!-- Signup -->
            <p class="text-center text-sm text-gray-200 mt-4">
                Don't have an account?
                <a href="{{ route('register') }}" class="text-yellow-300 font-semibold hover:text-white transition duration-300">
                    Sign Up
                </a>
            </p>
        </form>
    </div>
</div>

<!-- Custom Animation -->
<style>
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-fadeIn {
        animation: fadeIn 1s ease-out;
    }
</style>
@endsection
