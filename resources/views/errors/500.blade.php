<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Server Error — Semere Primary Hospital</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <style>@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');body{font-family:'Inter',sans-serif;}</style>
</head>
<body class="min-h-screen bg-gradient-to-br from-red-50 via-white to-red-50 flex items-center justify-center p-4">
    <div class="w-full max-w-md text-center">
        <div class="text-8xl font-black text-red-100 mb-2 select-none">500</div>
        <div class="w-20 h-20 bg-red-100 rounded-3xl flex items-center justify-center mx-auto mb-6">
            <i class="fas fa-exclamation-triangle text-red-500 text-3xl"></i>
        </div>
        <h1 class="text-2xl font-extrabold text-slate-800 mb-2">Something Went Wrong</h1>
        <p class="text-slate-500 text-sm leading-relaxed mb-8">
            We're experiencing a technical issue. Please try again in a moment.
        </p>
        <div class="flex flex-col sm:flex-row gap-3 justify-center">
            <button onclick="location.reload()" class="inline-flex items-center justify-center gap-2 bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-xl font-semibold text-sm transition shadow-sm">
                <i class="fas fa-redo"></i> Try Again
            </button>
            <a href="/" class="inline-flex items-center justify-center gap-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 px-6 py-3 rounded-xl font-semibold text-sm transition">
                <i class="fas fa-home"></i> Go to Homepage
            </a>
        </div>
        <div class="mt-10 flex items-center justify-center gap-2 text-slate-400">
            <img src="/images/semere_logo.png" alt="Logo" class="w-6 h-6 rounded-lg object-contain opacity-60">
            <span class="text-xs font-medium">Semere Primary Hospital</span>
        </div>
    </div>
</body>
</html>
