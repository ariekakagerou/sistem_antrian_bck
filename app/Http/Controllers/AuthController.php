<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }
    
    public function register(Request $request)
    {
        $validated = $request->validate([
            'fullname' => 'required|string|max:100|regex:/^[a-zA-Z\s\'\-\.]+$/u',
            'email' => 'required|email:rfc,dns|max:255|unique:users,email',
            'nomor_hp' => 'required|regex:/^[0-9]{10,15}$/|unique:users,nomor_hp',
            'password' => 'required|confirmed|min:8|regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+$/',
        ], [
            'fullname.required' => 'Nama lengkap harus diisi',
            'fullname.regex' => 'Nama hanya boleh mengandung huruf, spasi, tanda hubung, dan titik',
            'email.required' => 'Email harus diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah terdaftar',
            'nomor_hp.required' => 'Nomor HP harus diisi',
            'nomor_hp.regex' => 'Nomor HP harus 10-15 digit angka',
            'nomor_hp.unique' => 'Nomor HP sudah terdaftar',
            'password.required' => 'Password harus diisi',
            'password.min' => 'Password minimal 8 karakter',
            'password.regex' => 'Password harus mengandung huruf kecil, huruf besar, dan angka',
            'password.confirmed' => 'Konfirmasi password tidak cocok',
        ]);

        // Generate username dari nama lengkap
        $username = strtolower(str_replace(' ', '.', $validated['fullname']));
        $baseUsername = $username;
        $counter = 1;

        // Cek apakah username sudah ada, jika ya tambahkan angka di belakang
        while (User::where('username', $username)->exists()) {
            $username = $baseUsername . $counter;
            $counter++;
        }

        $user = User::create([
            'name' => $validated['fullname'],
            'username' => $username,
            'fullname' => strip_tags(trim($validated['fullname'])),
            'email' => strtolower(trim($validated['email'])),
            'nomor_hp' => preg_replace('/[^0-9]/', '', $validated['nomor_hp']),
            'whatsapp' => preg_replace('/[^0-9]/', '', $validated['nomor_hp']),
            'password' => Hash::make($validated['password']),
            'role' => $request->role ?? 'pasien',
        ]);
        
        Auth::login($user);
        $request->session()->regenerate();
        
        // Redirect based on user role
        return $this->redirectToRole($user, 'Registrasi berhasil! Selamat datang ' . $user->name . '!');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email_or_whatsapp' => 'required|string|max:255',
            'password' => 'required|string',
        ]);

        $emailOrWhatsapp = trim($request->email_or_whatsapp);
        $fieldType = filter_var($emailOrWhatsapp, FILTER_VALIDATE_EMAIL) ? 'email' : 'whatsapp';
        
        $credentials = [
            $fieldType => $fieldType === 'email' ? strtolower($emailOrWhatsapp) : preg_replace('/[^0-9]/', '', $emailOrWhatsapp),
            'password' => $request->password,
        ];

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();
            
            $user = Auth::user();
            // Redirect based on user role
            return $this->redirectToRole($user);
        }
        
        return back()->withErrors([
            'email_or_whatsapp' => 'Email/WhatsApp atau password tidak valid!',
        ])->withInput($request->only('email_or_whatsapp'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    public function registerApi(Request $request)
    {
        $validated = $request->validate([
            'email_or_whatsapp' => 'required|string|max:255',
            'password' => 'required|confirmed|min:8|regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+$/',
            'role' => 'required|in:petugas,patient,pasien',
        ], [
            'password.regex' => 'Password harus mengandung huruf kecil, huruf besar, dan angka.',
        ]);

        $credentials = trim($validated['email_or_whatsapp']);
        $fieldType = filter_var($credentials, FILTER_VALIDATE_EMAIL) ? 'email' : 'whatsapp';
        $fieldValue = $fieldType === 'email' ? strtolower($credentials) : preg_replace('/[^0-9]/', '', $credentials);
        
        $user = User::where($fieldType, $fieldValue)->first();
        if ($user) {
            return response()->json([
                'success' => false, 
                'message' => 'Akun sudah terdaftar'
            ], 409);
        }
        
        $user = User::create([
            $fieldType => $fieldValue,
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'username' => $fieldType === 'email' ? explode('@', $fieldValue)[0] : $fieldValue,
            'fullname' => 'User',
            'nomor_hp' => $fieldType === 'whatsapp' ? $fieldValue : '',
            'whatsapp' => $fieldType === 'whatsapp' ? $fieldValue : '',
        ]);
        
        // Return hanya data yang diperlukan, tanpa password dan sensitive data
        return response()->json([
            'success' => true,
            'message' => 'Registrasi berhasil',
            'data' => [
                'id' => $user->id,
                'username' => $user->username,
                'fullname' => $user->fullname,
                'email' => $user->email ?? null,
                'whatsapp' => $user->whatsapp ?? null,
                'role' => $user->role,
            ]
        ], 201);
    }

    /**
     * Redirect user based on their role
     * 
     * @param \App\Models\User $user
     * @param string|null $message
     * @return \Illuminate\Http\RedirectResponse
     */
    protected function redirectToRole($user, $message = null)
    {
        $redirectTo = route('home'); // Default redirect
        
        switch ($user->role) {
            case 'petugas':
            case 'admin':
                $redirectTo = route('petugas.loket');
                break;
            case 'pasien':
                $redirectTo = route('pasien.dashboard');
                break;
        }
        
        if ($message) {
            return redirect()->intended($redirectTo)->with('success', $message);
        }
        
        return redirect()->intended($redirectTo);
    }

    public function loginApi(Request $request)
    {
        $request->validate([
            'email_or_whatsapp' => 'required|string|max:255',
            'password' => 'required|string',
        ]);

        $emailOrWhatsapp = trim($request->email_or_whatsapp);
        $fieldType = filter_var($emailOrWhatsapp, FILTER_VALIDATE_EMAIL) ? 'email' : 'whatsapp';
        $fieldValue = $fieldType === 'email' ? strtolower($emailOrWhatsapp) : preg_replace('/[^0-9]/', '', $emailOrWhatsapp);
        
        $credentials = [
            $fieldType => $fieldValue,
            'password' => $request->password,
        ];
        
        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            
            // Regenerate session untuk security (walau API biasanya stateless)
            $request->session()->regenerate();
            
            // Return hanya data yang diperlukan, tanpa password dan sensitive data
            return response()->json([
                'success' => true, 
                'message' => 'Login berhasil',
                'data' => [
                    'id' => $user->id,
                    'username' => $user->username,
                    'fullname' => $user->fullname,
                    'email' => $user->email,
                    'role' => $user->role,
                ]
            ], 200);
        }
        
        return response()->json([
            'success' => false, 
            'message' => 'Email/WhatsApp atau password tidak valid'
        ], 401);
    }
}
