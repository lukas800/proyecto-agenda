<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::user()?->is_admin) {
            return redirect()->route('admin');
        }

        return view('admin-login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Ingresá el usuario.',
            'password.required' => 'Ingresá la contraseña.',
        ]);

        $admin = User::where('name', $credentials['username'])
            ->where('is_admin', true)
            ->first();

        if (! $admin || ! Hash::check($credentials['password'], $admin->password)) {
            return back()
                ->withErrors(['username' => 'Usuario o contraseña incorrectos.'])
                ->withInput($request->only('username'));
        }

        Auth::login($admin);
        $request->session()->regenerate();

        return redirect()->route('admin');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    public function index(): View|RedirectResponse
    {
        if (! Auth::user()?->is_admin) {
            return redirect()->route('admin.login');
        }

        $appointments = Appointment::with('user')
            ->orderBy('date')
            ->orderBy('time')
            ->get();

        $dateCounts = $appointments
            ->groupBy(fn (Appointment $appointment) => $appointment->date->toDateString())
            ->map(fn ($group) => $group->count())
            ->all();

        return view('admin', [
            'appointments' => $appointments,
            'dateCounts' => $dateCounts,
            'today' => Carbon::today()->toDateString(),
        ]);
    }
}
