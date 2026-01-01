<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    /**
     * Show login/register page
     */
    public function showAuthForm()
    {
        return view('auth.login-register'); // Sesuaikan dengan nama view Anda
    }

    /**
     * Handle login request
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'nip' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        // Cek apakah user aktif
        $user = User::where('nip', $credentials['nip'])->first();
        
        if (!$user) {
            return back()->withErrors([
                'nip' => 'NIP tidak terdaftar.',
            ])->onlyInput('nip');
        }

        if (!$user->is_active) {
            return back()->withErrors([
                'nip' => 'Akun tidak aktif. Hubungi administrator.',
            ])->onlyInput('nip');
        }

        // Coba login dengan NIP
        if (Auth::attempt(['nip' => $credentials['nip'], 'password' => $credentials['password']], $request->boolean('remember'))) {
            $request->session()->regenerate();

            // Redirect berdasarkan role
            return $this->redirectBasedOnRole($user);
        }

        return back()->withErrors([
            'password' => 'Password salah.',
        ])->onlyInput('nip');
    }

    /**
     * Handle registration request
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'nip' => ['required', 'string', 'unique:users,nip', 'regex:/^[0-9]{16}$/'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'regex:/^[0-9]{10,13}$/'],
            'password' => ['required', 'string', 'confirmed', Password::min(6)],
        ], [
            'nip.regex' => 'NIP harus terdiri dari 18 digit angka.',
            'nip.unique' => 'NIP sudah terdaftar.',
            'phone.regex' => 'Nomor WhatsApp harus 10-13 digit angka.',
            'email.unique' => 'Email sudah terdaftar.',
        ]);
        
        if ($validator->fails()) {
            return redirect()
            ->route('auth.form')
            ->withErrors($validator)
            ->withInput()
            ->with('activeTab', 'register');
        }
        
        $user = User::create([
            'name' => $request->name,
            'nip' => $request->nip,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'role' => 'operator',
            'is_active' => true,
        ]);

        return redirect()
            ->route('auth.form')
            ->with('success', 'Pendaftaran berhasil!')
            ->with('activeTab', 'login');
    }

    /**
     * Handle logout request
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('auth.form');
    }

    /**
     * Redirect user based on role
     */
    private function redirectBasedOnRole($user)
    {
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('operator.loan-requests.index');
    }

    /**
     * Show profile edit form
     */
    public function showProfile()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    /**
     * Update profile
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'phone' => ['required', 'string', 'regex:/^[0-9]{10,13}$/'],
        ];

        // Jika ingin ganti password
        if ($request->filled('current_password')) {
            $rules['current_password'] = ['required', 'current_password'];
            $rules['password'] = ['required', 'confirmed', Password::min(6)];
        }

        $validator = Validator::make($request->all(), $rules, [
            'phone.regex' => 'Nomor WhatsApp harus 10-13 digit angka.',
            'current_password.current_password' => 'Password saat ini salah.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Update data user
        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}