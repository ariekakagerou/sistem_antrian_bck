<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Sistem Antrian RS</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #0891b2 0%, #059669 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            max-width: 1000px;
            width: 100%;
            display: grid;
            grid-template-columns: 1fr 1fr;
            animation: slideUp 0.6s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .left-panel {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            padding: 60px 40px;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        .left-panel::before {
            content: '';
            position: absolute;
            width: 320px;
            height: 320px;
            background: rgba(255,255,255,0.09);
            border-radius: 50%;
            top: -100px;
            right: -100px;
        }
        .left-panel::after {
            content: '';
            position: absolute;
            width: 180px;
            height: 180px;
            background: rgba(255,255,255,0.13);
            border-radius: 50%;
            bottom: -60px;
            left: -60px;
        }
        .logo {
            z-index: 1;
        }
        .left-panel > * {
            position: relative;
            z-index: 1;
        }

        .logo {
            width: 80px;
            height: 80px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .logo svg {
            width: 50px;
            height: 50px;
            fill: #2e7d32;
        }

        .left-panel h1 {
            font-size: 32px;
            margin-bottom: 15px;
            font-weight: 700;
        }

        .left-panel p {
            font-size: 16px;
            line-height: 1.6;
            opacity: 0.95;
            margin-bottom: 30px;
        }

        .features {
            list-style: none;
        }

        .features li {
            padding: 12px 0;
            display: flex;
            align-items: center;
            font-size: 15px;
        }

        .features li::before {
            content: "✓";
            background: rgba(255, 255, 255, 0.3);
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
            font-weight: bold;
        }

        .right-panel {
            padding: 60px 40px;
        }

        .form-header {
            margin-bottom: 35px;
        }

        .form-header h2 {
            color: #2e7d32;
            font-size: 28px;
            margin-bottom: 8px;
        }

        .form-header p {
            color: #666;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        label {
            display: block;
            color: #333;
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 14px;
        }

        input, select {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 15px;
            transition: all 0.3s ease;
            background: #fafafa;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #1976d2;
            background: white;
            box-shadow: 0 0 0 4px rgba(25, 118, 210, 0.1);
        }

        select {
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23333' d='M6 9L1 4h10z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 18px center;
            padding-right: 45px;
        }

        .btn-register {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #0891b2 0%, #06b6d4 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
            box-shadow: 0 4px 15px rgba(8, 145, 178, 0.2);
        }
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(8, 145, 178, 0.25);
        }
        .btn-register:active {
            transform: translateY(0);
        }

        .login-link {
            text-align: center;
            margin-top: 25px;
            font-size: 14px;
            color: #666;
        }

        .login-link a {
            color: #1976d2;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .login-link a:hover {
            color: #2e7d32;
        }

        .input-icon {
            position: relative;
        }

        .input-icon input {
            padding-left: 45px;
        }

        .input-icon::before {
            content: "";
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            width: 20px;
            height: 20px;
            background-size: contain;
            opacity: 0.5;
        }

        .role-toggle-group {
            gap: 0;    /* no space between for seamless look */
        }
        .role-toggle-btn {
            flex: 1;
            background: #f3f4f6;
            color: #0891b2;
            border: 2px solid #0891b2;
            padding: 13px 0;
            font-size: 16px;
            font-weight: 600;
            transition: background 0.2s, color 0.2s, box-shadow 0.2s;
            cursor: pointer;
            outline: none;
            box-shadow: none;
        }
        .role-toggle-btn.active {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: #fff;
            box-shadow: 0 4px 18px 0 rgba(8, 145, 178, 0.09);
            border: 2px solid #059669;
            z-index: 1;
        }
        .role-toggle-btn:not(.active) {
            opacity: 0.92;
        }
        .role-toggle-btn:last-child.active {
            /* warna khusus petugas jika dipilih */
            background: linear-gradient(135deg, #f2994a 0%, #8e44ad 100%);
            border-color: #8e44ad;
            color: #fff;
        }
        @media (max-width: 480px) {
            .role-toggle-group {
                flex-direction: column;
            }
            .role-toggle-btn {
                border-radius: 8px !important;
                margin-bottom: 9px;
            }
            .role-toggle-btn:last-child {
                margin-bottom: 0;
            }
        }
        @media (max-width: 768px) {
            .container {
                grid-template-columns: 1fr;
            }

            .left-panel {
                padding: 40px 30px;
            }

            .right-panel {
                padding: 40px 30px;
            }

            .left-panel h1 {
                font-size: 26px;
            }

            .features {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="left-panel">
            <div class="logo">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <path d="M19 3H5c-1.1 0-1.99.9-1.99 2L3 19c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-1 11h-4v4h-4v-4H6v-4h4V6h4v4h4v4z"/>
                </svg>
            </div>
            <h1>Selamat Datang</h1>
            <p>Daftar untuk menggunakan sistem antrian rumah sakit yang modern dan efisien</p>
            <ul class="features">
                <li>Registrasi mudah dan cepat</li>
                <li>Kelola antrian secara digital</li>
                <li>Notifikasi real-time</li>
                <li>Hemat waktu tunggu</li>
            </ul>
        </div>

        <div class="right-panel">
            <div class="form-header">
                <h2>Buat Akun</h2>
                <p>Isi formulir di bawah untuk mendaftar</p>
            </div>

            <form action="{{ route('register') }}" method="POST">
                @csrf
                <!-- Toggle Role di atas Username -->
                <div class="role-toggle-group" style="margin-bottom:18px; display:flex; justify-content:center;">
                    <input type="hidden" name="role" id="roleInput" value="pasien">
                    <button type="button" id="btnPasien" class="role-toggle-btn active">Pasien</button>
                    <button type="button" id="btnPetugas" class="role-toggle-btn">Petugas</button>
                </div>
                <div class="form-group">
                    <label>Username</label>
                    <input name="username" type="text" placeholder="Username" required>
                </div>
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input name="fullname" type="text" placeholder="Nama Lengkap" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input name="email" type="email" placeholder="Email aktif" required>
                </div>
                <div class="form-group">
                    <label>Nomor HP</label>
                    <input name="nomor_hp" type="text" placeholder="Nomor HP aktif" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input name="password" type="password" placeholder="Password minimal 8 karakter" required>
                </div>
                <div class="form-group">
                    <label>Konfirmasi Password</label>
                    <input name="password_confirmation" type="password" placeholder="Ulangi Password" required>
                </div>
                <button type="submit" class="btn-register">Daftar Sekarang</button>
            </form>

            <div style="text-align:center;margin:24px 0 10px 0;position:relative;">
                <span style="background:#fff;padding:0 15px;position:relative;z-index:1;color:#a1a1aa;">atau</span>
                <hr style="border:none;border-top:1px solid #e5e7eb;position:absolute;top:50%;left:0;right:0;z-index:0;margin:0;">
            </div>

            <a href="{{ route('auth.google') }}" style="text-decoration:none;width:100%;display:block;margin-bottom:12px;">
                <button type="button" style="width:100%;display:flex;align-items:center;justify-content:center;padding:12px;border:2px solid #e5e7eb;border-radius:10px;background:#fff;font-weight:600;font-size:15px;box-shadow:0 2px 8px 0 rgba(60,60,60,0.04);cursor:pointer;transition:box-shadow 0.2s;">
                    <svg style="width:21px;height:21px;vertical-align:middle;margin-right:13px;" viewBox="0 0 256 262"><g><path fill="#4285F4" d="M255.67 133.41c0-11.22-.91-19.52-2.89-28.09H130v39.99h70.29c-1.43 12.08-9.23 30.23-26.51 40.33l-.24 1.57 38.5 29.95 2.66.27c24.46-22.56 38.97-55.78 38.97-84.01"></path><path fill="#34A853" d="M130 261c35.42 0 65.15-11.4 86.86-31.07l-41.38-32.18c-11.13 7.78-26.02 13.24-45.48 13.24-34.82 0-64.32-22.94-74.97-54.23l-1.54.13-40.5 31.56-.53 1.5C32.83 230.49 77.37 261 130 261"></path><path fill="#FBBC05" d="M55.03 156.76A77.72 77.72 0 0 1 50.26 130c0-9.34 1.64-18.43 4.29-26.75l-.08-1.78-41.13-32.09-1.34.6A129.892 129.892 0 0 0 0 130c0 20.43 4.95 39.8 13.8 56.49l42.67-32.44"></path><path fill="#EB4335" d="M130 51c24.87 0 41.64 10.74 51.23 19.77l37.33-36.55C203.04 14.36 165.42 0 130 0 77.37 0 32.83 30.51 13.8 73.51l42.67 32.44c10.65-31.29 40.15-54.23 74.97-54.23"></path></g></svg>
                    Daftar / Masuk dengan Google
                </button>
            </a>

            <div class="login-link">
                Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const btnPasien = document.getElementById('btnPasien');
            const btnPetugas = document.getElementById('btnPetugas');
            const roleInput = document.getElementById('roleInput');
            const leftPanel = document.querySelector('.left-panel');
            const toggleBtns = [btnPasien, btnPetugas];

            btnPasien.addEventListener('click', function() {
                roleInput.value = 'pasien';
                btnPasien.classList.add('active');
                btnPetugas.classList.remove('active');
                leftPanel.style.background = 'linear-gradient(135deg, #10b981 0%, #059669 100%)';
            });
            btnPetugas.addEventListener('click', function() {
                roleInput.value = 'petugas';
                btnPetugas.classList.add('active');
                btnPasien.classList.remove('active');
                leftPanel.style.background = 'linear-gradient(135deg, #f2994a 0%, #8e44ad 100%)';
            });
            // Set initial, if reload
            if(roleInput.value === 'petugas') {
                btnPetugas.classList.add('active');
                btnPasien.classList.remove('active');
                leftPanel.style.background = 'linear-gradient(135deg, #f2994a 0%, #8e44ad 100%)';
            } else {
                btnPasien.classList.add('active');
                btnPetugas.classList.remove('active');
                leftPanel.style.background = 'linear-gradient(135deg, #10b981 0%, #059669 100%)';
            }
        });
    </script>
</body>
</html>