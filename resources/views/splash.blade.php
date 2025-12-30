<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Welcome | Godwin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-ink-black text-white h-screen flex items-center justify-center relative overflow-hidden font-sans selection:bg-fresh-sky selection:text-white">

    <div class="absolute top-0 left-0 w-[500px] h-[500px] bg-deep-space rounded-full blur-[128px] opacity-40 -translate-x-1/3 -translate-y-1/3"></div>
    <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-fresh-sky rounded-full blur-[128px] opacity-20 translate-x-1/3 translate-y-1/3"></div>

    <div class="z-10 text-center space-y-8 px-4" 
         x-data="{ loginOpen: {{ $errors->any() ? 'true' : 'false' }} }">
        
        <h1 class="text-6xl md:text-7xl font-extrabold tracking-tight mb-4 animate-fade-in-up">
            Hi, I'm <span class="text-transparent bg-clip-text bg-gradient-to-r from-fresh-sky to-cerulean">Godwin!</span>
        </h1>
        <p class="text-xl text-gray-300 mb-8 max-w-lg mx-auto leading-relaxed">
            Welcome to my personal portfolio.
        </p>
        
        <div class="flex flex-col sm:flex-row gap-5 justify-center items-center">
            <a href="{{ route('resume.public') }}" class="w-full sm:w-auto px-8 py-4 bg-cerulean text-white font-bold rounded-full hover:bg-fresh-sky transition transform hover:-translate-y-1 duration-300">
                View Resume
            </a>
            <button @click="loginOpen = true" class="w-full sm:w-auto px-8 py-4 border border-deep-space text-gray-400 font-medium rounded-full hover:border-fresh-sky hover:text-fresh-sky transition duration-300">
                Admin Login
            </button>
        </div>

        <div x-show="loginOpen" style="display: none;" 
             class="fixed inset-0 bg-ink-black/90 backdrop-blur-sm flex items-center justify-center z-50 p-4"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100">
            
            <div @click.away="loginOpen = false" class="bg-white text-ink-black p-8 rounded-3xl shadow-2xl w-full max-w-md relative border-4 border-fresh-sky/20">
                <button @click="loginOpen = false" class="absolute top-4 right-5 text-gray-400 hover:text-red-500 text-2xl font-bold">&times;</button>
                
                <h2 class="text-2xl font-bold mb-2 text-center text-ink-black">Admin Access</h2>
                
                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf
                    
                    <div>
                        <label class="block text-sm font-bold text-deep-space ml-1 mb-1">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-fresh-sky outline-none" required autofocus>
                        @error('email')
                            <span class="text-red-500 text-xs font-bold mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-deep-space ml-1 mb-1">Password</label>
                        <input type="password" name="password" class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-fresh-sky outline-none" required>
                        @error('password')
                            <span class="text-red-500 text-xs font-bold mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit" class="w-full bg-ink-black text-white py-3 rounded-xl font-bold hover:bg-cerulean transition duration-300 shadow-lg">
                        Log In
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>