<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" href="{{ asset('images/icon.png') }}">

    <title>{{ config('app.name', 'Nusantara Study Academy') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    <!-- Styles / Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-200 font-sans antialiased">
    <!-- Header -->
    <header class="fixed top-0 left-0 right-0 z-10 bg-white shadow-md">
        <div class="container mx-auto p-4">
            <nav class="flex items-center justify-between">
                <a href="/" class="font-bold">
                    <img src="{{ asset('images/nsa.png') }}" alt="Nusantara Study Academy" class="h-8 w-auto">
                </a>
                <div class="space-x-4">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="text-gray-700 hover:text-gray-900">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}"
                                class="inline-block px-4 py-2 text-sm font-medium text-blue-700 bg-gray-100 rounded hover:bg-gray-200">
                                Masuk
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}"
                                    class="inline-block px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded hover:bg-blue-700">
                                    Daftar
                                </a>
                            @endif
                        @endauth
                    @endif
                </div>
            </nav>
        </div>
    </header>

    <main>
        <!-- Hero Section -->
        <section class="relative min-h-screen bg-cover bg-center pt-24"
            style="background-image: url('{{ asset('images/hero-2.jpg') }}');">
            <div class="absolute inset-0 bg-black/50"></div>
            <div class="relative container mx-auto px-6 flex items-center justify-between min-h-screen">
                <div class="text-left max-w-2xl">
                    <img src="{{ asset('images/icon.png') }}" alt="Icon" class="h-16 w-auto mb-4">
                    <h1 class="text-4xl md:text-6xl font-extrabold tracking-tight text-white">
                        Raih Prestasi Akademik Impianmu
                    </h1>
                    <p class="mt-4 text-lg text-gray-200">
                        Bergabunglah dengan ribuan siswa di seluruh Nusantara untuk belajar lebih cerdas, bukan lebih
                        keras.
                        Materi terstruktur dan guru berpengalaman siap membantumu.
                    </p>
                </div>
                <div class="flex flex-col gap-4">
                    <a href="#"
                        class="inline-block px-8 py-3 text-lg font-semibold text-white bg-blue-600 rounded-lg shadow-md hover:bg-blue-700 text-center">
                        Mulai Belajar Gratis
                    </a>
                    <a href="#features"
                        class="inline-block px-8 py-3 text-lg font-semibold text-white bg-transparent border border-white rounded-lg hover:bg-white/20 text-center">
                        Lihat Fitur
                    </a>
                </div>
            </div>
            <div
                class="absolute bottom-0 left-0 right-0 h-32 bg-gradient-to-t from-gray-50 dark:from-gray-900 to-transparent">
            </div>
        </section>

        <!-- Features Section -->
        <section id="features" class="py-20 bg-gray-50 dark:bg-gray-900">
            <div class="container mx-auto px-6 text-center">
                <h2 class="text-3xl font-bold text-gray-900 dark:text-white">Kenapa Memilih Kami?</h2>
                <p class="mt-2 text-gray-600 dark:text-gray-400">Platform belajar online yang dirancang untuk
                    kesuksesanmu.</p>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-12">
                    <!-- Feature 1 -->
                    <div class="p-8 bg-white dark:bg-gray-800 rounded-lg shadow-lg">
                        <h3 class="text-xl font-bold">Guru Profesional</h3>
                        <p class="mt-2 text-gray-600 dark:text-gray-400">Belajar dari para ahli di bidangnya yang
                            memiliki pengalaman mengajar bertahun-tahun.</p>
                    </div>
                    <!-- Feature 2 -->
                    <div class="p-8 bg-white dark:bg-gray-800 rounded-lg shadow-lg">
                        <h3 class="text-xl font-bold">Kurikulum Terupdate</h3>
                        <p class="mt-2 text-gray-600 dark:text-gray-400">Materi pelajaran selalu disesuaikan dengan
                            kurikulum nasional terbaru.</p>
                    </div>
                    <!-- Feature 3 -->
                    <div class="p-8 bg-white dark:bg-gray-800 rounded-lg shadow-lg">
                        <h3 class="text-xl font-bold">Belajar Fleksibel</h3>
                        <p class="mt-2 text-gray-600 dark:text-gray-400">Akses video, latihan soal, dan rangkuman kapan
                            saja dan di mana saja.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Testimonials Section -->
        <section class="py-20 bg-white dark:bg-gray-800">
            <div class="container mx-auto px-6">
                <h2 class="text-3xl font-bold text-center text-gray-900 dark:text-white">Apa Kata Mereka?</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mt-12">
                    <!-- Testimonial 1 -->
                    <div class="p-6 border border-gray-200 dark:border-gray-700 rounded-lg">
                        <p class="text-gray-600 dark:text-gray-400">"Materinya mudah dipahami dan sangat membantu saya
                            dalam persiapan ujian. Nilai saya meningkat drastis!"</p>
                        <div class="mt-4 font-semibold text-gray-900 dark:text-white">- Budi Santoso, Siswa SMA</div>
                    </div>
                    <!-- Testimonial 2 -->
                    <div class="p-6 border border-gray-200 dark:border-gray-700 rounded-lg">
                        <p class="text-gray-600 dark:text-gray-400">"Fitur latihan soalnya keren banget! Saya jadi bisa
                            mengukur kemampuan sebelum ujian sebenarnya."</p>
                        <div class="mt-4 font-semibold text-gray-900 dark:text-white">- Citra Lestari, Siswi SMP</div>
                    </div>
                    <!-- Testimonial 3 -->
                    <div class="p-6 border border-gray-200 dark:border-gray-700 rounded-lg">
                        <p class="text-gray-600 dark:text-gray-400">"Belajar jadi lebih menyenangkan dan tidak
                            membosankan. Terima kasih Nusantara Study Academy!"</p>
                        <div class="mt-4 font-semibold text-gray-900 dark:text-white">- Eka Wijaya, Siswa SMA</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="py-20 bg-blue-600">
            <div class="container mx-auto px-6 text-center">
                <h2 class="text-3xl font-bold text-white">Siap untuk Memulai Perjalanan Belajarmu?</h2>
                <p class="mt-2 text-blue-100">Daftar sekarang dan dapatkan akses ke materi-materi unggulan kami secara
                    gratis.</p>
                <a href="#"
                    class="mt-8 inline-block px-8 py-3 text-lg font-semibold text-blue-600 bg-white rounded-lg shadow-md hover:bg-gray-100">
                    Daftar Sekarang
                </a>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-50 dark:bg-gray-900">
        <div class="container mx-auto py-6 px-6 text-center text-gray-500 dark:text-gray-400 text-sm">
            &copy; {{ date('Y') }} Nusantara Study Academy. All Rights Reserved.
        </div>
    </footer>
</body>

</html>
