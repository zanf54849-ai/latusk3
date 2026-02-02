<!DOCTYPE html>
<html lang="en" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join MOTO PARTS | High Performance Garage</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;900&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #0f0f0f;
        }

        .moto-text {
            font-family: 'Orbitron', sans-serif;
        }

        .industrial-card {
            background: rgba(30, 30, 30, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid #333;
            box-shadow: 0 0 40px rgba(0,0,0,0.5);
        }

        .red-glow:focus {
            box-shadow: 0 0 15px rgba(255, 77, 77, 0.4);
            border-color: #ff4d4d !important;
        }
    </style>
</head>

<body class="h-full antialiased overflow-hidden text-gray-200">
    <div class="relative min-h-screen flex items-center justify-center p-6 bg-cover bg-center" style="background-image: url('{{ asset('assets/img/moto-hero.png') }}');">
        <!-- Persistent Overlay -->
        <div class="absolute inset-0 bg-gradient-to-br from-black/80 to-red-900/40"></div>

        <div class="relative z-10 w-full max-w-md">
            <!-- Brand Logo -->
            <div class="text-center mb-8">
                <h1 class="moto-text text-5xl font-black tracking-tighter text-[#ff4d4d] drop-shadow-[0_0_15px_rgba(255,77,77,0.5)] italic">MOTO PARTS</h1>
                <p class="text-gray-400 text-[11px] uppercase tracking-[0.3em] mt-3 font-bold">Create Your Performance Account</p>
            </div>

            <div class="industrial-card rounded-2xl p-8 border-t-2 border-t-[#ff4d4d]">
                @if (session('message'))
                    <div class="mb-6 p-4 rounded-xl bg-red-900/30 border border-red-500/50 text-red-200 text-sm flex items-start gap-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                        <span>{{ session('message') }}</span>
                    </div>
                @endif

                <form action="{{ route('actionregister') }}" method="post" class="space-y-5">
                    @csrf
                    
                    <div>
                        <label class="block text-gray-500 text-[10px] uppercase tracking-widest mb-2 font-bold">Full Name</label>
                        <div class="relative group">
                            <input type="text" name="username" placeholder="Your Name" required
                                class="w-full bg-[#1a1a1a] border-2 border-gray-800 rounded-lg py-3 px-4 text-white placeholder-gray-600 outline-none transition-all red-glow">
                        </div>
                    </div>

                    <div>
                        <label class="block text-gray-500 text-[10px] uppercase tracking-widest mb-2 font-bold">Email Address</label>
                        <input type="email" name="email" placeholder="email@garage.com" required
                            class="w-full bg-[#1a1a1a] border-2 border-gray-800 rounded-lg py-3 px-4 text-white placeholder-gray-600 outline-none transition-all red-glow">
                    </div>

                    <div>
                        <label class="block text-gray-500 text-[10px] uppercase tracking-widest mb-2 font-bold">Password</label>
                        <input type="password" name="password" placeholder="••••••••" required
                            class="w-full bg-[#1a1a1a] border-2 border-gray-800 rounded-lg py-3 px-4 text-white placeholder-gray-600 outline-none transition-all red-glow">
                    </div>

                    <div class="hidden">
                        <input type="text" name="role" value="Guest" readonly>
                    </div>

                    <button type="submit" class="w-full bg-[#ff4d4d] hover:bg-[#ff1a1a] text-white font-black uppercase tracking-widest py-4 rounded-lg transition-all transform hover:-translate-y-1 active:scale-[0.98] shadow-lg shadow-red-900/20 mt-4">
                        REGISTER NOW
                    </button>
                    
                    <div class="pt-6 border-t border-gray-800 text-center">
                        <p class="text-gray-500 text-xs">
                            Already have an account? 
                            <a href="/admin/login" class="text-[#ff4d4d] hover:text-[#ff1a1a] font-bold transition-colors ml-1">Log in here</a>
                        </p>
                    </div>
                </form>
            </div>

            <div class="flex flex-col items-center gap-6 mt-10">
                <a href="/" class="text-gray-500 hover:text-[#ff4d4d] transition-all text-sm font-bold uppercase tracking-widest flex items-center gap-2 group">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 transition-transform group-hover:-translate-x-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                    Back to Garage
                </a>
                
                <p class="text-[10px] text-gray-600 uppercase tracking-[0.4em] font-bold">
                    &copy; {{ date('Y') }} MOTO PARTS INDONESIA
                </p>
            </div>
        </div>
    </div>
</body>

</html>
