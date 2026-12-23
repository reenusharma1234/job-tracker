<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Job Tracker</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen grid md:grid-cols-2">
    <div class="flex flex-col items-center justify-center text-center p-10" style="background: linear-gradient(135deg, #eef2ff, #e0e7ff, #fae8ff);">
        <x-application-logo class="w-48 h-48 mb-6 drop-shadow-xl" />
        <h1 class="font-bold text-indigo-700" style="font-size: 4rem; line-height: 1.1;">Job Tracker</h1>
        <p class="mt-3 text-lg text-gray-600">Apply. Track. Succeed.</p>
    </div>

    <div class="flex flex-col items-center justify-center text-center p-10 bg-white">
        <h2 class="text-3xl font-semibold text-gray-800 mb-3">Organise your job search</h2>
        <p class="text-gray-500 mb-8 max-w-md">Save applications, follow interview dates and see your progress on one dashboard.</p>

        @auth
            <a href="{{ route('dashboard') }}" class="w-64 py-3 bg-indigo-600 text-white rounded-lg">Go to Dashboard</a>
        @else
            <a href="{{ route('login') }}" class="w-64 py-3 bg-indigo-600 text-white rounded-lg">Log in</a>
            <a href="{{ route('register') }}" class="w-64 py-3 mt-3 border border-indigo-200 text-indigo-700 rounded-lg">Create account</a>
        @endauth
    </div>
</body>
</html>