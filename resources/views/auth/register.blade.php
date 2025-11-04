<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Sistem Antrian RS</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('css/auth.css') }}" rel="stylesheet">
</head>
<body>
    <div class="auth-container">
        <div class="auth-left-panel">
            <div class="auth-logo">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <path d="M19 3H5c-1.1 0-1.99.9-1.99 2L3 19c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-1 11h-4v4h-4v-4H6v-4h4V6h4v4h4v4z"/>
                </svg>
            </div>
            <h1>Selamat Datang</h1>
            <p>Daftar untuk mengakses layanan antrian rumah sakit kami dengan mudah dan cepat.</p>
            <ul class="auth-features">
                <li><i class="fas fa-check-circle"></i> Proses pendaftaran mudah</li>
                <li><i class="fas fa-check-circle"></i> Pantau antrian secara real-time</li>
                <li><i class="fas fa-check-circle"></i> Notifikasi langsung ke perangkat Anda</li>
                <li><i class="fas fa-check-circle"></i> Layanan 24/7</li>
            </ul>
        </div>

        <div class="auth-right-panel">
            <div class="auth-form-header">
                <h2>Daftar Akun</h2>
                <p>Pilih peran Anda dan isi data diri untuk membuat akun baru</p>
            </div>
            
            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            <form class="register-form" method="POST" action="{{ route('register') }}">
                @csrf
                <div class="auth-form-group">
                    <label for="name">Nama Lengkap</label>
                    <div class="input-group">
                        <span class="input-icon"><i class="fas fa-user"></i></span>
                        <input type="text" id="name" name="name" class="auth-form-control" value="{{ old('name') }}" placeholder="Masukkan nama lengkap" required>
                    </div>
                    @error('name')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="auth-form-group">
                    <label for="email">Email</label>
                    <div class="input-group">
                        <span class="input-icon"><i class="fas fa-envelope"></i></span>
                        <input type="email" id="email" name="email" class="auth-form-control" value="{{ old('email') }}" placeholder="contoh@email.com" required>
                    </div>
                    @error('email')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="auth-form-group">
                    <label for="password">Password</label>
                    <div class="input-group">
                        <span class="input-icon"><i class="fas fa-lock"></i></span>
                        <input type="password" id="password" name="password" class="auth-form-control" placeholder="Minimal 8 karakter" required>
                        <button type="button" class="toggle-password" aria-label="Tampilkan password">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    @error('password')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="auth-form-group">
                    <label for="password_confirmation">Konfirmasi Password</label>
                    <div class="input-group">
                        <span class="input-icon"><i class="fas fa-lock"></i></span>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="auth-form-control" placeholder="Ulangi password" required>
                        <button type="button" class="toggle-password" aria-label="Tampilkan password">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>
                
                <div class="role-selection">
                    <div class="role-option">
                        <input type="radio" id="role_pasien" name="role" value="pasien" class="role-radio" checked>
                        <label for="role_pasien" class="role-label">
                            <i class="fas fa-user-injured"></i>
                            <span>Saya Pasien</span>
                            <div class="checkmark"></div>
                        </label>
                    </div>
                    <div class="role-option">
                        <input type="radio" id="role_petugas" name="role" value="petugas" class="role-radio">
                        <label for="role_petugas" class="role-label">
                            <i class="fas fa-user-md"></i>
                            <span>Saya Petugas</span>
                            <div class="checkmark"></div>
                        </label>
                    </div>
                </div>
                
                <div class="auth-form-group">
                    <label for="no_telepon">Nomor Telepon</label>
                    <div class="input-group">
                        <span class="input-icon"><i class="fas fa-phone"></i></span>
                        <input type="tel" id="no_telepon" name="no_telepon" class="auth-form-control" value="{{ old('no_telepon') }}" placeholder="Contoh: 081234567890" required>
                    </div>
                    @error('no_telepon')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="auth-form-group">
                    <label for="alamat">Alamat</label>
                    <div class="input-group">
                        <span class="input-icon"><i class="fas fa-map-marker-alt"></i></span>
                        <textarea id="alamat" name="alamat" class="auth-form-control" rows="3" placeholder="Masukkan alamat lengkap" required>{{ old('alamat') }}</textarea>
                    </div>
                    @error('alamat')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="auth-form-group">
                    <button type="submit" class="btn-submit">
                        <span>Daftar Sekarang</span>
                        <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
                
                <div class="divider">
                    <span>atau daftar dengan</span>
                </div>
                
                <div class="social-login">
                    <a href="{{ route('auth.google') }}" class="social-btn google">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/5/53/Google_%22G%22_Logo.svg" alt="Google">
                        Google
                    </a>
                </div>
            </form>

            <div class="auth-footer">
                Sudah punya akun? <a href="{{ route('login') }}" class="login-link">Masuk disini</a>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Toggle password visibility
            const togglePasswordButtons = document.querySelectorAll('.toggle-password');
            togglePasswordButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const input = this.previousElementSibling;
                    const icon = this.querySelector('i');
                    
                    if (input.type === 'password') {
                        input.type = 'text';
                        icon.classList.remove('fa-eye');
                        icon.classList.add('fa-eye-slash');
                    } else {
                        input.type = 'password';
                        icon.classList.remove('fa-eye-slash');
                        icon.classList.add('fa-eye');
                    }
                });
            });

            // Format nomor telepon
            const phoneInput = document.getElementById('no_telepon');
            if (phoneInput) {
                phoneInput.addEventListener('input', function(e) {
                    let value = e.target.value.replace(/\D/g, '');
                    if (value.length > 0) {
                        value = value.substring(0, 13);
                        
                        // Format: 0812-3456-7890
                        if (value.length > 8) {
                            value = value.replace(/(\d{4})(\d{4})(\d{1,5})/, '$1-$2-$3');
                        } else if (value.length > 4) {
                            value = value.replace(/(\d{4})(\d{1,4})/, '$1-$2');
                        }
                        
                        e.target.value = value;
                    }
                });
            }
            
            // Role selection
            const roleRadios = document.querySelectorAll('.role-radio');
            roleRadios.forEach(radio => {
                radio.addEventListener('change', function() {
                    const label = this.nextElementSibling;
                    const allLabels = document.querySelectorAll('.role-label');
                    
                    allLabels.forEach(lbl => lbl.classList.remove('active'));
                    if (this.checked) {
                        label.classList.add('active');
                    }
                });
            });
            
            // Initialize active state for role selection
            const checkedRadio = document.querySelector('.role-radio:checked');
            if (checkedRadio) {
                checkedRadio.nextElementSibling.classList.add('active');
            }
        });
    </script>
</body>
</html>
