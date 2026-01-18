<!DOCTYPE html>
<html lang="tr" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yenikent Metal - Ankara Metal Çözümleri</title>
    <meta name="description"
        content="Ankara Yenikent Metal; demir doğrama, ferforje, çelik konstrüksiyon ve lazer kesim hizmetleri sunar.">

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;700&family=Lato:wght@400;700&display=swap"
        rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#1a1a1a',
                        accent: '#d97706',
                        secondary: '#f3f4f6'
                    },
                    fontFamily: {
                        sans: ['Heebo', 'sans-serif'],
                        body: ['Lato', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        /* Sütunlu Galeri Yapısı */
        .masonry-grid {
            column-count: 2;
            column-gap: 1rem;
        }

        @media (min-width: 768px) {
            .masonry-grid {
                column-count: 3;
            }
        }

        @media (min-width: 1024px) {
            .masonry-grid {
                column-count: 4;
            }
        }

        .masonry-item {
            break-inside: avoid;
            margin-bottom: 1rem;
        }

        /* Gradient Overlay Animasyonu */
        .gallery-expanded {
            max-height: none !important;
            /* Açıldığında sınır kalkar */
        }

        .gallery-expanded #gallery-overlay {
            display: none;
            /* Açıldığında buton ve perde kaybolur */
        }
    </style>
</head>

<body class="font-body text-gray-700 antialiased">

    <div class="bg-gray-100 border-b border-gray-200 hidden md:block">
        <div class="container mx-auto px-4 py-2 flex justify-between items-center text-sm">
            <div class="flex space-x-6 text-gray-600">
                <a href="tel:+905404628548" class="hover:text-accent transition"><i
                        class="fas fa-phone-alt mr-2"></i>0540 462 85 48</a>
                <a href="mailto:yenikentmetal@gmail.com" class="hover:text-accent transition"><i
                        class="fas fa-envelope mr-2"></i>yenikentmetal@gmail.com</a>
                <span class="hover:text-accent transition"><i class="fas fa-map-marker-alt mr-2"></i>Ankara,
                    Türkiye</span>
            </div>
            <div class="flex space-x-4">
                <a href="#" class="text-gray-500 hover:text-accent transition"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="text-gray-500 hover:text-accent transition"><i class="fab fa-instagram"></i></a>
            </div>
        </div>
    </div>

    <header class="bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center h-24">
                <div class="flex-shrink-0">
                    <a href="index.php">
                        <img src="assets/logo.png" alt="Yenikent Metal Logo" class="h-16 w-auto object-contain"
                            onerror="this.style.display='none'; this.nextElementSibling.style.display='block'">
                        <span class="text-2xl font-bold text-primary hidden">YENIKENT METAL</span>
                    </a>
                </div>
                <nav class="hidden lg:flex space-x-8 items-center font-sans font-bold text-primary">
                    <a href="index.php" class="hover:text-accent transition">ANA SAYFA</a>
                    <a href="galeri.php" class="hover:text-accent transition">GALERİ</a>
                    <a href="iletisim.php" class="hover:text-accent transition">İLETİŞİM</a>
                </nav>
                <div class="hidden lg:block">
                    <a href="tel:+905404628548"
                        class="bg-primary text-white px-6 py-3 rounded hover:bg-accent hover:text-white transition duration-300 font-bold text-sm">HEMEN
                        ARA</a>
                </div>
                <div class="lg:hidden">
                    <button id="mobile-menu-btn" class="text-primary hover:text-accent focus:outline-none">
                        <i class="fas fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>
        </div>
        <div id="mobile-menu" class="hidden lg:hidden bg-white border-t transition-all duration-300">
            <nav class="flex flex-col p-4 space-y-4 font-bold text-primary text-center">
                <a href="index.php" class="hover:text-accent py-2 border-b border-gray-100">ANA SAYFA</a>

                <a href="galeri.php" class="hover:text-accent py-2 border-b border-gray-100">REFERANSLAR</a>
                <a href="iletisim.php" class="hover:text-accent py-2">İLETİŞİM</a>
            </nav>
        </div>
    </header>

    <section class="relative bg-gray-900 text-white py-32 lg:py-48">
        <div class="absolute inset-0 overflow-hidden">
            <img src="assets/hero.jpg" alt="Metal İşçiliği" class="w-full h-full object-cover opacity-30">
        </div>
        <div class="container mx-auto px-4 relative z-10 text-center lg:text-left">
            <div class="max-w-3xl">
                <span class="text-accent font-bold tracking-wider uppercase mb-2 block">Yenikent Metal</span>
                <h1 class="text-4xl lg:text-6xl font-extrabold mb-6 leading-tight">Güvenilir <span
                        class="text-accent">Metal</span> Çözümleri</h1>
                <p class="text-lg lg:text-xl text-gray-300 mb-8 leading-relaxed">Ankara'da paslanmaz çelik, alüminyum,
                    bakır ve demir ürünleri ile lazer kesim, büküm ve montaj hizmetinde kalite ve hızın adresi.</p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                    <a href="#iletisim"
                        class="bg-accent text-white px-8 py-4 rounded font-bold hover:bg-white hover:text-primary transition duration-300 text-center">Teklif
                        Alın</a>
                    <a href="#hizmetler"
                        class="border-2 border-white text-white px-8 py-4 rounded font-bold hover:bg-white hover:text-primary transition duration-300 text-center">Hizmetlerimiz</a>
                </div>
            </div>
        </div>
    </section>

    <section id="hakkimizda" class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="flex flex-col lg:flex-row gap-12 items-center">
                <div class="w-full lg:w-1/2">
                    <div class="relative group">
                        <img src="assets/about.jpg" alt="Hakkımızda"
                            class="rounded-lg shadow-xl w-full object-cover h-[400px] lg:h-[500px]">
                        <div class="absolute -bottom-6 -right-6 bg-accent p-8 rounded-lg shadow-lg hidden md:block">
                            <p class="text-4xl font-bold text-white">25+</p>
                            <p class="text-white text-sm uppercase tracking-wide">Yıllık Tecrübe</p>
                        </div>
                    </div>
                </div>
                <div class="w-full lg:w-1/2">
                    <span class="text-accent font-bold uppercase tracking-wider text-sm mb-2 block">Hakkımızda</span>
                    <h2 class="text-3xl lg:text-4xl font-bold text-primary mb-6">Yenikent Metal – Güvenilir Çözüm
                        Ortağınız</h2>
                    <p class="text-gray-600 mb-4 leading-relaxed">Yenikent Metal, Ankara’da demir doğrama, ferforje
                        imalatı ve çelik konstrüksiyon alanlarında kaliteli, güvenilir ve estetik çözümler sunar.</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mt-8">
                        <div class="flex items-start">
                            <div class="bg-gray-100 p-3 rounded-full mr-4 text-accent"><i
                                    class="fas fa-check-circle text-xl"></i></div>
                            <div>
                                <h4 class="font-bold text-primary">Profesyonel Ekip</h4>
                                <p class="text-sm text-gray-500">Alanında uzman kadro.</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <div class="bg-gray-100 p-3 rounded-full mr-4 text-accent"><i
                                    class="fas fa-clock text-xl"></i></div>
                            <div>
                                <h4 class="font-bold text-primary">Hızlı Teslimat</h4>
                                <p class="text-sm text-gray-500">Zamanında proje teslimi.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="hizmetler" class="py-20 bg-secondary">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <span class="text-accent font-bold uppercase tracking-wider text-sm">Neler Yapıyoruz?</span>
                <h2 class="text-3xl lg:text-4xl font-bold text-primary mt-2">Hizmetlerimiz</h2>
                <div class="w-24 h-1 bg-accent mx-auto mt-4 rounded"></div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div
                    class="bg-white p-8 rounded-lg shadow-md hover:shadow-xl transition-all duration-300 group hover:-translate-y-2">
                    <div
                        class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center text-accent text-2xl mb-6 group-hover:bg-accent group-hover:text-white transition">
                        <i class="fas fa-hammer"></i>
                    </div>
                    <h3 class="text-xl font-bold text-primary mb-3">Demir Doğrama</h3>
                    <p class="text-gray-600 mb-4">Kapı, pencere, korkuluk ve özel ölçüde demir doğrama imalatlarıyla
                        güçlü ve estetik çözümler.</p>
                </div>
                <div
                    class="bg-white p-8 rounded-lg shadow-md hover:shadow-xl transition-all duration-300 group hover:-translate-y-2">
                    <div
                        class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center text-accent text-2xl mb-6 group-hover:bg-accent group-hover:text-white transition">
                        <i class="fas fa-layer-group"></i>
                    </div>
                    <h3 class="text-xl font-bold text-primary mb-3">Ferforje & Korkuluk</h3>
                    <p class="text-gray-600 mb-4">Balkon, merdiven ve bahçeler için estetik ve dayanıklı ferforje
                        uygulamaları.</p>
                </div>
                <div
                    class="bg-white p-8 rounded-lg shadow-md hover:shadow-xl transition-all duration-300 group hover:-translate-y-2">
                    <div
                        class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center text-accent text-2xl mb-6 group-hover:bg-accent group-hover:text-white transition">
                        <i class="fas fa-warehouse"></i>
                    </div>
                    <h3 class="text-xl font-bold text-primary mb-3">Çelik Çatı Sistemleri</h3>
                    <p class="text-gray-600 mb-4">Endüstriyel yapılar, ahır ve depolar için sağlam çelik çatı çözümleri.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-16 bg-primary text-white">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                <div>
                    <div class="text-4xl font-bold text-accent mb-2">350+</div>
                    <div class="text-gray-400">Tamamlanan İş</div>
                </div>
                <div>
                    <div class="text-4xl font-bold text-accent mb-2">350+</div>
                    <div class="text-gray-400">Mutlu Müşteri</div>
                </div>
                <div>
                    <div class="text-4xl font-bold text-accent mb-2">12+</div>
                    <div class="text-gray-400">Profesyonel Çalışan</div>
                </div>
                <div>
                    <div class="text-4xl font-bold text-accent mb-2">25+</div>
                    <div class="text-gray-400">Yıllık Deneyim</div>
                </div>
            </div>
        </div>
    </section>

    <section id="galeri" class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <span class="text-accent font-bold uppercase tracking-wider text-sm">Portföyümüz</span>
                <h2 class="text-3xl font-bold text-primary mt-2">Son Çalışmalarımız</h2>
                <p class="text-gray-500 mt-4">Tamamlanan projelerimizden bazı kareler</p>
            </div>

            <div class="relative h-[600px] overflow-hidden">

                <div id="homepage-gallery" class="masonry-grid">
                </div>

                <div
                    class="absolute bottom-0 left-0 w-full h-48 bg-gradient-to-t from-white via-white/90 to-transparent flex items-end justify-center pb-8 z-10">
                    <a href="galeri.php"
                        class="bg-white border-2 border-accent text-accent px-8 py-3 rounded-full hover:bg-accent hover:text-white transition duration-300 font-bold shadow-lg flex items-center gap-2 group">
                        <span>Tüm Galeriye Git</span>
                        <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                    </a>
                </div>
            </div>

        </div>
    </section>

    <footer class="bg-[#070707] text-gray-300 pt-16 pb-8 border-t border-gray-800">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-12">
                <div>
                    <img src="assets/logo.png" alt="Yenikent Metal"
                        class="h-12 mb-6 object-contain filter grayscale hover:grayscale-0 transition">
                    <p class="text-sm mb-6">Ankara’da metal sektöründe kaliteli, hızlı ve uygun fiyatlı çözümlerin
                        adresi.</p>
                    <div class="flex space-x-4">
                        <a href="#"
                            class="w-8 h-8 rounded border border-gray-600 flex items-center justify-center hover:bg-white hover:text-primary transition"><i
                                class="fab fa-facebook-f"></i></a>
                        <a href="#"
                            class="w-8 h-8 rounded border border-gray-600 flex items-center justify-center hover:bg-white hover:text-primary transition"><i
                                class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <div id="iletisim">
                    <h3 class="text-white font-bold text-lg mb-6">İletişim</h3>
                    <ul class="space-y-4 text-sm">
                        <li class="flex items-start"><i
                                class="fas fa-map-marker-alt mt-1 mr-3 text-accent"></i><span>Ankara, Türkiye
                                (Yenikent)</span></li>
                        <li class="flex items-center"><i class="fas fa-phone-alt mr-3 text-accent"></i><a
                                href="tel:+905404628548" class="hover:text-white transition">0540 462 85 48</a></li>
                        <li class="flex items-center"><i class="far fa-envelope mr-3 text-accent"></i><a
                                href="mailto:yenikentmetal@gmail.com"
                                class="hover:text-white transition">yenikentmetal@gmail.com</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-white font-bold text-lg mb-6">Hızlı Menü</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="hover:text-accent transition">Ana Sayfa</a></li>
                        <li><a href="#hakkimizda" class="hover:text-accent transition">Hakkımızda</a></li>
                        <li><a href="#hizmetler" class="hover:text-accent transition">Hizmetlerimiz</a></li>
                        <li><a href="#iletisim" class="hover:text-accent transition">İletişim</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-white font-bold text-lg mb-6">Çalışma Saatleri</h3>
                    <p class="text-sm text-gray-400">Pzt - Cmt: 08:30 - 18:30</p>
                    <p class="text-sm text-gray-400">Pazar: Kapalı</p>
                </div>
            </div>
            <div class="border-t border-gray-800 pt-8 text-center text-sm text-gray-500">
                <p>&copy; 2026 Yenikent Metal. Tüm hakları saklıdır.</p>
            </div>
        </div>
    </footer>

    <a href="https://wa.me/905404628548?text=Bilgi%20almak%20istiyorum" target="_blank"
        class="fixed bottom-6 right-6 bg-green-500 text-white p-4 rounded-full shadow-lg hover:bg-green-600 transition z-50 flex items-center justify-center w-14 h-14 hover:scale-110 duration-300">
        <i class="fab fa-whatsapp text-3xl"></i>
    </a>

    <script>
        // 1. Mobil Menü
        const btn = document.getElementById('mobile-menu-btn');
        const menu = document.getElementById('mobile-menu');
        btn.addEventListener('click', () => {
            menu.classList.toggle('hidden');
        });

        // Ana Sayfa Galeri (Sadece ilk 8 resim yeterli)
        const galleryContainer = document.getElementById('homepage-gallery');
        // Sadece 8 tane gösteriyoruz, fazlası galeri sayfasında
        for (let i = 1; i <= 8; i++) {
            const imgWrapper = document.createElement('div');
            imgWrapper.className = 'masonry-item relative group overflow-hidden rounded-lg';

            const img = document.createElement('img');
            img.src = `assets/${i}.jpg`;
            img.alt = `Proje ${i}`;
            img.className = 'w-full h-auto object-cover';

            imgWrapper.appendChild(img);
            galleryContainer.appendChild(imgWrapper);
        }

        // 3. Galeri Genişletme Fonksiyonu
        function expandGallery() {
            const wrapper = document.getElementById('gallery-wrapper');
            const overlay = document.getElementById('gallery-overlay');

            // Yüksekliği içeriğe göre ayarla
            wrapper.style.height = wrapper.scrollHeight + "px";

            // Overlay'i yavaşça yok et
            overlay.classList.add('opacity-0', 'pointer-events-none');

            // CSS transition bitince yüksekliği tamamen serbest bırak (responsive olması için)
            setTimeout(() => {
                wrapper.style.height = 'auto';
                wrapper.classList.remove('overflow-hidden');
            }, 1000);
        }
    </script>
</body>

</html>