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
            'username' => 'required|alpha_dash|min:3|max:50|unique:users,username',
            'fullname' => 'required|string|max:100|regex:/^[a-zA-Z\s\'-]+$/u',
            'email' => 'required|email:rfc,dns|max:255|unique:users,email',
            'nomor_hp' => 'required|regex:/^[0-9]{10,15}$/|unique:users,nomor_hp',
            'password' => 'required|confirmed|min:8|regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+$/',
        ], [
            'password.regex' => 'Password harus mengandung huruf kecil, huruf besar, dan angka.',
            'nomor_hp.regex' => 'Nomor HP harus 10-15 digit angka.',
            'fullname.regex' => 'Nama hanya boleh mengandung huruf, spasi, tanda hubung, dan apostrof.',
        ]);

        $user = User::create([
            'username'   => strip_tags(trim($validated['username'])),
            'fullname'   => strip_tags(trim($validated['fullname'])),
            'email'      => strtolower(trim($validated['email'])),
            'nomor_hp'   => preg_replace('/[^0-9]/', '', $validated['nomor_hp']),
            'whatsapp'   => preg_replace('/[^0-9]/', '', $validated['nomor_hp']),
            'password'   => Hash::make($validated['password']),
            'role'       => $request->role ?? 'pasien',
        ]);
        
        Auth::login($user);
        $request->session()->regenerate();
        if ($user->role === 'petugas' || $user->role === 'admin') {
            return redirect()->route('petugas.index')->with('success', 'Registrasi berhasil!');
        } else {
            return redirect()->route('pasien.index')->with('success', 'Registrasi berhasil!');
        }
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
            // Redirect berdasarkan role
            if ($user->role === 'petugas' || $user->role === 'admin') {
                return redirect()->intended(route('petugas.index'));
            } else {
                return redirect()->intended(route('pasien.index'));
            }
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
