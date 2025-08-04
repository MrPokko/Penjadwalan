<?php

namespace App\Http\Controllers;

use App\StoreClass\LogAktivitas;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use App\Services\UserService;
use App\Http\Requests\RegisterRequest;


class AuthController extends Controller implements HasMiddleware
{
    protected $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }
    /**
     * Constructor to apply middleware.
     */
    public static function middleware(): array
    {
        return [
            new Middleware('guest', except: ['logout']),
        ];
    }

    /**
     * Display the login form.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        return view('frontend.auth.login');
    }

    /**
     * Handle a login request to the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required',
        ], [
            'username.required' => 'Username wajib diisi.',
            'username.string' => 'Username harus berupa teks.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $credentials = $request->only('username', 'password');
        $remember = $request->has('remember');
        try {
            if (Auth::attempt($credentials, $remember)) {
                $request->session()->regenerate();

                if (!$remember) {
                    config(['session.expire_on_close' => true]);
                }
                LogAktivitas::log('Login', $request->path(), null, null, Auth::user()->id);
                return redirect()->intended($this->redirectPath(Auth::user()))->with('success', 'Login berhasil.');
            }

            return back()->withErrors(['error' => 'Username atau kata sandi yang Anda masukkan salah.']);
        } catch (Exception $e) {
            return back()->withErrors(['error' => 'Terjadi kesalahan saat mencoba untuk login. Silakan coba lagi nanti.']);
        }
    }

    public function store(RegisterRequest $request)
    {
        $result = $this->userService->registerUser($request->all());
        if ($result['status']) {
            LogAktivitas::log('Menambah data pengguna', $request->path(), null, $result['user'], $request->user() ? $request->user()->id : null);
            return response()->json(['success' => true, 'message' => 'Pengguna berhasil dibuat', 'data' => $result['user']]);
        }
        return response()->json(['success' => false, 'message' => $result['message']], 500);
    }

    /**
     * Determine the post-login redirect path.
     *
     * @param  \App\Models\User  $user
     * @return string
     */
    protected function redirectPath($user): string
    {
        $roleRoutes = [
            'admin' => '/dashboard',
            'dokter' => '/dashboard',
            'pasien' => '/jadwal',
        ];

        foreach ($roleRoutes as $role => $route) {
            if ($user->hasRole($role)) {
                return $route;
            }
        }

        return '/';
    }


    /**
     * Handle logout request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout(Request $request): RedirectResponse
    {
        try {
            $user = Auth::user();

            // Logout user
            Auth::logout();

            // Invalidate the current session
            $request->session()->invalidate();

            // Regenerate CSRF token
            $request->session()->regenerateToken();

            // Forget the remember me token in the cookie
            $rememberMeCookie = Auth::getRecallerName();
            if ($request->hasCookie($rememberMeCookie)) {
                Cookie::queue(Cookie::forget($rememberMeCookie));
            }

            // Update the remember_token in the database to null
            if ($user) {
                $user->remember_token = null;
                $user->save();
            }
            LogAktivitas::log('Logout', $request->path(), null, null, $user->id);
            // Redirect to home page
            return redirect('/');
        } catch (Exception $e) {
            // Handle any exceptions during logout
            return back()->withErrors([
                'logout_error' => 'Terjadi kesalahan saat mencoba untuk logout. Silakan coba lagi nanti.',
            ]);
        }
    }
}
