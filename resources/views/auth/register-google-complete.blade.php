<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lengkapi Data Akun - Sistem Antrian RS</title>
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
        input[readonly] {
            color: #666;
            background: #efefef!important;
            font-weight: 600;
        }
        .role-toggle-group {
            gap: 0;
            margin-bottom: 11px;
            width: 100%;
            max-width: 370px;
            margin-left: auto;
            margin-right: auto;
            display: flex;
            justify-content: center;
        }
        .role-toggle-btn {
            flex: 1;
            background: #f3f4f6;
            color: #0891b2;
            border: 2px solid #0891b2;
            border-right: none;
            padding: 13px 0;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            outline: none;
            box-shadow: none;
            border-radius: 13px 0 0 13px;
            transition: background 0.22s, color 0.18s, box-shadow .18s, border-color 0.22s;
        }
        .role-toggle-btn:last-child {
            border-radius: 0 13px 13px 0;
            border-right: 2px solid #0891b2;
        }
        .role-toggle-btn.active {
            color: #fff;
            box-shadow: 0 4px 18px 0 rgba(8, 145, 178, 0.10);
            border-width: 2px;
            z-index: 2;
        }
        .role-toggle-btn.active#btnPasien {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            border-color: #10b981;
            color: #fff;
        }
        .role-toggle-btn.active#btnPetugas {
            background: linear-gradient(135deg, #f2994a 0%, #8e44ad 100%);
            border-color: #8e44ad;
            color: #fff;
        }
        .role-toggle-btn:not(.active):hover {
            background: #e0f2fe;
        }
        .role-toggle-btn:first-child:not(.active) {
            border-radius: 13px 0 0 13px;
        }
        .role-toggle-btn:last-child:not(.active) {
            border-radius: 0 13px 13px 0;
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
            .features {display:none}
        }
        @media (max-width: 480px) {
            .role-toggle-group {flex-direction: column;max-width:none;}
            .role-toggle-btn, .role-toggle-btn:last-child {
                border-radius: 13px !important;
                margin-bottom: 9px;}
            .role-toggle-btn:last-child {margin-bottom:0;}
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
            margin-top: 8px;
            box-shadow: 0 4px 15px rgba(8, 145, 178, 0.2);
        }
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(8, 145, 178, 0.25);
        }
        .btn-register:active {
            transform: translateY(0);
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
        <p>Lengkapi data tambahan agar bisa menggunakan sistem antrian rumah sakit yang modern dan efisien</p>
        <ul class="features">
            <li>Registrasi mudah dan cepat</li>
            <li>Kelola antrian secara digital</li>
            <li>Notifikasi real-time</li>
            <li>Hemat waktu tunggu</li>
        </ul>
    </div>
    <div class="right-panel">
        <div class="form-header">
            <h2>Lengkapi Data Akun</h2>
            <p>Email dari Google bersifat tetap dan tidak bisa diubah.</p>
        </div>
        <form action="{{ route('register.google.complete.submit') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ $email }}" readonly>
            </div>
            <div class="role-toggle-group">
                <input type="hidden" name="role" id="roleInput" value="pasien">
                <button type="button" id="btnPasien" class="role-toggle-btn active">Pasien</button>
                <button type="button" id="btnPetugas" class="role-toggle-btn">Petugas</button>
            </div>
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" name="username" id="username" placeholder="Pilih username unik" required>
            </div>
            <div class="form-group">
                <label for="fullname">Nama Lengkap</label>
                <input type="text" name="fullname" id="fullname" placeholder="Nama Lengkap" value="{{ $fullname }}" required>
            </div>
            <div class="form-group">
                <label for="nomor_hp">Nomor HP</label>
                <input type="text" name="nomor_hp" id="nomor_hp" placeholder="Nomor HP aktif" required>
            </div>
            <button type="submit" class="btn-register">Simpan &amp; Lanjutkan</button>
        </form>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const btnPasien = document.getElementById('btnPasien');
        const btnPetugas = document.getElementById('btnPetugas');
        const roleInput = document.getElementById('roleInput');
        const leftPanel = document.querySelector('.left-panel');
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
