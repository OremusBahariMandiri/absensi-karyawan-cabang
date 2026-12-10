<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - NOVA | Network of Oremus Verified Attendance</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root{
            --nova-ink:#1F1033;
            --nova-violet:#49225B;
            --nova-violet-light:#6E3482;
            --nova-lilac:#A56ABD;
            --nova-mist:#F5EBFA;
            --nova-glow:#D9B8F0;
        }

        html, body { height: 100%; }

        body.nova-auth-body{
            margin:0;
            font-family: 'Figtree', 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: var(--nova-ink);
        }

        .nova-shell{
            min-height:100vh;
            display:grid;
            grid-template-columns: 1.05fr 1fr;
        }

        /* ===== Left: brand / visual panel ===== */
        .nova-visual{
            position:relative;
            overflow:hidden;
            display:flex;
            flex-direction:column;
            justify-content:space-between;
            padding: 3.2rem 3.4rem;
            background:
                radial-gradient(1100px 650px at -10% -10%, rgba(165,106,189,.55), transparent 60%),
                radial-gradient(900px 700px at 110% 120%, rgba(110,52,130,.65), transparent 55%),
                linear-gradient(155deg, #2C1340 0%, #49225B 48%, #6E3482 100%);
            color:#fff;
            isolation:isolate;
        }

        .nova-visual::before,
        .nova-visual::after{
            content:"";
            position:absolute;
            border-radius:50%;
            filter: blur(2px);
            z-index:-1;
        }
        .nova-visual::before{
            width:420px; height:420px;
            right:-140px; top:-120px;
            background: radial-gradient(circle at 30% 30%, rgba(217,184,240,.35), transparent 70%);
        }
        .nova-visual::after{
            width:360px; height:360px;
            left:-120px; bottom:-140px;
            background: radial-gradient(circle at 60% 60%, rgba(255,255,255,.12), transparent 70%);
        }

        .nova-grid-pattern{
            position:absolute; inset:0;
            background-image: radial-gradient(rgba(255,255,255,.14) 1px, transparent 1px);
            background-size: 26px 26px;
            mask-image: radial-gradient(circle at 30% 20%, black, transparent 70%);
            z-index:-1;
        }

        .nova-brandmark{
            display:flex;
            align-items:center;
            gap:.85rem;
        }

        .nova-brandmark .mark{
            width:50px; height:50px;
            border-radius:14px;
            display:flex; align-items:center; justify-content:center;
            background: rgba(255,255,255,.14);
            border: 1px solid rgba(255,255,255,.28);
            backdrop-filter: blur(6px);
            font-weight:800;
            font-size:1.15rem;
            letter-spacing:.5px;
            overflow:hidden;
        }
        .nova-brandmark .mark img{
            width:100%; height:100%;
            object-fit: contain;
            padding:6px;
        }

        .nova-brandmark .word{
            font-weight:800;
            font-size:1.4rem;
            letter-spacing:2px;
            line-height:1;
        }
        .nova-brandmark .tagline{
            font-size:.72rem;
            letter-spacing:.6px;
            color: rgba(255,255,255,.65);
            margin-top:2px;
        }

        .nova-visual-copy{ max-width: 440px; }

        .nova-visual-copy h1{
            font-size: 2.3rem;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 1rem;
        }
        .nova-visual-copy p{
            color: rgba(255,255,255,.78);
            font-size: 1rem;
            line-height: 1.65;
            margin-bottom: 0;
        }

        .nova-feature-list{
            list-style:none;
            padding:0; margin: 1.75rem 0 0;
            display:flex;
            flex-direction:column;
            gap: .9rem;
        }
        .nova-feature-list li{
            display:flex;
            align-items:center;
            gap:.75rem;
            font-size:.92rem;
            color: rgba(255,255,255,.88);
        }
        .nova-feature-list .ico{
            width:30px; height:30px;
            border-radius:9px;
            display:flex; align-items:center; justify-content:center;
            background: rgba(255,255,255,.14);
            border: 1px solid rgba(255,255,255,.22);
            flex-shrink:0;
            font-size:.85rem;
        }

        .nova-visual-foot{
            font-size:.78rem;
            color: rgba(255,255,255,.55);
        }

        /* ===== Right: form panel ===== */
        .nova-form-panel{
            background:#fff;
            display:flex;
            align-items:center;
            justify-content:center;
            padding: 2.5rem 2rem;
        }

        .nova-form-wrap{
            width:100%;
            max-width: 400px;
        }

        .nova-form-wrap .mobile-brand{
            display:none;
            align-items:center;
            gap:.6rem;
            margin-bottom: 2rem;
        }
        .nova-form-wrap .mobile-brand .mark{
            width:42px; height:42px;
            border-radius:12px;
            background: linear-gradient(145deg, var(--nova-violet-light), var(--nova-violet));
            color:#fff;
            display:flex; align-items:center; justify-content:center;
            font-weight:800;
            overflow:hidden;
        }
        .nova-form-wrap .mobile-brand .mark img{
            width:100%; height:100%;
            object-fit: contain;
            padding:5px;
        }
        .nova-form-wrap .mobile-brand .word{
            font-weight:800;
            color: var(--nova-violet);
            letter-spacing:1.5px;
        }

        .nova-heading h2{
            font-size:1.65rem;
            font-weight:800;
            color: var(--nova-ink);
            margin-bottom:.35rem;
        }
        .nova-heading p{
            color:#8a7f96;
            font-size:.92rem;
            margin-bottom: 2rem;
        }

        .nova-alert{
            border:none;
            border-radius: 12px;
            background: #FDECEC;
            color:#9B2C2C;
            padding: .85rem 1rem;
            font-size:.86rem;
            margin-bottom: 1.3rem;
        }
        .nova-alert ul{ margin:0; padding-left: 1.1rem; }

        .nova-field{ margin-bottom: 1.15rem; }

        .nova-field label{
            display:block;
            font-size:.8rem;
            font-weight:700;
            color: var(--nova-ink);
            margin-bottom:.4rem;
            letter-spacing:.2px;
        }

        .nova-input-group{
            position:relative;
            display:flex;
            align-items:center;
            border: 1.5px solid #E7DBEF;
            border-radius: 13px;
            background:#FBF8FD;
            transition: border-color .18s ease, box-shadow .18s ease, background .18s ease;
        }

        .nova-input-group:focus-within{
            border-color: var(--nova-violet-light);
            background:#fff;
            box-shadow: 0 0 0 4px rgba(110,52,130,.1);
        }

        .nova-input-group .pre-ico{
            width: 44px;
            display:flex;
            align-items:center;
            justify-content:center;
            color: var(--nova-lilac);
            font-size:1rem;
            flex-shrink:0;
        }

        .nova-input-group input{
            border:none;
            background:transparent;
            outline:none;
            box-shadow:none;
            flex:1;
            padding: .8rem .6rem .8rem 0;
            font-size:.95rem;
            color: var(--nova-ink);
        }
        .nova-input-group input::placeholder{ color:#b7aec1; }

        .nova-toggle-pass{
            border:none;
            background:transparent;
            color:#b7aec1;
            width:44px;
            height:100%;
            display:flex;
            align-items:center;
            justify-content:center;
            cursor:pointer;
            flex-shrink:0;
        }
        .nova-toggle-pass:hover{ color: var(--nova-violet-light); }

        .nova-row-between{
            display:flex;
            align-items:center;
            justify-content:space-between;
            margin-bottom: 1.6rem;
        }

        .nova-check{
            display:flex;
            align-items:center;
            gap:.5rem;
            font-size:.85rem;
            color:#6b6274;
        }
        .nova-check input{
            width:16px; height:16px;
            accent-color: var(--nova-violet-light);
            cursor:pointer;
        }

        .nova-btn{
            width:100%;
            border:none;
            border-radius: 13px;
            padding: .85rem 1rem;
            font-weight:700;
            font-size:.98rem;
            color:#fff;
            background: linear-gradient(135deg, var(--nova-violet-light), var(--nova-violet));
            display:flex;
            align-items:center;
            justify-content:center;
            gap:.5rem;
            transition: transform .15s ease, box-shadow .15s ease, filter .15s ease;
            box-shadow: 0 10px 22px -10px rgba(73,34,91,.55);
        }
        .nova-btn:hover{
            filter: brightness(1.06);
            transform: translateY(-1px);
            box-shadow: 0 14px 26px -10px rgba(73,34,91,.65);
        }
        .nova-btn:active{ transform: translateY(0); }

        .nova-footnote{
            text-align:center;
            font-size:.8rem;
            color:#a69aad;
            margin-top: 1.8rem;
        }

        @media (max-width: 991.98px){
            .nova-shell{ grid-template-columns: 1fr; }
            .nova-visual{ display:none; }
            .nova-form-panel{ background: var(--nova-mist); min-height:100vh; }
            .nova-form-wrap{
                background:#fff;
                padding: 2rem 1.6rem;
                border-radius: 20px;
                box-shadow: 0 20px 45px -20px rgba(73,34,91,.25);
            }
            .nova-form-wrap .mobile-brand{ display:flex; }
        }
    </style>
</head>
<body class="nova-auth-body">
    <div class="nova-shell">
        {{-- Left visual / brand panel --}}
        <div class="nova-visual">
            <div class="nova-grid-pattern"></div>

            <div class="nova-brandmark">
                <div class="mark"><img src="{{ asset('images/logo-nova.png') }}" alt="NOVA"></div>
                <div>
                    <div class="word">NOVA</div>
                    <div class="tagline">NETWORK OF OREMUS VERIFIED ATTENDANCE</div>
                </div>
            </div>

            <div class="nova-visual-copy">
                <h1>Portal Absensi<br>PT. Oremus Group</h1>
                <p>Nova merupakan aplikasi yang dirancang untuk melakukan pencatatan kehadiran atau abseni karyawan PT. Oremus Group di seluruh cabang.</p>

                <ul class="nova-feature-list">
                    <li><span class="ico"><i class="bi bi-shield-check"></i></span> Verifikasi Absensi Karyawan</li>
                    <li><span class="ico"><i class="bi bi-diagram-3"></i></span> Terhubung untuk seluruh jaringan cabang</li>
                    <li><span class="ico"><i class="bi bi-graph-up-arrow"></i></span> Laporan &amp; Perekapan Data Absensi</li>
                </ul>
            </div>

            <div class="nova-visual-foot">&copy; 2026 PT.Oremus Group. All rights reserved. Support By HRD Departemen</div>
        </div>

        {{-- Right form panel --}}
        <div class="nova-form-panel">
            <div class="nova-form-wrap">
                <div class="mobile-brand">
                    <div class="mark"><img src="{{ asset('images/logo-nova.png') }}" alt="NOVA"></div>
                    <div class="word">NOVA</div>
                </div>

                <div class="nova-heading">
                    <h2>Selamat datang kembali</h2>
                    <p>Masuk ke NOVA menggunakan NRK dan password Anda.</p>
                </div>

                @if ($errors->any())
                    <div class="nova-alert">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="nova-field">
                        <label for="nrk">NRK</label>
                        <div class="nova-input-group">
                            <span class="pre-ico"><i class="bi bi-person-badge"></i></span>
                            <input type="text" id="nrk" name="nrk" value="{{ old('nrk') }}" autofocus required placeholder="Masukkan NRK Anda">
                        </div>
                    </div>

                    <div class="nova-field">
                        <label for="password">Password</label>
                        <div class="nova-input-group">
                            <span class="pre-ico"><i class="bi bi-lock"></i></span>
                            <input type="password" id="password" name="password" required placeholder="Masukkan password">
                            <button type="button" class="nova-toggle-pass" id="novaTogglePass" aria-label="Tampilkan password">
                                <i class="bi bi-eye" id="novaToggleIcon"></i>
                            </button>
                        </div>
                    </div>

                    <div class="nova-row-between">
                        <label class="nova-check">
                            <input type="checkbox" name="remember" id="remember">
                            Ingat saya
                        </label>
                    </div>

                    <button type="submit" class="nova-btn">
                        Masuk <i class="bi bi-arrow-right"></i>
                    </button>
                </form>

                <p class="nova-footnote">NOVA &mdash; Network of Oremus Verified Attendance</p>
            </div>
        </div>
    </div>

    <script>
        (function () {
            var toggle = document.getElementById('novaTogglePass');
            var icon = document.getElementById('novaToggleIcon');
            var input = document.getElementById('password');
            if (!toggle || !input) return;
            toggle.addEventListener('click', function () {
                var isPassword = input.getAttribute('type') === 'password';
                input.setAttribute('type', isPassword ? 'text' : 'password');
                icon.classList.toggle('bi-eye');
                icon.classList.toggle('bi-eye-slash');
            });
        })();
    </script>
</body>
</html>
