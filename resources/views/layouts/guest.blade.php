<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Job Tracker</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-gray-900">
    <div class="min-h-screen grid md:grid-cols-2">

        <div style="position: relative; overflow: hidden; min-height: 350px; display: flex; flex-direction: column; justify-content: center; padding: 3rem;">
            <video autoplay muted loop playsinline style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover;">
                <source src="{{ asset('job.mp4') }}" type="video/mp4">
            </video>
            <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(255, 255, 255, 0.65);"></div>

            <div style="position: relative;">
                <x-application-logo style="width: 90px; height: 90px; margin-bottom: 24px;" />
                <h1 style="font-size: clamp(3.5rem, 8vw, 7rem); line-height: 1.1; font-weight: 600; color: #4f46e5;">Job<br>Tracker</h1>
                <p style="margin-top: 20px; font-size: 1.4rem; color: #1f2937;">Apply. Track. Succeed.</p>
            </div>
        </div>

        <div class="flex flex-col items-center justify-center bg-white p-8">
            <div class="w-full" style="max-width: 420px;">
                <h2 class="text-2xl font-semibold text-gray-800">Welcome</h2>
                <p class="text-gray-500 mb-6">Continue to your job dashboard.</p>

                {{ $slot }}

                <p class="mt-6 text-sm text-gray-500">
                    <a href="{{ route('login') }}" class="text-indigo-600">Log in</a>
                    <span class="mx-2">|</span>
                    <a href="{{ route('register') }}" class="text-indigo-600">Create account</a>
                </p>
            </div>
        </div>

    </div>
</body>
</html>