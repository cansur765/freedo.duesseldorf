<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Freedo Düsseldorf – Tisch reservieren</title>
    <!-- Tailwind CSS per CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts: Playfair Display für den Logo-Look -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,900;1,700;1,900&display=swap" rel="stylesheet">

    <style>
        .font-logo {
            font-family: 'Playfair Display', serif;
        }
    </style>
</head>
<body class="bg-pink-100 text-black min-h-screen flex flex-col justify-between selection:bg-black selection:text-white">

    <!-- Header / Navigation -->
    <header class="bg-white border-b border-black/10 p-6 sticky top-0 z-50">
        <div class="max-w-6xl mx-auto flex justify-between items-center">
            <!-- Logo in der neuen Schriftart -->
            <h1 class="text-3xl font-black tracking-tight text-black font-logo">
                Free do <span class="text-zinc-500 text-sm font-sans font-medium capitalize tracking-normal">Düsseldorf</span>
            </h1>
            
            <!-- Social Media Buttons Header -->
            <div class="flex items-center space-x-3">
                <a href="https://www.instagram.com/freedo.duesseldorf/" 
                   target="_blank" 
                   rel="noopener noreferrer" 
                   class="flex items-center space-x-2 bg-black hover:bg-zinc-800 text-white px-4 py-2 rounded-full text-sm font-semibold transition duration-200 shadow-sm">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                    </svg>
                    <span>Instagram</span>
                </a>

                <a href="https://www.tiktok.com/@freedoduesseldorf" 
                   target="_blank" 
                   rel="noopener noreferrer" 
                   class="flex items-center space-x-2 bg-black hover:bg-zinc-800 text-white px-4 py-2 rounded-full text-sm font-semibold transition duration-200 shadow-sm">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                        <path d="M19.589 6.686a4.793 4.793 0 0 1-3.77-4.245V2h-3.445v13.672a2.896 2.896 0 0 1-5.201 1.743l-.002-.001.002.001a2.895 2.895 0 0 1 3.183-4.51v-3.5a6.329 6.329 0 0 0-5.394 2.13 6.338 6.338 0 0 0 .822 8.78 6.31 6.31 0 0 0 8.033-.424c1.802-1.76 2.37-4.38 2.37-6.845V9.48a8.188 8.188 0 0 0 4.782 1.523V7.558a4.823 4.823 0 0 1-1.38-.872z"/>
                    </svg>
                    <span>TikTok</span>
                </a>
            </div>
        </div>
    </header>

    <!-- Hauptbereich (Symmetrischer Abstand oben & unten) -->
    <main class="max-w-4xl mx-auto px-6 py-12 flex-grow flex flex-col justify-center items-center w-full">
        
        <!-- Hero Intro (Symmetrischer Abstand nach unten) -->
        <div class="text-center mb-12">
            <span class="bg-black text-white font-semibold text-xs px-4 py-1.5 rounded-full mb-6 inline-block uppercase tracking-widest shadow-sm">
                ✨ Coming Soon in Düsseldorf ✨
            </span>

            <!-- Hauptüberschrift im Logo-Font -->
            <h2 class="text-5xl md:text-6xl font-black mb-2 text-black tracking-tight leading-tight font-logo">
                Free do
            </h2>
            <p class="text-xl md:text-2xl font-bold text-black mb-4 font-logo tracking-tight">
                Feel free, do good
            </p>
            
            <p class="text-zinc-800 text-base max-w-xl mx-auto font-medium">
                📍 Mühlenstraße 8, 40213 Düsseldorf (Altstadt)
            </p>

            <!-- Navigation Dropdown Button -->
            <div class="relative inline-block text-left mt-3">
                <button onclick="toggleNavMenu()" 
                        type="button" 
                        class="inline-flex items-center space-x-2 text-xs font-bold uppercase tracking-wider bg-white border border-black/10 text-black px-5 py-2.5 rounded-full hover:bg-zinc-100 transition shadow-sm">
                    <span>🗺️ Route planen</span>
                    <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>

                <!-- Auswahl-Menü für Karten -->
                <div id="navMenu" 
                     class="hidden absolute left-1/2 -translate-x-1/2 mt-2 w-56 rounded-2xl bg-white border border-black/10 shadow-xl z-50 overflow-hidden text-left p-1.5">
                    <a href="https://maps.google.com/?q=Mühlenstraße+8,+40213+Düsseldorf" 
                       target="_blank" 
                       rel="noopener noreferrer"
                       class="flex items-center space-x-3 px-4 py-2.5 text-sm font-semibold text-black hover:bg-pink-50 rounded-xl transition">
                        <span>📍 Google Maps</span>
                    </a>
                    <a href="https://maps.apple.com/?address=Mühlenstraße+8,+40213+Düsseldorf" 
                       target="_blank" 
                       rel="noopener noreferrer"
                       class="flex items-center space-x-3 px-4 py-2.5 text-sm font-semibold text-black hover:bg-pink-50 rounded-xl transition">
                        <span>🍏 Apple Karten</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- TISCH RESERVIERUNGS-FORMULAR -->
        <div class="bg-white p-8 rounded-3xl border border-black/10 shadow-xl w-full max-w-2xl mb-12">
            
            <div class="border-b border-black/10 pb-4 mb-6 text-center">
                <h3 class="text-3xl font-black text-black uppercase tracking-wide font-logo">
                    Tisch Reservieren
                </h3>
                <p class="text-xs text-zinc-500 font-semibold mt-1">
                    Insgesamt 12 Tische (je max. 4 Personen) verfügbar
                </p>
            </div>

            <!-- Erfolgs- & Fehlermeldungen -->
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-800 px-4 py-3 rounded-xl mb-4 font-semibold text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-800 px-4 py-3 rounded-xl mb-4 font-semibold text-sm">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-800 px-4 py-3 rounded-xl mb-4 font-semibold text-sm">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            <form action="/reservieren" method="POST" class="space-y-5">
                @csrf

                <!-- Datum, Zeit & Personen Grid -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- Datum -->
                    <div>
                        <label class="block text-xs font-bold uppercase text-black mb-1">Wunschdatum</label>
                        <input type="date" name="reservation_date" required
                               class="w-full bg-pink-50 border border-black/10 rounded-xl px-4 py-3 text-black focus:outline-none focus:ring-2 focus:ring-black">
                    </div>

                    <!-- Uhrzeit -->
                    <div>
                        <label class="block text-xs font-bold uppercase text-black mb-1">Uhrzeit</label>
                        <select name="reservation_time" required
                                class="w-full bg-pink-50 border border-black/10 rounded-xl px-4 py-3 text-black focus:outline-none focus:ring-2 focus:ring-black">
                            <option value="17:00">17:00 Uhr</option>
                            <option value="18:00">18:00 Uhr</option>
                            <option value="19:00">19:00 Uhr</option>
                            <option value="20:00">20:00 Uhr</option>
                            <option value="21:00">21:00 Uhr</option>
                            <option value="22:00">22:00 Uhr</option>
                        </select>
                    </div>

                    <!-- Personenanzahl -->
                    <div>
                        <label class="block text-xs font-bold uppercase text-black mb-1">Gäste (Max 4)</label>
                        <select name="guests_count" required
                                class="w-full bg-pink-50 border border-black/10 rounded-xl px-4 py-3 text-black focus:outline-none focus:ring-2 focus:ring-black">
                            <option value="1">1 Person</option>
                            <option value="2">2 Personen</option>
                            <option value="3">3 Personen</option>
                            <option value="4" selected>4 Personen</option>
                        </select>
                    </div>
                </div>

                <!-- Kontaktdaten Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Name -->
                    <div>
                        <label class="block text-xs font-bold uppercase text-black mb-1">Dein Name</label>
                        <input type="text" name="guest_name" placeholder="z. B. Alex Miller" required
                               class="w-full bg-pink-50 border border-black/10 rounded-xl px-4 py-3 text-black placeholder-zinc-400 focus:outline-none focus:ring-2 focus:ring-black">
                    </div>

                    <!-- Telefon / WhatsApp -->
                    <div>
                        <label class="block text-xs font-bold uppercase text-black mb-1">Telefon / WhatsApp</label>
                        <input type="tel" name="guest_phone" placeholder="0176 12345678" required
                               class="w-full bg-pink-50 border border-black/10 rounded-xl px-4 py-3 text-black placeholder-zinc-400 focus:outline-none focus:ring-2 focus:ring-black">
                    </div>
                </div>

                <!-- E-Mail -->
                <div>
                    <label class="block text-xs font-bold uppercase text-black mb-1">E-Mail Adresse (für Bestätigung)</label>
                    <input type="email" name="guest_email" placeholder="alex@beispiel.de" required
                           class="w-full bg-pink-50 border border-black/10 rounded-xl px-4 py-3 text-black placeholder-zinc-400 focus:outline-none focus:ring-2 focus:ring-black">
                </div>

                <!-- Absenden Button -->
                <button type="submit" 
                        class="w-full bg-black text-white font-bold py-4 rounded-xl hover:bg-zinc-800 transition duration-200 shadow-md uppercase tracking-wider text-sm mt-2">
                    Tisch verbindlich anfragen 🚀
                </button>
            </form>
        </div>

        <!-- Schwarz & Weiß Social Media Buttons -->
        <div class="flex flex-wrap justify-center gap-4">
            <a href="https://www.instagram.com/freedo.duesseldorf/" 
               target="_blank" 
               rel="noopener noreferrer" 
               class="flex items-center space-x-3 bg-black text-white px-7 py-3.5 rounded-full font-bold hover:bg-zinc-800 hover:scale-105 transition duration-200 shadow-md">
                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                    <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                </svg>
                <span>Instagram</span>
            </a>

            <a href="https://www.tiktok.com/@freedoduesseldorf" 
               target="_blank" 
               rel="noopener noreferrer" 
               class="flex items-center space-x-3 bg-white border border-black/10 text-black px-7 py-3.5 rounded-full font-bold hover:bg-zinc-100 hover:scale-105 transition duration-200 shadow-md">
                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                    <path d="M19.589 6.686a4.793 4.793 0 0 1-3.77-4.245V2h-3.445v13.672a2.896 2.896 0 0 1-5.201 1.743l-.002-.001.002.001a2.895 2.895 0 0 1 3.183-4.51v-3.5a6.329 6.329 0 0 0-5.394 2.13 6.338 6.338 0 0 0 .822 8.78 6.31 6.31 0 0 0 8.033-.424c1.802-1.76 2.37-4.38 2.37-6.845V9.48a8.188 8.188 0 0 0 4.782 1.523V7.558a4.823 4.823 0 0 1-1.38-.872z"/>
                </svg>
                <span>TikTok</span>
            </a>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-black/10 p-6 text-center text-zinc-600 text-sm font-medium">
        &copy; 2026 Freedo Düsseldorf • Mühlenstraße 8, 40213 Düsseldorf
    </footer>

    <!-- Script für das Karten-Dropdown -->
    <script>
        function toggleNavMenu() {
            const menu = document.getElementById('navMenu');
            menu.classList.toggle('hidden');
        }

        // Schließt das Menü, wenn man außerhalb klickt
        window.addEventListener('click', function(e) {
            const button = e.target.closest('button');
            const menu = document.getElementById('navMenu');
            if (!button || !button.contains(e.target)) {
                if (menu && !menu.classList.contains('hidden') && !e.target.closest('#navMenu')) {
                    menu.classList.add('hidden');
                }
            }
        });
    </script>

</body>
</html>