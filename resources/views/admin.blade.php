@extends('layouts.app')

@section('title', 'Panel de administración · Barbería')

@section('header-actions')
    <span class="hidden rounded-full bg-stone-900 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-white sm:inline">
        Admin
    </span>
    <a href="{{ route('turnero') }}"
        class="rounded-lg border border-stone-200 bg-white px-4 py-2 text-sm font-semibold text-stone-700 shadow-sm transition hover:bg-stone-50">
        Ir a ver turnos
    </a>
    <form method="POST" action="{{ route('admin.logout') }}">
        @csrf
        <button type="submit"
            class="rounded-lg border border-red-200 bg-white px-4 py-2 text-sm font-semibold text-red-600 shadow-sm transition hover:bg-red-50">
            Cerrar sesión
        </button>
    </form>
@endsection

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold tracking-tight">Panel de administración</h1>
        <p class="mt-1 text-sm text-stone-500">Elegí un día en el calendario para ver los turnos y datos de los clientes.</p>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        {{-- Tabla (izquierda) --}}
        <section class="lg:col-span-2">
            <div id="select-day-placeholder"
                class="rounded-2xl border border-dashed border-stone-300 bg-white px-6 py-16 text-center shadow-sm">
                <p class="text-base font-semibold text-stone-700">Seleccioná un día en el calendario</p>
                <p class="mt-1 text-sm text-stone-500">Los turnos y los datos de los clientes se muestran al elegir una fecha.</p>
            </div>

            <div id="day-panel" class="hidden rounded-2xl border border-stone-200 bg-white shadow-sm">
                <div class="border-b border-stone-100 p-4">
                    <div class="mb-3 flex flex-wrap items-baseline justify-between gap-2">
                        <h2 id="day-title" class="text-base font-bold capitalize text-stone-900"></h2>
                        <span id="day-count" class="text-xs font-semibold uppercase tracking-wide text-stone-500"></span>
                    </div>
                    <label for="user-search" class="sr-only">Buscar usuario por nombre</label>
                    <div class="relative">
                        <svg class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-stone-400"
                            viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.452 4.391l3.328 3.329a.75.75 0 11-1.06 1.06l-3.329-3.328A7 7 0 012 9z" clip-rule="evenodd" />
                        </svg>
                        <input type="search" id="user-search" autocomplete="off"
                            placeholder="Buscar usuario por nombre..."
                            class="w-full rounded-xl border border-stone-300 py-2.5 pl-10 pr-3 text-sm outline-none transition focus:border-amber-500 focus:ring-2 focus:ring-amber-200">
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm">
                        <thead class="border-b border-stone-200 bg-stone-50 text-xs uppercase tracking-wide text-stone-500">
                            <tr>
                                <th class="px-4 py-3 font-semibold">Nombre</th>
                                <th class="px-4 py-3 font-semibold">Turno</th>
                                <th class="px-4 py-3 font-semibold">Celular</th>
                            </tr>
                        </thead>
                        <tbody id="appointments-body" class="divide-y divide-stone-100">
                            @foreach ($appointments as $appointment)
                                <tr data-date="{{ $appointment->date->toDateString() }}" data-name="{{ $appointment->user->name }}" class="hidden transition hover:bg-stone-50">
                                    <td class="whitespace-nowrap px-4 py-3 font-medium text-stone-900">
                                        {{ $appointment->user->name }}
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3">
                                        <span class="font-medium text-stone-900">
                                            {{ $appointment->shortDateLabel() }} · {{ $appointment->time }}
                                        </span>
                                        <span class="block text-xs text-stone-500">{{ $appointment->service }}</span>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3 text-stone-600">
                                        {{ $appointment->user->phone }}
                                    </td>
                                </tr>
                            @endforeach

                            <tr id="no-appointments">
                                <td colspan="3" class="hidden px-4 py-10 text-center text-sm text-stone-500">
                                    No hay turnos para este día.
                                </td>
                            </tr>
                            <tr id="no-results">
                                <td colspan="3" class="hidden px-4 py-10 text-center text-sm text-stone-500">
                                    No se encontraron usuarios con ese nombre.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        {{-- Calendario (derecha) --}}
        <aside>
            <div class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm lg:sticky lg:top-24">
                <div class="mb-4 flex items-center justify-between">
                    <button type="button" id="cal-prev"
                        class="flex h-9 w-9 items-center justify-center rounded-lg border border-stone-200 text-lg text-stone-600 transition hover:bg-stone-50 disabled:cursor-not-allowed disabled:opacity-30"
                        aria-label="Mes anterior">&lsaquo;</button>
                    <p id="cal-title" class="text-base font-semibold capitalize text-stone-900"></p>
                    <button type="button" id="cal-next"
                        class="flex h-9 w-9 items-center justify-center rounded-lg border border-stone-200 text-lg text-stone-600 transition hover:bg-stone-50"
                        aria-label="Mes siguiente">&rsaquo;</button>
                </div>

                <div class="grid grid-cols-7 gap-1 text-center text-[11px] font-semibold uppercase tracking-wide text-stone-400">
                    <span>Lun</span>
                    <span>Mar</span>
                    <span>Mié</span>
                    <span>Jue</span>
                    <span>Vie</span>
                    <span>Sáb</span>
                    <span>Dom</span>
                </div>
                <div id="cal-grid" class="mt-1 grid grid-cols-7 gap-1"></div>

                <div class="mt-4 flex items-center gap-4 border-t border-stone-100 pt-3 text-xs text-stone-500">
                    <span class="flex items-center gap-1.5">
                        <span class="h-2.5 w-2.5 rounded-full bg-stone-900"></span> Hoy
                    </span>
                    <span class="flex items-center gap-1.5">
                        <span class="h-2.5 w-2.5 rounded-full bg-amber-500"></span> Día con turnos
                    </span>
                </div>
            </div>
        </aside>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            const normalize = (text) => text
                .toLowerCase()
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '')
                .trim();

            const formatDate = (value) => {
                const [year, month, day] = value.split('-').map(Number);
                return new Date(year, month - 1, day).toLocaleDateString('es-AR', {
                    weekday: 'long', day: 'numeric', month: 'long', year: 'numeric',
                });
            };
            const upperFirst = (text) => text.charAt(0).toUpperCase() + text.slice(1);

            // Panel del día: búsqueda en tiempo real y filtrado por fecha
            const searchInput = document.getElementById('user-search');
            const allRows = Array.from(document.querySelectorAll('#appointments-body tr[data-date]'));
            const noAppointments = document.querySelector('#no-appointments td');
            const noResults = document.querySelector('#no-results td');
            const placeholder = document.getElementById('select-day-placeholder');
            const dayPanel = document.getElementById('day-panel');
            const dayTitle = document.getElementById('day-title');
            const dayCount = document.getElementById('day-count');
            let selectedDate = null;

            const refreshTable = () => {
                const date = selectedDate;
                if (!date) return;
                const query = normalize(searchInput?.value || '');

                const dayRows = allRows.filter((row) => row.dataset.date === date);
                let visible = 0;

                allRows.forEach((row) => row.classList.add('hidden'));

                dayRows.forEach((row) => {
                    const matches = normalize(row.dataset.name).startsWith(query);
                    row.classList.toggle('hidden', !matches);
                    if (matches) visible++;
                });

                noAppointments.classList.toggle('hidden', dayRows.length > 0);
                noResults.classList.toggle('hidden', !(dayRows.length > 0 && visible === 0));
                dayCount.textContent = dayRows.length + (dayRows.length === 1 ? ' turno' : ' turnos');
            };

            searchInput?.addEventListener('input', refreshTable);

            // Calendario (mes actual, navegación a meses siguientes, días seleccionables)
            const dateCounts = @json($dateCounts);
            const now = new Date();
            const todayYear = now.getFullYear();
            const todayMonth = now.getMonth();
            const todayDay = now.getDate();
            const monthNames = [
                'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio',
                'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre',
            ];

            const grid = document.getElementById('cal-grid');
            const title = document.getElementById('cal-title');
            const prevBtn = document.getElementById('cal-prev');
            const nextBtn = document.getElementById('cal-next');

            let viewYear = todayYear;
            let viewMonth = todayMonth;

            const pad = (n) => String(n).padStart(2, '0');

            const selectDay = (date) => {
                selectedDate = date;
                placeholder.classList.add('hidden');
                dayPanel.classList.remove('hidden');
                dayTitle.textContent = upperFirst(formatDate(date));
                if (searchInput) searchInput.value = '';
                refreshTable();
                renderCalendar();
            };

            const renderCalendar = () => {
                grid.innerHTML = '';
                title.textContent = monthNames[viewMonth] + ' ' + viewYear;

                const isCurrentMonth = viewYear === todayYear && viewMonth === todayMonth;
                prevBtn.disabled = isCurrentMonth;

                const firstWeekday = (new Date(viewYear, viewMonth, 1).getDay() + 6) % 7; // Lunes = 0
                const daysInMonth = new Date(viewYear, viewMonth + 1, 0).getDate();

                for (let i = 0; i < firstWeekday; i++) {
                    const empty = document.createElement('div');
                    empty.className = 'h-11';
                    grid.appendChild(empty);
                }

                for (let day = 1; day <= daysInMonth; day++) {
                    const key = viewYear + '-' + pad(viewMonth + 1) + '-' + pad(day);
                    const count = dateCounts[key] || 0;
                    const isToday = key === @json($today);
                    const isSelected = key === selectedDate;
                    const isPast = key < @json($today);

                    const cell = document.createElement('button');
                    cell.type = 'button';
                    cell.dataset.date = key;
                    cell.disabled = isPast;
                    cell.className = 'relative flex h-11 flex-col items-center justify-center rounded-lg text-sm transition '
                        + (isSelected
                            ? 'bg-amber-500 font-bold text-white ring-2 ring-amber-600 ring-offset-1'
                            : isToday
                                ? 'bg-stone-900 font-bold text-white hover:bg-stone-800'
                                : isPast
                                    ? 'cursor-not-allowed text-stone-300'
                                    : count > 0
                                        ? 'bg-amber-50 font-semibold text-amber-900 hover:bg-amber-100'
                                        : 'text-stone-700 hover:bg-stone-100');
                    cell.textContent = day;

                    if (count > 0) {
                        const badge = document.createElement('span');
                        badge.className = 'absolute right-1 top-1 rounded-full px-1 text-[10px] font-bold leading-4 '
                            + (isSelected ? 'bg-white text-amber-600' : 'bg-amber-500 text-white');
                        badge.textContent = count;
                        cell.appendChild(badge);
                        cell.title = count + (count === 1 ? ' turno' : ' turnos');
                    }

                    cell.addEventListener('click', () => selectDay(key));
                    grid.appendChild(cell);
                }
            };

            prevBtn.addEventListener('click', () => {
                if (viewYear === todayYear && viewMonth === todayMonth) return;
                viewMonth--;
                if (viewMonth < 0) {
                    viewMonth = 11;
                    viewYear--;
                }
                renderCalendar();
            });

            nextBtn.addEventListener('click', () => {
                viewMonth++;
                if (viewMonth > 11) {
                    viewMonth = 0;
                    viewYear++;
                }
                renderCalendar();
            });

            renderCalendar();
        })();
    </script>
@endpush
