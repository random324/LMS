<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>LMS Laravel — Uji Livewire & Tailwind</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen bg-slate-100 flex items-center justify-center p-6">
    <div class="w-full max-w-md space-y-4">
        <h1 class="text-xl font-semibold text-slate-800">Uji Livewire & Tailwind CSS</h1>
        <livewire:ping-test />
    </div>
    @livewireScripts
</body>
</html>