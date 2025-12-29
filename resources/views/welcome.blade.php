<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="antialiased bg-gray-900 text-white font-sans">
    <div class="relative min-h-screen flex flex-col justify-center overflow-hidden bg-gray-900 py-6 sm:py-12">
        <!-- Vibrant Background Shapes -->
        <div class="absolute inset-0 w-full h-full bg-slate-900 pointer-events-none z-0">
            <div
                class="absolute top-[-10%] left-[-10%] w-[50%] h-[50%] rounded-full bg-purple-500 opacity-20 blur-[100px] animate-pulse">
            </div>
            <div class="absolute bottom-[-10%] right-[-10%] w-[50%] h-[50%] rounded-full bg-indigo-500 opacity-20 blur-[100px] animate-pulse"
                style="animation-delay: 2s"></div>
            <div class="absolute top-[40%] left-[40%] w-[30%] h-[30%] rounded-full bg-pink-500 opacity-20 blur-[80px] animate-pulse"
                style="animation-delay: 4s"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full text-center">

            <!-- Logo / Brand -->
            <div class="mb-8 flex justify-center">
                <div
                    class="h-16 w-16 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl shadow-lg flex items-center justify-center transform rotate-3 hover:rotate-6 transition-transform duration-300">
                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                        </path>
                    </svg>
                </div>
            </div>

            <!-- Hero Text -->
            <h1 class="text-5xl md:text-7xl font-extrabold tracking-tight text-white mb-6 drop-shadow-sm">
                Manage Students <br class="hidden sm:block" />
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 via-purple-400 to-pink-400">
                    With Modern Style.
                </span>
            </h1>

            <p class="mt-4 max-w-2xl mx-auto text-xl text-gray-300 mb-10">
                A powerful, vibrant, and intuitive platform to manage student records. Experience the next generation of
                academic administration.
            </p>

            <!-- Navigation / Call to Action -->
            <div class="flex flex-col sm:flex-row justify-center items-center gap-4">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}"
                            class="px-8 py-4 bg-white text-indigo-600 font-bold rounded-full shadow-lg hover:bg-gray-50 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 ring-2 ring-white/50">
                            Go to Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                            class="px-8 py-4 bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-bold rounded-full shadow-lg hover:shadow-indigo-500/50 hover:-translate-y-1 transition-all duration-300 ring-1 ring-white/20">
                            Log in
                        </a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                                class="px-8 py-4 bg-gray-800/80 backdrop-blur-sm text-white font-bold rounded-full shadow-lg hover:bg-gray-800 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 border border-gray-700">
                                Get Started
                            </a>
                        @endif
                    @endauth
                @endif
            </div>

            <!-- Features Grid (Optional Visuals) -->
            <div class="mt-20 grid grid-cols-1 md:grid-cols-3 gap-8 text-left max-w-5xl mx-auto">
                <div
                    class="bg-white/5 backdrop-blur-md rounded-2xl p-6 border border-white/10 hover:border-indigo-500/50 transition-colors group">
                    <div
                        class="h-10 w-10 bg-indigo-500/20 rounded-lg flex items-center justify-center mb-4 group-hover:bg-indigo-500 group-hover:text-white transition-colors text-indigo-400">
                        <svg class="w-6 h-6" fill="null" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-2">Student Profiles</h3>
                    <p class="text-gray-400">Manage detailed student information with ease and style.</p>
                </div>
                <div
                    class="bg-white/5 backdrop-blur-md rounded-2xl p-6 border border-white/10 hover:border-purple-500/50 transition-colors group">
                    <div
                        class="h-10 w-10 bg-purple-500/20 rounded-lg flex items-center justify-center mb-4 group-hover:bg-purple-500 group-hover:text-white transition-colors text-purple-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-2">Easy CRUD</h3>
                    <p class="text-gray-400">Create, Read, Update, and Delete records instantly.</p>
                </div>
                <div
                    class="bg-white/5 backdrop-blur-md rounded-2xl p-6 border border-white/10 hover:border-pink-500/50 transition-colors group">
                    <div
                        class="h-10 w-10 bg-pink-500/20 rounded-lg flex items-center justify-center mb-4 group-hover:bg-pink-500 group-hover:text-white transition-colors text-pink-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-2">Avatar Uploads</h3>
                    <p class="text-gray-400">Personalize profiles with easy image uploads.</p>
                </div>
            </div>

            <footer class="mt-20 text-gray-500 text-sm">
                &copy; {{ date('Y') }} Gestion Etudiant. Built with Laravel & Tailwind.
            </footer>

        </div>
    </div>
</body>

</html>