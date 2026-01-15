<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Laravel</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased">
        <div class="relative sm:flex sm:justify-center sm:items-center min-h-screen bg-dots-darker bg-center bg-gray-100 dark:bg-dots-lighter dark:bg-gray-900 selection:bg-red-500 selection:text-white">
            <div class="sm:fixed sm:top-0 sm:right-0 p-6 text-right">
                @if (Route::has('login'))
                    <a href="{{ route('login') }}" class="font-semibold text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500">Log in</a>
                @endif

                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="ml-4 font-semibold text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500">Register</a>
                @endif
            </div>

            <div class="max-w-7xl mx-auto p-6 lg:p-8">
                <div class="flex justify-center">
                    <svg viewBox="0 0 62 65" fill="none" xmlns="http://www.w3.org/2000/svg" class="h-16 w-auto bg-gray-100 dark:bg-gray-900">
                        <path d="m61.854 14.625c-.137-1.131-.777-2.104-1.73-2.743l-2.643-1.93c-.963-.702-2.215-.702-3.178 0l-2.643 1.93c-.953.639-1.593 1.612-1.73 2.743l-.365 3.01c-.068.56-.068 1.131 0 1.691l.365 3.01c.137 1.131.777 2.104 1.73 2.743l2.643 1.93c.963.702 2.215.702 3.178 0l2.643-1.93c.953-.639 1.593-1.612 1.73-2.743l.365-3.01c.068-.56.068-1.131 0-1.691l-.365-3.01Zm-6.146 4.537c-.953 0-1.73-.777-1.73-1.73s.777-1.73 1.73-1.73 1.73.777 1.73 1.73-.777 1.73-1.73 1.73Zm-46.562 2.778c-1.131-.137-2.104-.777-2.743-1.73l-1.93-2.643c-.702-.963-.702-2.215 0-3.178l1.93-2.643c.639-.953 1.612-1.593 2.743-1.73l3.01-.365c.56-.068 1.131-.068 1.691 0l3.01.365c1.131.137 2.104.777 2.743 1.73l1.93 2.643c.702.963.702 2.215 0 3.178l-1.93 2.643c-.639.953-1.612 1.593-2.743 1.73l-3.01.365c-.56.068-1.131.068-1.691 0l-3.01-.365Zm4.537-6.146c0-.953-.777-1.73-1.73-1.73s-1.73.777-1.73 1.73.777 1.73 1.73 1.73 1.73-.777 1.73-1.73Zm16.219 21.788c-1.131-.137-2.104-.777-2.743-1.73l-1.93-2.643c-.702-.963-.702-2.215 0-3.178l1.93-2.643c.639-.953 1.612-1.593 2.743-1.73l3.01-.365c.56-.068 1.131-.068 1.691 0l3.01.365c1.131.137 2.104.777 2.743 1.73l1.93 2.643c.702.963.702 2.215 0 3.178l-1.93 2.643c-.639.953-1.612 1.593-2.743 1.73l-3.01.365c-.56.068-1.131.068-1.691 0l-3.01-.365Zm4.537-6.146c0-.953-.777-1.73-1.73-1.73s-1.73.777-1.73 1.73.777 1.73 1.73 1.73 1.73-.777 1.73-1.73Zm16.219-10.654c-1.131-.137-2.104-.777-2.743-1.73l-1.93-2.643c-.702-.963-.702-2.215 0-3.178l1.93-2.643c.639-.953 1.612-1.593 2.743-1.73l3.01-.365c.56-.068 1.131-.068 1.691 0l3.01.365c1.131.137 2.104.777 2.743 1.73l1.93 2.643c.702.963.702 2.215 0 3.178l-1.93 2.643c-.639.953-1.612 1.593-2.743 1.73l-3.01.365c-.56.068-1.131.068-1.691 0l-3.01-.365Zm4.537-6.146c0-.953-.777-1.73-1.73-1.73s-1.73.777-1.73 1.73.777 1.73 1.73 1.73 1.73-.777 1.73-1.73Z" fill="#EF3B2D"/>
                        <path d="m32.5 30.5c-1.131-.137-2.104-.777-2.743-1.73l-1.93-2.643c-.702-.963-.702-2.215 0-3.178l1.93-2.643c.639-.953 1.612-1.593 2.743-1.73l3.01-.365c.56-.068 1.131-.068 1.691 0l3.01.365c1.131.137 2.104.777 2.743 1.73l1.93 2.643c.702.963.702 2.215 0 3.178l-1.93 2.643c-.639.953-1.612 1.593-2.743 1.73l-3.01.365c-.56.068-1.131.068-1.691 0l-3.01-.365Zm4.537-6.146c0-.953-.777-1.73-1.73-1.73s-1.73.777-1.73 1.73.777 1.73 1.73 1.73 1.73-.777 1.73-1.73Z" fill="#EF3B2D"/>
                    </svg>
                </div>

                <div class="mt-16">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8">
                        <a
                            href="https://laravel.com/docs"
                            class="scale-100 p-6 bg-white dark:bg-gray-800/50 dark:bg-gradient-to-bl from-gray-700/50 via-transparent dark:ring-1 dark:ring-inset dark:ring-white/5 rounded-lg shadow-2xl shadow-gray-500/20 dark:shadow-none flex motion-safe:hover:scale-[1.01] transition-all duration-250 focus:outline focus:outline-2 focus:outline-red-500"
                        >
                            <div>
                                <div class="h-16 w-16 bg-red-50 dark:bg-red-800/20 flex items-center justify-center rounded-full">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" class="w-7 h-7 stroke-red-500">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                                    </svg>
                                </div>

                                <h2 class="mt-6 text-xl font-semibold text-gray-900 dark:text-white">Documentation</h2>

                                <p class="mt-4 text-gray-500 dark:text-gray-400 text-sm leading-relaxed">
                                    Laravel has wonderful, thorough documentation covering every aspect of the framework. Whether you are new to the framework or have previous experience with Laravel, we recommend reading all of the documentation from beginning to end.
                                </p>
                            </div>

                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" class="self-center shrink-0 stroke-red-500 w-6 h-6 mx-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 19.5 15-15m0 0H8.25m11.25 0v11.25" />
                            </svg>
                        </a>

                        <a
                            href="https://laracasts.com"
                            class="scale-100 p-6 bg-white dark:bg-gray-800/50 dark:bg-gradient-to-bl from-gray-700/50 via-transparent dark:ring-1 dark:ring-inset dark:ring-white/5 rounded-lg shadow-2xl shadow-gray-500/20 dark:shadow-none flex motion-safe:hover:scale-[1.01] transition-all duration-250 focus:outline focus:outline-2 focus:outline-red-500"
                        >
                            <div>
                                <div class="h-16 w-16 bg-red-50 dark:bg-red-800/20 flex items-center justify-center rounded-full">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" class="w-7 h-7 stroke-red-500">
                                        <path stroke-linecap="round" d="m15.75 10.5 4.72-4.72a.75.75 0 0 1 1.28.53v11.38a.75.75 0 0 1-1.28.53l-4.72-4.72M4.5 18.75h9a2.25 2.25 0 0 0 2.25-2.25v-9a2.25 2.25 0 0 0-2.25-2.25h-9A2.25 2.25 0 0 0 2.25 7.5v9a2.25 2.25 0 0 0 2.25 2.25Z" />
                                    </svg>
                                </div>

                                <h2 class="mt-6 text-xl font-semibold text-gray-900 dark:text-white">Laracasts</h2>

                                <p class="mt-4 text-gray-500 dark:text-gray-400 text-sm leading-relaxed">
                                    Laracasts offers thousands of video tutorials on Laravel, PHP, and JavaScript development. Check them out, see for yourself, and massively level up your development skills in the process.
                                </p>
                            </div>

                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" class="self-center shrink-0 stroke-red-500 w-6 h-6 mx-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 19.5 15-15m0 0H8.25m11.25 0v11.25" />
                            </svg>
                        </a>

                        <a
                            href="https://laravel-news.com"
                            class="scale-100 p-6 bg-white dark:bg-gray-800/50 dark:bg-gradient-to-bl from-gray-700/50 via-transparent dark:ring-1 dark:ring-inset dark:ring-white/5 rounded-lg shadow-2xl shadow-gray-500/20 dark:shadow-none flex motion-safe:hover:scale-[1.01] transition-all duration-250 focus:outline focus:outline-2 focus:outline-red-500"
                        >
                            <div>
                                <div class="h-16 w-16 bg-red-50 dark:bg-gray-800/20 flex items-center justify-center rounded-full">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" class="w-7 h-7 stroke-red-500">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 0 1-2.25 2.25M16.5 7.5V18a2.25 2.25 0 0 0 2.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 0 0 2.25 2.25h7.5" />
                                    </svg>
                                </div>

                                <h2 class="mt-6 text-xl font-semibold text-gray-900 dark:text-white">Laravel News</h2>

                                <p class="mt-4 text-gray-500 dark:text-gray-400 text-sm leading-relaxed">
                                    Laravel News is a community driven portal and newsletter aggregating all of the latest and most important news in the Laravel ecosystem, including new package releases and tutorials.
                                </p>
                            </div>

                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" class="self-center shrink-0 stroke-red-500 w-6 h-6 mx-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 19.5 15-15m0 0H8.25m11.25 0v11.25" />
                            </svg>
                        </a>

                        <div class="scale-100 p-6 bg-white dark:bg-gray-800/50 dark:bg-gradient-to-bl from-gray-700/50 via-transparent dark:ring-1 dark:ring-inset dark:ring-white/5 rounded-lg shadow-2xl shadow-gray-500/20 dark:shadow-none flex motion-safe:hover:scale-[1.01] transition-all duration-250 focus:outline focus:outline-2 focus:outline-red-500">
                            <div>
                                <div class="h-16 w-16 bg-red-50 dark:bg-red-800/20 flex items-center justify-center rounded-full">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" class="w-7 h-7 stroke-red-500">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.7 6.5v-.78c0-.444-.394-.78-.88-.78c-.494 0-.888.336-.888.78V6.5H2.888V6.5c0-.444-.394-.78-.888-.78C1.508 5.72 1.113 6.056 1.113 6.5V21h22V6.5H14.7ZM2.888 21V9h18.224V21H2.888Z" />
                                    </svg>
                                </div>

                                <h2 class="mt-6 text-xl font-semibold text-gray-900 dark:text-white">Vibrant Ecosystem</h2>

                                <p class="mt-4 text-gray-500 dark:text-gray-400 text-sm leading-relaxed">
                                    Laravel's robust library of first-party tools and libraries, such as <a href="https://forge.laravel.com" class="underline hover:text-gray-600 dark:hover:text-gray-300">Forge</a>, <a href="https://vapor.laravel.com" class="underline hover:text-gray-600 dark:hover:text-gray-300">Vapor</a>, <a href="https://nova.laravel.com" class="underline hover:text-gray-600 dark:hover:text-gray-300">Nova</a>, and <a href="https://envoyer.io" class="underline hover:text-gray-600 dark:hover:text-gray-300">Envoyer</a> help you take your projects to the next level. Pair them with powerful open source libraries like <a href="https://laravel.com/docs/billing" class="underline hover:text-gray-600 dark:hover:text-gray-300">Cashier</a>, <a href="https://laravel.com/docs/dusk" class="underline hover:text-gray-600 dark:hover:text-gray-300">Dusk</a>, <a href="https://laravel.com/docs/echo" class="underline hover:text-gray-600 dark:hover:text-gray-300">Echo</a>, <a href="https://laravel.com/docs/horizon" class="underline hover:text-gray-600 dark:hover:text-gray-300">Horizon</a>, <a href="https://laravel.com/docs/sanctum" class="underline hover:text-gray-600 dark:hover:text-gray-300">Sanctum</a>, <a href="https://laravel.com/docs/telescope" class="underline hover:text-gray-600 dark:hover:text-gray-300">Telescope</a>, and more.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex justify-center mt-16 px-0 sm:items-center sm:justify-between">
                    <div class="ml-4 text-center text-sm text-gray-500 dark:text-gray-400 sm:text-left sm:ml-0">
                        Laravel v{{ Illuminate\Foundation\Application::VERSION }} (PHP v{{ PHP_VERSION }})
                    </div>

                    <div class="ml-4 text-center text-sm text-gray-500 dark:text-gray-400 sm:text-right sm:ml-0">
                        <a href="https://github.com/laravel/framework" class="hover:text-gray-600 dark:hover:text-gray-300">GitHub</a>
                    </div>
                </div>
            </div>
        </div>

        <style>
            .bg-dots-darker {
                background-image: url("data:image/svg+xml,%3Csvg width='30' height='30' viewBox='0 0 30 30' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M1.22676 0C1.91374 0 2.45351 0.539773 2.45351 1.22676C2.45351 1.91374 1.91374 2.45351 1.22676 2.45351C0.539773 2.45351 0 1.91374 0 1.22676C0 0.539773 0.539773 0 1.22676 0Z' fill='rgba(0,0,0,0.07)'/%3E%3C/svg%3E");
            }
            @media (prefers-color-scheme: dark) {
                .dark\:bg-dots-lighter {
                    background-image: url("data:image/svg+xml,%3Csvg width='30' height='30' viewBox='0 0 30 30' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M1.22676 0C1.91374 0 2.45351 0.539773 2.45351 1.22676C2.45351 1.91374 1.91374 2.45351 1.22676 2.45351C0.539773 2.45351 0 1.91374 0 1.22676C0 0.539773 0.539773 0 1.22676 0Z' fill='rgba(255,255,255,0.07)'/%3E%3C/svg%3E");
                }
            }
        </style>
    </body>
</html>