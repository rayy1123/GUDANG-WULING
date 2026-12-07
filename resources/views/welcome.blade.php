<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome | Gudang Wuling Kramat Jati</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #f5f5f5;
            color: #222;
        }

        /* NAVBAR */
        .navbar {
            width: 100%;
            height: 85px;
            padding: 0 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #fff;
            box-shadow: 0 3px 15px rgba(0,0,0,.08);
            position: fixed;
            top: 0;
            z-index: 1000;
        }

        .logo {
            font-size: 27px;
            font-weight: 800;
            color: #d71920;
            letter-spacing: 2px;
        }

        .logo span {
            color: #222;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 35px;
        }

        .nav-menu a {
            text-decoration: none;
            color: #333;
            font-size: 14px;
            font-weight: 600;
            transition: .3s;
        }

        .nav-menu a:hover {
            color: #d71920;
        }

        .nav-buttons {
            display: flex;
            gap: 12px;
        }

        .btn {
            padding: 11px 23px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
            transition: .3s;
        }

        .btn-login {
            color: #d71920;
            border: 2px solid #d71920;
        }

        .btn-login:hover {
            background: #d71920;
            color: #fff;
        }

        .btn-register {
            background: #d71920;
            color: #fff;
            border: 2px solid #d71920;
        }

        .btn-register:hover {
            background: #a80f16;
            border-color: #a80f16;
        }

        /* HERO */
        .hero {
            min-height: 720px;
            padding: 150px 9% 90px;
            display: flex;
            align-items: center;
            background:
                linear-gradient(90deg, rgba(0,0,0,.88), rgba(0,0,0,.58), rgba(0,0,0,.25)),
                url('https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?auto=format&fit=crop&w=2000&q=85');
            background-position: center;
            background-size: cover;
        }

        .hero-content {
            max-width: 720px;
            color: #fff;
        }

        .hero-label {
            display: inline-block;
            padding: 9px 18px;
            background: #d71920;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 2px;
            margin-bottom: 25px;
        }

        .hero h1 {
            font-size: 58px;
            line-height: 1.2;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .hero h1 span {
            color: #ed1c24;
        }

        .hero h2 {
            font-size: 25px;
            font-weight: 600;
            margin-bottom: 22px;
        }

        .hero p {
            font-size: 15px;
            line-height: 1.9;
            color: #e4e4e4;
            max-width: 620px;
            margin-bottom: 35px;
        }

        .hero-buttons {
            display: flex;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .btn-main {
            background: #d71920;
            color: #fff;
            padding: 15px 30px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
            transition: .3s;
        }

        .btn-main:hover {
            background: #a80f16;
            transform: translateY(-3px);
        }

        .btn-outline {
            border: 2px solid #fff;
            color: #fff;
            padding: 13px 28px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: .3s;
        }

        .btn-outline:hover {
            background: #fff;
            color: #222;
        }

        /* CONTACT SIDEBAR */
        .contact-sidebar {
            position: fixed;
            left: 0;
            top: 42%;
            z-index: 900;
        }

        .contact-toggle {
            background: #d71920;
            color: #fff;
            border: none;
            padding: 17px 13px;
            border-radius: 0 8px 8px 0;
            cursor: pointer;
            font-family: inherit;
            font-weight: 700;
            writing-mode: vertical-rl;
            transform: rotate(180deg);
            letter-spacing: 1px;
        }

        .contact-links {
            display: none;
            position: absolute;
            left: 0;
            bottom: 0;
            transform: translateY(100%);
            background: #fff;
            min-width: 175px;
            box-shadow: 0 5px 20px rgba(0,0,0,.15);
            border-radius: 0 8px 8px 0;
            overflow: hidden;
        }

        .contact-links.show {
            display: block;
        }

        .contact-links a {
            display: block;
            padding: 13px 18px;
            text-decoration: none;
            color: #333;
            font-size: 13px;
            font-weight: 600;
            border-bottom: 1px solid #eee;
        }

        .contact-links a:hover {
            background: #d71920;
            color: #fff;
        }

        /* ABOUT */
        .about {
            padding: 90px 10%;
            text-align: center;
            background: #fff;
        }

        .section-label {
            color: #d71920;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 2px;
            margin-bottom: 12px;
        }

        .about h2 {
            font-size: 34px;
            font-weight: 800;
            margin-bottom: 20px;
        }

        .about h2 span {
            color: #d71920;
        }

        .about p {
            max-width: 850px;
            margin: auto;
            color: #666;
            font-size: 14px;
            line-height: 2;
        }

        .about-line {
            width: 65px;
            height: 4px;
            background: #d71920;
            margin: 25px auto;
            border-radius: 5px;
        }

        /* CTA */
        .cta {
            padding: 65px 8%;
            background: #171717;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 30px;
        }

        .cta h2 {
            font-size: 27px;
            margin-bottom: 10px;
        }

        .cta p {
            font-size: 13px;
            color: #ccc;
        }

        /* FOOTER */
        footer {
            background: #0d0d0d;
            color: #aaa;
            padding: 25px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            font-size: 12px;
        }

        footer strong {
            color: #fff;
        }

        /* RESPONSIVE */
        @media(max-width: 768px) {
            .navbar {
                height: auto;
                min-height: 75px;
                padding: 15px 5%;
                flex-wrap: wrap;
                gap: 15px;
            }

            .nav-menu {
                gap: 15px;
                order: 3;
                width: 100%;
            }

            .nav-buttons {
                gap: 7px;
            }

            .btn {
                padding: 9px 12px;
                font-size: 11px;
            }

            .hero {
                min-height: 650px;
                padding: 180px 7% 70px;
            }

            .hero h1 {
                font-size: 39px;
            }

            .hero h2 {
                font-size: 20px;
            }

            .about h2 {
                font-size: 27px;
            }

            .cta {
                flex-direction: column;
                align-items: flex-start;
            }

            footer {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <header class="navbar">
        <div class="logo">WU<span>LING.</span></div>

        <nav class="nav-menu">
            <a href="#beranda">Beranda</a>
            <a href="#tentang">Tentang</a>
        </nav>

        <div class="nav-buttons">
            <a href="{{ route('register') }}" class="btn btn-register">Register</a>
            <a href="{{ route('login') }}" class="btn btn-login">Login</a>
        </div>
    </header>

    <!-- CONTACT SIDEBAR -->
    <div class="contact-sidebar">
        <button class="contact-toggle" onclick="toggleContact()">
            CONTACT US
        </button>

        <div class="contact-links" id="contactLinks">
            <a href="https://wa.me/" target="_blank">WhatsApp</a>
            <a href="https://www.instagram.com/" target="_blank">Instagram</a>
            <a href="https://www.tiktok.com/" target="_blank">TikTok</a>
        </div>
    </div>

    <!-- HERO -->
    <section class="hero" id="beranda">
        <div class="hero-content">
            <div class="hero-label">WAREHOUSE MANAGEMENT SYSTEM</div>

            <h1>GUDANG <span>WULING</span></h1>

            <h2>KRAMAT JATI</h2>

            <p>
                Selamat datang di sistem informasi pengelolaan gudang
                Wuling Kramat Jati. Sistem ini dirancang untuk membantu
                pengelolaan operasional gudang secara lebih terstruktur,
                efektif, dan mudah digunakan.
            </p>

            <div class="hero-buttons">
                <a href="{{ route('login') }}" class="btn-main">
                    MASUK APLIKASI &rarr;
                </a>

                <a href="#tentang" class="btn-outline">
                    PELAJARI LEBIH LANJUT
                </a>
            </div>
        </div>
    </section>

    <!-- ABOUT -->
    <section class="about" id="tentang">
        <div class="section-label">TENTANG KAMI</div>

        <h2>GUDANG <span>WULING</span></h2>

        <div class="about-line"></div>

        <p>
            Aplikasi Gudang Wuling Kramat Jati merupakan sistem
            pengelolaan gudang yang membantu administrator dalam
            mengelola informasi dan aktivitas operasional gudang.
            Melalui sistem ini, proses pengelolaan dapat dilakukan
            dengan lebih terorganisir, praktis, dan efisien.
            Silakan masuk ke aplikasi untuk mengakses fitur pengelolaan.
        </p>
    </section>

    <!-- CTA -->
    <section class="cta">
        <div>
            <h2>Mulai Kelola Gudang Anda</h2>
            <p>Masuk ke aplikasi untuk melanjutkan pengelolaan gudang Wuling.</p>
        </div>

        <a href="{{ route('login') }}" class="btn-main">
            MASUK DASHBOARD &rarr;
        </a>
    </section>

    <!-- FOOTER -->
    <footer>
        <div><strong>WULING.</strong> Gudang Kramat Jati</div>
        <div>&copy; 2026 Wuling Warehouse Management System</div>
    </footer>

    <script>
        function toggleContact() {
            document.getElementById('contactLinks').classList.toggle('show');
        }

        document.addEventListener('click', function(event) {
            const sidebar = document.querySelector('.contact-sidebar');

            if (!sidebar.contains(event.target)) {
                document.getElementById('contactLinks').classList.remove('show');
            }
        });
    </script>

</body>
</html>
