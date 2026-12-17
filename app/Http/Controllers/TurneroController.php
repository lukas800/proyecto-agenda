<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TurneroController extends Controller
{
    public function index(Request $request): View
    {
        $today = Carbon::today();
        $maxWeek = 12;
        $week = max(0, min($maxWeek, (int) $request->query('semana', 0)));

        $weekStart = $today->copy()->addDays($week * 7);
        $weekEnd = $weekStart->copy()->addDays(6);

        $days = collect(range(0, 6))->map(fn (int $i) => $weekStart->copy()->addDays($i));

        $taken = Appointment::query()
            ->whereBetween('date', [$weekStart->toDateString(), $weekEnd->toDateString()])
            ->get(['date', 'time'])
            ->groupBy(fn (Appointment $appointment) => $appointment->date->toDateString())
            ->map(fn ($group) => $group->pluck('time')->all())
            ->all();

        $authUser = Auth::user();

        $myAppointments = $authUser && ! $authUser->is_admin
            ? $authUser->appointments()->orderBy('date')->orderBy('time')->get()
            : collect();

        return view('turnero', [
            'days' => $days,
            'slots' => Appointment::slots(),
            'services' => Appointment::SERVICES,
            'taken' => $taken,
            'today' => $today->toDateString(),
            'nowTime' => Carbon::now()->format('H:i'),
            'myAppointments' => $myAppointments,
            'week' => $week,
            'maxWeek' => $maxWeek,
            'weekStart' => $weekStart,
            'weekEnd' => $weekEnd,
        ]);
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:20', 'regex:/^[0-9+\s-]{6,20}$/', 'unique:users,phone'],
        ], [
            'name.required' => 'Ingresá tu nombre.',
            'phone.required' => 'Ingresá tu teléfono.',
            'phone.regex' => 'Ingresá un teléfono válido (solo números).',
            'phone.unique' => 'Ese teléfono ya está registrado.',
        ]);

        $password = implode('', array_map(
            fn () => (string) random_int(0, 9),
            range(1, 10),
        ));

        $user = User::create([
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'password' => $password,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('turnero')->with('generated_password', $password);
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'login_name' => ['required', 'string', 'max:100'],
            'login_password' => ['required', 'string'],
        ], [
            'login_name.required' => 'Ingresá tu nombre.',
            'login_password.required' => 'Ingresá la contraseña.',
        ]);

        $user = User::where('name', $validated['login_name'])
            ->where('is_admin', false)
            ->first();

        if (! $user || ! Hash::check($validated['login_password'], $user->password)) {
            return back()
                ->withErrors(['login' => 'Nombre o contraseña incorrectos.'])
                ->withInput($request->only('login_name'));
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('turnero');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('turnero');
    }

    public function store(Request $request): RedirectResponse
    {
        if ($request->user()->is_admin) {
            return back()->withErrors(['time' => 'El administrador no puede reservar turnos.']);
        }

        $validated = $request->validate([
            'date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'time' => ['required', Rule::in(Appointment::slots())],
            'service' => ['required', Rule::in(Appointment::SERVICES)],
        ], [
            'date.required' => 'Elegí un día.',
            'date.date_format' => 'Elegí un día válido.',
            'date.after_or_equal' => 'Elegí una fecha válida.',
            'time.required' => 'Elegí un horario.',
            'time.in' => 'Elegí un horario válido.',
            'service.required' => 'Elegí un corte.',
            'service.in' => 'Elegí un corte válido.',
        ]);

        if ($validated['date'] === Carbon::today()->toDateString()
            && $validated['time'] <= Carbon::now()->format('H:i')) {
            return back()->withErrors(['time' => 'Ese horario ya pasó.'])->withInput();
        }

        if (Appointment::where('date', $validated['date'])->where('time', $validated['time'])->exists()) {
            return back()->withErrors(['time' => 'Ese horario ya está ocupado.'])->withInput();
        }

        $request->user()->appointments()->create($validated);

        $week = intdiv((int) Carbon::today()->diffInDays(Carbon::parse($validated['date']), false), 7);
        $week = max(0, min(12, $week));

        return redirect()->route('turnero', ['semana' => $week])->with('success', 'Turno guardado con éxito!');
    }
}
