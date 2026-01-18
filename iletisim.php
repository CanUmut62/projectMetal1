<!DOCTYPE html>
<html lang="tr" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>İletişim - Yenikent Metal</title>
    <meta name="description"
        content="Ankara Yenikent Metal iletişim bilgileri, adres, telefon ve yol tarifi. Projeleriniz için fiyat teklifi alın.">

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
</head>

<body class="font-body text-gray-700 antialiased bg-gray-50 flex flex-col min-h-screen">

    <header class="bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center h-24">
                <div class="flex-shrink-0">
                    <a href="index.php">
                        <img src="assets/logo.png" alt="Yenikent Metal Logo" class="h-16 w-auto object-contain">
                    </a>
                </div>

                <nav class="hidden lg:flex space-x-8 items-center font-sans font-bold text-primary">
                    <a href="index.php" class="hover:text-accent transition">ANA SAYFA</a>

                    <a href="galeri.php" class="hover:text-accent transition">GALERİ</a>
                    <a href="iletisim.php" class="text-accent transition border-b-2 border-accent pb-1">İLETİŞİM</a>
                </nav>

                <div class="hidden lg:block">
                    <a href="tel:+905404628548"
                        class="bg-primary text-white px-6 py-3 rounded hover:bg-accent hover:text-white transition duration-300 font-bold text-sm">
                        HEMEN ARA
                    </a>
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

                <a href="galeri.php" class="hover:text-accent py-2 border-b border-gray-100">GALERİ</a>
                <a href="iletisim.php" class="text-accent py-2">İLETİŞİM</a>
            </nav>
        </div>
    </header>

    <section class="bg-primary text-white py-16">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-4xl font-bold mb-4">Bizimle İletişime Geçin</h1>
            <p class="text-gray-400 max-w-2xl mx-auto">Projeleriniz için fiyat teklifi almak veya sorularınız için bize
                telefon veya WhatsApp üzerinden ulaşabilirsiniz.</p>
        </div>
    </section>

    <section class="py-20">
        <div class="container mx-auto px-4">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-16">
                <div
                    class="bg-white p-8 rounded-xl shadow-lg border-t-4 border-accent hover:-translate-y-1 transition duration-300 text-center">
                    <div
                        class="w-16 h-16 bg-accent/10 rounded-full flex items-center justify-center text-accent text-3xl mx-auto mb-6">
                        <i class="fas fa-phone-alt"></i>
                    </div>
                    <h3 class="text-xl font-bold text-primary mb-3">Telefon</h3>
                    <p class="text-gray-600 mb-4">Hızlı iletişim ve teklif için bizi arayın.</p>
                    <a href="tel:+905404628548" class="text-lg font-bold text-accent hover:text-primary transition">0540
                        462 85 48</a>
                </div>

                <div
                    class="bg-white p-8 rounded-xl shadow-lg border-t-4 border-green-500 hover:-translate-y-1 transition duration-300 text-center">
                    <div
                        class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center text-green-600 text-3xl mx-auto mb-6">
                        <i class="fab fa-whatsapp"></i>
                    </div>
                    <h3 class="text-xl font-bold text-primary mb-3">WhatsApp</h3>
                    <p class="text-gray-600 mb-4">Fotoğraf gönderin, anında fiyat alın.</p>
                    <a href="https://wa.me/905404628548?text=Bilgi%20almak%20istiyorum" target="_blank"
                        class="text-lg font-bold text-green-600 hover:text-primary transition">Mesaj Gönder</a>
                </div>

                <div
                    class="bg-white p-8 rounded-xl shadow-lg border-t-4 border-accent hover:-translate-y-1 transition duration-300 text-center">
                    <div
                        class="w-16 h-16 bg-accent/10 rounded-full flex items-center justify-center text-accent text-3xl mx-auto mb-6">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <h3 class="text-xl font-bold text-primary mb-3">Adres</h3>
                    <p class="text-gray-600 mb-4">Atölyemizi ziyaret edebilirsiniz.</p>
                    <span class="text-lg font-bold text-gray-800">Fevzi Çakmak Mah. Yenikent San. Sit. 8. Cad. No:5
                        Sincan/ANKARA</span>
                </div>
            </div>

            <div class="bg-white p-2 rounded-xl shadow-lg h-[450px] overflow-hidden">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d48937.76865239632!2d32.5057969!3d39.9678385!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14d33a6f9f30e065%3A0x6c6d2c67b9a5260!2sYenikent%2C%20Sincan%2FAnkara!5e0!3m2!1str!2str!4v1700000000000!5m2!1str!2str"
                    width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>

        </div>
    </section>

    < <footer class="bg-[#070707] text-gray-300 pt-16 pb-8 border-t border-gray-800 mt-auto">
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
                <div>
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
                        <li><a href="index.html" class="hover:text-accent transition">Ana Sayfa</a></li>
                        <li><a href="index.html#hakkimizda" class="hover:text-accent transition">Hakkımızda</a></li>
                        <li><a href="index.html#hizmetler" class="hover:text-accent transition">Hizmetlerimiz</a></li>
                        <li><a href="galeri.html" class="hover:text-accent transition">Galeri</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-white font-bold text-lg mb-6">Çalışma Saatleri</h3>
                    <p class="text-sm text-gray-400">Pzt - Cmt: 08:30 - 18:30</p>
                    <p class="text-sm text-gray-400">Pazar: Kapalı</p>
                </div>
            </div>
            <div class="border-t border-gray-800 pt-8 text-center text-sm text-gray-500">
                <p>© 2026 Yenikent Metal. Tüm hakları saklıdır.</p>
            </div>
        </div>
        </footer>

        <a href="https://wa.me/905404628548?text=Bilgi%20almak%20istiyorum" target="_blank"
            class="fixed bottom-6 right-6 bg-green-500 text-white p-4 rounded-full shadow-lg hover:scale-110 duration-300 z-50 flex items-center justify-center w-14 h-14">
            <i class="fab fa-whatsapp text-3xl"></i>
        </a>

        <script>
            const btn = document.getElementById('mobile-menu-btn');
            const menu = document.getElementById('mobile-menu');

            btn.addEventListener('click', () => {
                menu.classList.toggle('hidden');
            });
        </script>
</body>

</html>