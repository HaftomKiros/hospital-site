<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Session Expired — Semere Primary Hospital</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-blue-50 flex items-center justify-center p-4">

    <div class="w-full max-w-md text-center">

        {{-- Icon --}}
        <div class="w-24 h-24 bg-amber-100 rounded-3xl flex items-center justify-center mx-auto mb-6 shadow-sm">
            <i class="fas fa-clock text-amber-500 text-4xl"></i>
        </div>

        {{-- Heading --}}
        <h1 class="text-2xl font-extrabold text-slate-800 mb-2">Session Expired</h1>
        <p class="text-slate-500 text-sm leading-relaxed mb-8">
            Your session timed out for security reasons.<br>
            Please go back and try again — your data is safe.
        </p>

        {{-- Action buttons --}}
        <div class="flex flex-col sm:flex-row gap-3 justify-center">
            <button onclick="history.back()"
                    class="inline-flex items-center justify-center gap-2 bg-primary-600 hover:bg-primary-700 text-white px-6 py-3 rounded-xl font-semibold text-sm transition shadow-sm hover:shadow-md">
                <i class="fas fa-arrow-left"></i> Go Back & Retry
            </button>
            <a href="/"
               class="inline-flex items-center justify-center gap-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 px-6 py-3 rounded-xl font-semibold text-sm transition">
                <i class="fas fa-home"></i> Go to Homepage
            </a>
        </div>

        {{-- Hospital branding --}}
        <div class="mt-10 flex items-center justify-center gap-2 text-slate-400">
            <img src="/images/semere_logo.png" alt="Logo" class="w-6 h-6 rounded-lg object-contain opacity-60">
            <span class="text-xs font-medium">Semere Primary Hospital</span>
        </div>

    </div>

    {{-- Auto-reload after 10 seconds with countdown --}}
    <script>
        let seconds = 10;
        const timer = setInterval(() => {
            seconds--;
            const el = document.getElementById('countdown');
            if (el) el.textContent = seconds;
            if (seconds <= 0) {
                clearInterval(timer);
                history.back();
            }
        }, 1000);
    </script>

    {{-- Countdown hint --}}
    <div class="fixed bottom-6 left-1/2 -translate-x-1/2 bg-slate-800 text-white text-xs font-medium px-4 py-2 rounded-full shadow-lg">
        Going back automatically in <span id="countdown">10</span>s
    </div>

</body>
</html>
