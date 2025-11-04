<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lengkapi Pendaftaran - Sistem Antrian RS</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="{{ asset('css/auth-clean.css') }}" rel="stylesheet">
    <style>
        .google-account-info {
            text-align: center;
            margin-bottom: 30px;
            padding: 20px;
            background: #f8fafc;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
        }
        .user-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            margin: 0 auto 15px;
            display: block;
            object-fit: cover;
            border: 3px solid #fff;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .google-account-info h3 {
            margin: 10px 0 5px;
            color: #1e293b;
            font-size: 18px;
        }
        .google-account-info p {
            color: #64748b;
            font-size: 14px;
            background: #e2e8f0;
            padding: 5px 15px;
            border-radius: 20px;
            display: inline-block;
            margin-top: 5px;
        }
        .form-note {
            font-size: 13px;
            color: #64748b;
            margin-top: 5px;
            display: block;
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-left-panel">
            <div class="auth-logo">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <path d="M19 3H5c-1.1 0-1.99.9-1.99 2L3 19c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-1 11h-4v4h-4v-4H6v-4h4V6h4v4h4v4z" fill="currentColor"/>
                </svg>
            </div>
            <h1>Lengkapi Pendaftaran</h1>
            <p>Lengkapi data diri Anda untuk menyelesaikan pendaftaran dengan akun Google.</p>
            
            <ul class="auth-features">
                <li>Daftar lebih cepat tanpa mengingat password</li>
                <li>Akses penuh ke semua fitur</li>
                <li>Keamanan terjamin dengan verifikasi Google</li>
            </ul>
        </div>

        <div class="auth-right-panel">
            <div class="auth-form-header">
                <h2>Lengkapi Data Diri</h2>
                <p>Lengkapi informasi berikut untuk menyelesaikan pendaftaran</p>
            </div>

            @if(session('google_register'))
                <div class="google-account-info">
                    <img src="{{ session('google_register.avatar') ?? 'https://ui-avatars.com/api/?name=' . urlencode(session('google_register.name')) . '&background=0891b2&color=fff' }}" 
                         alt="Profile" 
                         class="user-avatar">
                    <h3>{{ session('google_register.name') }}</h3>
                    <p>{{ session('google_register.email') }}</p>
                </div>

                <form method="POST" action="{{ route('register.google.complete') }}" class="auth-form">
                    @csrf
                    <input type="hidden" name="email" value="{{ session('google_register.email') }}">
                    <input type="hidden" name="google_id" value="{{ session('google_register.google_id') }}">
                    <input type="hidden" name="name" value="{{ session('google_register.name') }}">

                    <div class="auth-form-group">
                        <label for="fullname">Nama Lengkap <span class="text-red-500">*</span></label>
                        <div class="input-group">
                            <span class="input-icon"><i class="fas fa-user"></i></span>
                            <input id="fullname" 
                                   type="text" 
                                   class="auth-form-control @error('fullname') is-invalid @enderror" 
                                   name="fullname" 
                                   value="{{ old('fullname', session('google_register.name') ?? '') }}" 
                                   required 
                                   autocomplete="name" 
                                   autofocus
                                   placeholder="Masukkan nama lengkap">
                        </div>
                        <span class="form-note">Gunakan nama asli sesuai KTP</span>
                        @error('fullname')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="auth-form-group">
                        <label for="nomor_hp">Nomor WhatsApp <span class="text-red-500">*</span></label>
                        <div class="input-group">
                            <span class="input-icon"><i class="fab fa-whatsapp"></i></span>
                            <input id="nomor_hp" 
                                   type="tel" 
                                   class="auth-form-control @error('nomor_hp') is-invalid @enderror" 
                                   name="nomor_hp" 
                                   value="{{ old('nomor_hp') }}" 
                                   required
                                   pattern="[0-9]{10,15}"
                                   title="Masukkan 10-15 digit nomor HP"
                                   placeholder="Contoh: 6281234567890">
                        </div>
                        <span class="form-note">Gunakan format 62 (contoh: 6281234567890), 10-15 digit angka</span>
                        @error('nomor_hp')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="auth-form-group">
                        <label>Pilih Peran <span class="text-red-500">*</span></label>
                        <div class="role-selection">
                            <label class="role-btn {{ old('role') == 'pasien' ? 'active' : '' }}">
                                <input type="radio" name="role" value="pasien" {{ old('role') == 'pasien' ? 'checked' : 'checked' }} required>
                                <i class="fas fa-user-injured"></i>
                                <span>Pasien</span>
                            </label>
                            <label class="role-btn {{ old('role') == 'petugas' ? 'active' : '' }}">
                                <input type="radio" name="role" value="petugas" {{ old('role') == 'petugas' ? 'checked' : '' }}>
                                <i class="fas fa-user-tie"></i>
                                <span>Petugas</span>
                            </label>
                        </div>
                        @error('role')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="auth-form-group">
                        <button type="submit" class="btn-submit">
                            <span>Selesai</span>
                            <i class="fas fa-check"></i>
                        </button>
                    </div>
                </form>
            @else
                <div class="auth-message">
                    <p>Data registrasi tidak ditemukan. Silakan daftar ulang.</p>
                    <div class="mt-4">
                        <a href="{{ route('register') }}" class="btn-submit">Kembali ke Halaman Daftar</a>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <script>
        // Script untuk toggle role button
        document.addEventListener('DOMContentLoaded', function() {
            const roleButtons = document.querySelectorAll('.role-btn');
            roleButtons.forEach(button => {
                button.addEventListener('click', function() {
                    roleButtons.forEach(btn => btn.classList.remove('active'));
                    this.classList.add('active');
                    const radio = this.querySelector('input[type="radio"]');
                    if (radio) radio.checked = true;
                });
            });
        });
    </script>
</body>
</html>
