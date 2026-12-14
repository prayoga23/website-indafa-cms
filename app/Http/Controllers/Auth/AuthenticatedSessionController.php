<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Support\CampusScopeResolver;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        $unitOptions = CampusScopeResolver::loginScopeOptions();
        return view('auth.login', compact('unitOptions'));
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = Auth::user();

        // Cek status keaktifan akun pengguna
        if ($user && !$user->is_active) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect(route('login', [], false))->withErrors([
                'email' => 'Akun Anda sedang dinonaktifkan oleh Administrator Kampus. Silakan hubungi pihak Rektorat/IT.',
            ]);
        }

        // Validasi & pengalihan jika user memilih Fakultas / Prodi / Unit di layar login
        $selectedScope = trim((string) $request->input('login_scope', ''));
        if ($user && $selectedScope !== '') {
            if (!CampusScopeResolver::userCanAccessLoginScope($user, $selectedScope)) {
                Auth::guard('web')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect(route('login', [], false))
                    ->withInput($request->only('email', 'login_scope', 'remember'))
                    ->withErrors([
                        'login_scope' => 'Akun yang Anda gunakan tidak memiliki akses ke Fakultas / Prodi / Unit yang dipilih.',
                    ]);
            }

            $scopeRoute = CampusScopeResolver::redirectRouteForScope($selectedScope);
            if ($scopeRoute) {
                return redirect()->intended($scopeRoute);
            }
        }

        // Pengalihan cerdas sesuai peran (role & jobdesk)
        if ($user) {
            if ($user->isSuperAdmin()) {
                return redirect()->intended(route('admin.dashboard', absolute: false));
            }

            if ($user->isDosenProdi()) {
                $targetProdi = $user->prodi_code
                    ?: (collect($user->allowed_prodis ?? [])->first(fn ($c) => $c !== '*'));
                if ($targetProdi) {
                    return redirect()->intended(route('admin.portal-prodi.edit', strtolower($targetProdi), absolute: false));
                }
            }

            if ($user->isAdminFakultas()) {
                $targetFaculty = $user->faculty_code
                    ?: (collect($user->allowed_portals ?? [])->first(fn ($c) => in_array($c, ['febit', 'syariah'], true)));
                if ($targetFaculty === 'febit') {
                    return redirect()->intended(route('admin.dashboard.febit', absolute: false));
                }
                if ($targetFaculty === 'syariah') {
                    return redirect()->intended(route('admin.dashboard.syariah', absolute: false));
                }
            }

            if ($user->isAdminLembaga()) {
                $targetUnit = $user->unit_code
                    ?: (collect($user->allowed_portals ?? [])->first(fn ($c) => $c !== '*'));
                if ($targetUnit === 'lpm') {
                    return redirect()->intended(route('admin.dashboard.lpm', absolute: false));
                }
                if ($targetUnit === 'lp2m') {
                    return redirect()->intended(route('admin.dashboard.lp2m', absolute: false));
                }
                if ($targetUnit) {
                    return redirect()->intended(route('admin.portal.edit', $targetUnit, absolute: false));
                }
            }
        }

        return redirect()->intended(route('admin.dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
