<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Masuk') · Warna Tanjung Jaya</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700;12..96,800&family=Hanken+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /*
          Tema "pigmen": warna diambil dari dunia cat & tinting.
          Hijau phthalo = identitas, oranye cadmium = peran tinter,
          biru ultramarine = peran manajer.
        */
        :root {
            --phthalo: #0b4f44;
            --phthalo-deep: #073a32;
            --kertas: #eef3ef;
            --tinta: #0f1d1a;
            --tinta-lembut: #4a5a55;
            --garis: #d3ded8;
            --cadmium: #f26a21;
            --ultramarine: #3340c9;
        }

        body {
            font-family: 'Hanken Grotesk', system-ui, sans-serif;
            background: var(--kertas);
            color: var(--tinta);
            min-height: 100vh;
        }
        h1, h2, .font-display { font-family: 'Bricolage Grotesque', 'Hanken Grotesk', sans-serif; }

        /* Panel kiri: datar, satu warna */
        .brand-pane { background: var(--phthalo); }

        /* Kipas warna: satu-satunya momen gerak di halaman,
           muncul berurutan saat halaman dibuka. */
        .kipas { display: flex; gap: 6px; align-items: flex-end; height: 88px; }
        .kipas span {
            flex: 1;
            border-radius: 10px 10px 4px 4px;
            transform-origin: bottom;
            animation: naik .7s cubic-bezier(.22, 1, .36, 1) both;
        }
        .kipas span:nth-child(1) { height: 52%;  background: #f26a21; animation-delay: .05s; }
        .kipas span:nth-child(2) { height: 78%;  background: #f5b82e; animation-delay: .10s; }
        .kipas span:nth-child(3) { height: 100%; background: #e9e4d2; animation-delay: .15s; }
        .kipas span:nth-child(4) { height: 66%;  background: #bcd9cd; animation-delay: .20s; }
        .kipas span:nth-child(5) { height: 90%;  background: #4fa08b; animation-delay: .25s; }
        .kipas span:nth-child(6) { height: 58%;  background: #3340c9; animation-delay: .30s; }
        .kipas span:nth-child(7) { height: 82%;  background: #b3361f; animation-delay: .35s; }
        @keyframes naik { from { transform: scaleY(0); opacity: 0 } to { transform: scaleY(1); opacity: 1 } }

        /* Kartu login: datar dengan garis tipis */
        .auth-card {
            background: #fff;
            border: 1px solid var(--garis);
            border-radius: 18px;
        }

        /* Tombol peran */
        .role-btn {
            position: relative;
            text-align: left;
            padding: 14px;
            background: #fff;
            border: 2px solid var(--garis);
            border-radius: 14px;
            transition: border-color .2s, background-color .2s;
        }
        .role-btn[data-role="tinter"]  { --acc: var(--cadmium); --acc-bg: #fff3ec; }
        .role-btn[data-role="manajer"] { --acc: var(--ultramarine); --acc-bg: #eef0ff; }
        .role-btn:hover { border-color: var(--acc); }
        .role-btn:focus-visible { outline: 3px solid var(--acc); outline-offset: 2px; }
        .role-btn.is-active { border-color: var(--acc); background: var(--acc-bg); }
        .role-ico {
            width: 40px; height: 40px; border-radius: 10px;
            background: var(--acc); color: #fff;
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 12px;
        }
        .role-check {
            position: absolute; top: 12px; right: 12px;
            width: 20px; height: 20px; border-radius: 999px;
            background: var(--acc); color: #fff;
            display: flex; align-items: center; justify-content: center;
            opacity: 0; transform: scale(.7);
            transition: opacity .2s, transform .2s;
        }
        .role-btn.is-active .role-check { opacity: 1; transform: none; }

        /* Info mode: titik mengikuti peran terpilih */
        #roleInfo { background: #f1f5f3; border: 1px solid var(--garis); }
        #roleInfo[data-role="tinter"]  #roleDot { background: var(--cadmium); }
        #roleInfo[data-role="manajer"] #roleDot { background: var(--ultramarine); }

        /* Kolom isian */
        .field {
            width: 100%;
            background: #fff;
            border: 1px solid #bccbc4;
            border-radius: 10px;
            padding: .75rem 1rem;
            font-size: .875rem;
            color: var(--tinta);
            outline: none;
            transition: border-color .15s, box-shadow .15s;
        }
        /* Ruang untuk ikon di dalam kolom isian. Sengaja bukan utility pl-*/pr-*:
           aturan .field di atas tidak berlapis, jadi akan mengalahkan utility. */
        .field.field-ikon { padding-left: 2.75rem; }
        .field.field-ikon-akhir { padding-right: 2.75rem; }
        .field::placeholder { color: #8a9a94; }
        .field:focus { border-color: var(--phthalo); box-shadow: 0 0 0 3px rgba(11, 79, 68, .18); }

        /* Tombol utama */
        .btn-masuk {
            background: var(--phthalo);
            color: #fff;
            border-radius: 10px;
            transition: background-color .2s;
        }
        .btn-masuk:hover { background: var(--phthalo-deep); }
        .btn-masuk:focus-visible { outline: 3px solid var(--cadmium); outline-offset: 2px; }

        @media (prefers-reduced-motion: reduce) {
            .kipas span { animation: none; }
            * { transition: none !important; }
        }
    </style>
</head>
<body>
    <div class="min-h-screen flex">
        @yield('content')
    </div>

    @stack('scripts')
</body>
</html>
