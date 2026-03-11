<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>Plawangan Cafe</title>
        <script src="https://cdn.tailwindcss.com"></script>
        <link
            href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Poppins:wght@300;400;500;600&display=swap"
            rel="stylesheet"
        />

        {{-- Link Fonts --}}
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Antic+Didone&display=swap" rel="stylesheet">

        <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        antic: ['"Antic Didone"', 'serif']
                    }
                }
            }
        }
        </script>

        <!-- My CSS -->
        <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
    </head>
    <body class="bg-white">
        <!-- NAVBAR -->
        <nav
            class="items-center px-8 py-4 bg-white sticky top-0 z-50 shadow-sm"
        >
            <div class="container mx-auto flex justify-between">
                <div class="flex items-center gap-2">
                    <div
                        class="w-9 h-9 rounded-full flex items-center justify-center"
                    >
                        <img src="{{ asset('img/logo/logo.png') }}" alt="PLAWANGAN CAFE">
                    </div>
                    <span class="text-base text-gray-800 font-antic"
                        id="#tes">Plawangan Cafe</span
                    >
                </div>
                <div class="flex items-center gap-8">
                    <a
                        href="#"
                        class="text-sm text-gray-700 hover:text-amber-800 font-medium"
                        >Home</a
                    >
                    <a
                        href="#"
                        class="text-sm text-gray-700 hover:text-amber-800"
                        >About</a
                    >
                    <a
                        href="#"
                        class="text-sm text-gray-700 hover:text-amber-800"
                        >About</a
                    >
                    <a
                        href="#"
                        class="text-sm text-gray-700 hover:text-amber-800"
                        >About</a
                    >
                    <a
                        href="#"
                        class="text-sm text-gray-700 hover:text-amber-800"
                        >Contact</a
                    >
                    <button class="nav-contact">Contact Us</button>
                </div>
            </div>
        </nav>

        <!-- HERO SECTION -->
        <section
            class="hero-bg relative overflow-hidden min-h-[420px] flex items-center"
        >
            <div
                class="container mx-auto px-8 py-12 flex items-center relative z-10"
            >
                <!-- Left Content -->
                <div class="w-1/2 pr-8">
                    <h1
                        class="font-display text-4xl font-bold text-gray-900 leading-tight mb-4"
                    >
                        Nikmati kopi segar dan<br />hidangan terbaik.
                    </h1>
                    <p
                        class="text-gray-600 text-sm mb-8 leading-relaxed max-w-xs"
                    >
                        Nikmati kopi segar dan menu lezat yang disajikan untuk
                        menemani momen santai Anda di Plawangan Cafe.
                    </p>
                    <div class="flex items-center gap-3">
                        <button class="btn-dark">Lihat Menu →</button>
                        <button class="btn-outline">Lihat Kami</button>
                    </div>
                </div>

                <!-- Right: Coffee Image & Badge -->
                <div class="w-1/2 relative flex justify-end items-start">
                    <!-- Trust badge -->
                    <div
                        class="badge-trust absolute top-0 right-0 z-20 text-center"
                    >
                        <div class="font-semibold text-gray-800 text-sm">
                            Trusted by 10,000 ++
                        </div>
                        <div class="text-gray-500 text-xs">Coffee Lovers!</div>
                    </div>

                    <!-- Coffee cup image placeholder with real warm styling -->
                    <div
                        class="w-full rounded-3xl overflow-hidden relative flex justify-center align-content-center"
                    >
                       <img src="{{ asset("img/products/main.png") }}" alt="Kopi Cangkir">
                    </div>

                    <!-- 50+ Menu badge -->
                    <div
                        class="badge-trust absolute bottom-0 left-0 z-20 text-center flex gap-5"
                    >
                        <div
                            class="w-8 h-8 bg-amber-100 rounded-lg flex items-center justify-center"
                        >
                            <svg
                                width="18"
                                height="18"
                                viewBox="0 0 18 18"
                                fill="none"
                            >
                                <path
                                    d="M3 5h12M3 9h8M3 13h5"
                                    stroke="#c07c2a"
                                    stroke-width="1.5"
                                    stroke-linecap="round"
                                />
                            </svg>
                        </div>
                        <div>
                            <div class="font-semibold text-gray-800 text-sm">
                                50+ Menu
                            </div>
                            <div class="text-gray-500 text-xs">
                                Pilihan tersedia
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- WHY CHOOSE US SECTION -->
        <section class="py-16 bg-white">
            <div class="container mx-auto px-8 flex items-center gap-12">
                <!-- Left: Image with play button -->
                <div class="w-5/12 relative">
                    <div
                        class="rounded-xl overflow-hidden"
                        style="
                            height: 280px;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            position: relative;
                        "
                    >
                    <img src="{{ asset("img/main/1.png") }}" alt="">
                    </div>
                </div>

                <!-- Right: Text content -->
                <div class="w-7/12">
                    <h2
                        class="font-display text-3xl font-bold text-gray-900 mb-8"
                    >
                        Mengapa Memilih Plawangan Cafe
                    </h2>

                    <div class="mb-6">
                        <div class="flex items-center gap-3 mb-2">
                            <div
                                class="w-8 h-8 bg-amber-100 rounded-full flex items-center justify-center"
                            >
                                <svg
                                    width="16"
                                    height="16"
                                    viewBox="0 0 16 16"
                                    fill="none"
                                >
                                    <path
                                        d="M8 2C5.8 2 4 3.8 4 6c0 3 4 8 4 8s4-5 4-8c0-2.2-1.8-4-4-4z"
                                        stroke="#c07c2a"
                                        stroke-width="1.2"
                                        fill="none"
                                    />
                                    <circle
                                        cx="8"
                                        cy="6"
                                        r="1.5"
                                        stroke="#c07c2a"
                                        stroke-width="1.2"
                                        fill="none"
                                    />
                                </svg>
                            </div>
                            <span class="font-semibold text-gray-800"
                                >Suasana Nyaman</span
                            >
                        </div>
                        <p class="text-gray-500 text-sm leading-relaxed pl-11">
                            Tempat yang nyaman untuk bersantai sambil menikmati
                            kopi dan hidangan favorit.
                        </p>
                    </div>

                    <div>
                        <div class="flex items-center gap-3 mb-2">
                            <div
                                class="w-8 h-8 bg-amber-100 rounded-full flex items-center justify-center"
                            >
                                <svg
                                    width="16"
                                    height="16"
                                    viewBox="0 0 16 16"
                                    fill="none"
                                >
                                    <path
                                        d="M3 5h10M3 8h7M3 11h5"
                                        stroke="#c07c2a"
                                        stroke-width="1.2"
                                        stroke-linecap="round"
                                    />
                                </svg>
                            </div>
                            <span class="font-semibold text-gray-800"
                                >Menu Berkualitas</span
                            >
                        </div>
                        <p class="text-gray-500 text-sm leading-relaxed pl-11">
                            Kopi segar dan berbagai menu pilihan disajikan
                            dengan cita rasa terbaik.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- MENU SECTION -->
        <section class="py-16 bg-white">
            <div class="container mx-auto px-8">
                <div class="text-center mb-10">
                    <h2
                        class="font-display text-3xl font-bold text-gray-900 mb-3"
                    >
                        Menu Andalan Kami
                    </h2>
                    <p
                        class="text-gray-500 text-sm max-w-md mx-auto leading-relaxed"
                    >
                        Berbagai pilihan kopi dan minuman segar yang disajikan
                        dengan rasa terbaik untuk menemani waktu santai Anda.
                    </p>
                </div>

                <div class="grid grid-cols-4 gap-5">
                    <!-- Cappucino -->
                    <div class="card-menu">
                        <div class="h-64 flex items-center justify-center">
                            <img src="{{ asset('img/products/1.png') }}" class="!h-full w-full object-cover" alt="">
                        </div>
                        <div class="px-3 py-3">
                            <div class="flex items-center justify-between mb-3">
                                <span class="font-medium text-gray-800 text-sm"
                                    >Cappucino</span
                                >
                                <span
                                    class="text-gray-700 text-sm font-semibold"
                                    >$4.50</span
                                >
                            </div>
                            <button class="btn-add">
                                <svg
                                    width="14"
                                    height="14"
                                    viewBox="0 0 14 14"
                                    fill="none"
                                >
                                    <path
                                        d="M7 2v10M2 7h10"
                                        stroke="#555"
                                        stroke-width="1.5"
                                        stroke-linecap="round"
                                    />
                                </svg>
                                Tambah Produk
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- INSTAGRAM SECTION -->
        <section class="section-ig py-14">
            <div class="container mx-auto px-8 text-center mb-8">
                <h2 class="font-display text-3xl font-bold text-gray-900 mb-2">
                    Ikuti kami di <span class="instagram-text">Instagram</span>
                </h2>
                <p
                    class="text-gray-500 text-sm max-w-xs mx-auto leading-relaxed"
                >
                    Tetap terhubung dengan Plawangan Cafe untuk update menu dan
                    promo terbaru.
                </p>
            </div>

            <!-- Instagram grid -->
            <div
                class="container mx-auto grid grid-cols-4 gap-0 w-full"
                style="height: 260px"
            >
                <div class="flex items-center justify-center overflow-hidden">
                   <img src="{{ asset('img/sosmed/1.png') }}" alt="">
                </div>
                <div class="flex items-center justify-center overflow-hidden">
                   <img src="{{ asset('img/sosmed/2.png') }}" alt="">
                </div>
                <div class="flex items-center justify-center overflow-hidden">
                   <img src="{{ asset('img/sosmed/3.png') }}" alt="">
                </div>
                <div class="flex items-center justify-center overflow-hidden">
                   <img src="{{ asset('img/sosmed/4.png') }}" alt="">
                </div>

            </div>

            <!-- Visit Us button -->
            <div class="text-center mt-12">
                <button class="btn-dark text-base px-10 py-3">
                    Kunjungi Kami
                </button>
            </div>
        </section>

        <!-- FOOTER -->
        <footer class="footer-dark text-gray-300 py-12 px-8">
            <div class="container mx-auto grid md:grid-cols-4 gap-10">

                <!-- Logo & Deskripsi -->
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <img src="{{ asset('img/logo/logo.png') }}" class="w-10 h-10" alt="">
                        <span class="text-white text-lg font-antic">Plawangan Cafe</span>
                    </div>
                    <p class="text-sm text-gray-400 leading-relaxed">
                        Tempat nongkrong nyaman dengan berbagai pilihan kopi,
                        minuman segar, dan makanan lezat. Cocok untuk bekerja,
                        bersantai, maupun berkumpul bersama teman.
                    </p>
                </div>

                <!-- Menu Cepat -->
                <div>
                    <h3 class="text-white font-semibold mb-4">Menu Cepat</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="hover:text-white">Beranda</a></li>
                        <li><a href="#" class="hover:text-white">Menu</a></li>
                        <li><a href="#" class="hover:text-white">Tentang Kami</a></li>
                        <li><a href="#" class="hover:text-white">Galeri</a></li>
                        <li><a href="#" class="hover:text-white">Kontak</a></li>
                    </ul>
                </div>

                <!-- Jam Buka -->
                <div>
                    <h3 class="text-white font-semibold mb-4">Jam Operasional</h3>
                    <ul class="text-sm space-y-2 text-gray-400">
                        <li>Senin - Jumat : 08:00 - 22:00</li>
                        <li>Sabtu : 09:00 - 23:00</li>
                        <li>Minggu : 09:00 - 22:00</li>
                    </ul>
                </div>

                <!-- Kontak -->
                <div>
                    <h3 class="text-white font-semibold mb-4">Kontak</h3>
                    <ul class="text-sm space-y-2 text-gray-400">
                        <li>📍 Surabaya, Indonesia</li>
                        <li>📞 +62 812 3456 7890</li>
                        <li>✉️ info@plawangancafe.com</li>
                    </ul>

                    <!-- Social Media -->
                    <div class="flex gap-4 mt-4">
                        <a href="#" class="hover:text-white">Instagram</a>
                        <a href="#" class="hover:text-white">Facebook</a>
                        <a href="#" class="hover:text-white">TikTok</a>
                    </div>
                </div>

            </div>

            <!-- Bottom -->
            <div class="border-t border-gray-700 mt-10 pt-6 text-center text-sm text-gray-400">
                © 2024 Plawangan Cafe. Semua Hak Dilindungi.
            </div>
        </footer>
    </body>
</html>
