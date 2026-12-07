<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Room Service QR Code — {{ $settings->site_name ?? 'Vizit Hotel & Suites' }}</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        pitch: '#000000',
                    },
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        @media print {
            .no-print {
                display: none !important;
            }
            body {
                background: white !important;
                color: black !important;
                padding: 0 !important;
            }
            .qr-stand {
                border: 2px solid #000 !important;
                box-shadow: none !important;
                margin: 0 auto !important;
                max-width: 100% !important;
            }
        }
    </style>
</head>
<body class="bg-slate-950 text-white min-h-screen flex flex-col items-center justify-center p-4 sm:p-6 lg:p-8">

    <!-- Top Action Ribbon (Hidden when printing) -->
    <div class="no-print mb-8 flex items-center gap-3">
        <a href="{{ route('catalog.index') }}" class="px-4 py-2 rounded-xl bg-zinc-900 border border-zinc-800 text-xs font-bold text-zinc-300 hover:text-white transition-colors">
            ← Back to Digital Catalog
        </a>
        <button onclick="window.print()" class="px-5 py-2 rounded-xl bg-amber-500 hover:bg-amber-600 text-zinc-950 text-xs font-black transition-colors shadow-lg shadow-amber-500/20 flex items-center gap-2">
            <span>🖨️ Print Desk Display</span>
        </button>
    </div>

    <!-- Printable In-Room Desk Stand / Plaque -->
    <div class="qr-stand w-full max-w-md bg-zinc-900/90 backdrop-blur-xl border border-zinc-800 rounded-3xl p-8 sm:p-10 shadow-2xl text-center space-y-8 relative overflow-hidden">
        
        <!-- Gold Accent Line -->
        <div class="absolute top-0 inset-x-0 h-1.5 bg-gradient-to-r from-amber-400 via-amber-500 to-amber-600"></div>

        <!-- Hotel Brand -->
        <div class="space-y-2">
            <div class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-amber-500/10 border border-amber-500/30 text-amber-500 font-black text-xl mx-auto">
                V
            </div>
            <h1 class="text-2xl font-black tracking-tight text-white uppercase">
                VIZIT HOTEL & SUITES
            </h1>
            <p class="text-xs font-bold tracking-widest text-amber-500 uppercase">
                24/7 Digital Room Service & Bar
            </p>
        </div>

        <!-- Instructions -->
        <div class="space-y-1">
            <p class="text-sm font-bold text-zinc-200">
                Scan with your phone camera
            </p>
            <p class="text-xs text-zinc-400">
                To view our gourmet food menu, cellar drinks, and order directly to your room.
            </p>
        </div>

        <!-- High-Resolution QR Code Frame -->
        <div class="p-6 bg-white rounded-2xl shadow-xl border-4 border-amber-500/30 inline-block">
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=260x260&data={{ urlencode(route('catalog.index')) }}" 
                 alt="Catalog QR Code" 
                 class="w-56 h-56 mx-auto object-contain">
        </div>

        <!-- Direct Contact Footer -->
        <div class="pt-4 border-t border-zinc-800 space-y-1 text-xs text-zinc-400">
            <p class="font-bold text-zinc-300">Front Desk & Room Service Hotline:</p>
            <p class="font-mono text-amber-400 font-bold text-sm">+234 816 325 9205</p>
            <p class="text-[10px] text-zinc-500 mt-2">Namuna Street off Godwin Abbe Way, Benin City, Edo State</p>
        </div>

    </div>

</body>
</html>
