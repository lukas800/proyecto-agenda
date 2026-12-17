<?php $__env->startSection('title', 'Reservar turno · Barbería'); ?>

<?php $__env->startSection('header-actions'); ?>
    <?php if(auth()->check() && auth()->user()->is_admin): ?>
        <a href="<?php echo e(route('admin')); ?>"
            class="rounded-lg border border-stone-200 bg-white px-4 py-2 text-sm font-semibold text-stone-700 shadow-sm transition hover:bg-stone-50">
            Ir al panel de control
        </a>
        <form method="POST" action="<?php echo e(route('admin.logout')); ?>">
            <?php echo csrf_field(); ?>
            <button type="submit"
                class="rounded-lg border border-red-200 bg-white px-4 py-2 text-sm font-semibold text-red-600 shadow-sm transition hover:bg-red-50">
                Cerrar sesión
            </button>
        </form>
    <?php else: ?>
    <?php if(auth()->guard()->guest()): ?>
        <button type="button" id="open-login"
            class="rounded-lg border border-stone-200 bg-white px-4 py-2 text-sm font-semibold text-stone-700 shadow-sm transition hover:bg-stone-50">
            Iniciar sesión
        </button>
        <button type="button" id="open-register"
            class="rounded-lg bg-amber-500 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-amber-600">
            Registrarse
        </button>
    <?php endif; ?>

    <?php if(auth()->guard()->check()): ?>
        <div class="relative" id="user-menu">
            <button type="button" id="user-menu-toggle"
                class="flex items-center gap-2 rounded-full border border-stone-200 bg-white py-1 pl-1 pr-3 text-sm font-medium shadow-sm transition hover:bg-stone-50">
                <span class="flex h-8 w-8 items-center justify-center rounded-full bg-stone-900 text-xs font-bold uppercase text-white">
                    <?php echo e(mb_substr(auth()->user()->name, 0, 1)); ?>

                </span>
                <span class="hidden max-w-32 truncate sm:inline"><?php echo e(auth()->user()->name); ?></span>
                <svg class="h-4 w-4 text-stone-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.06l3.71-3.83a.75.75 0 111.08 1.04l-4.25 4.39a.75.75 0 01-1.08 0L5.21 8.27a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                </svg>
            </button>

            <div id="user-dropdown"
                class="absolute right-0 mt-2 hidden w-56 overflow-hidden rounded-xl border border-stone-200 bg-white p-1 shadow-lg">
                <div class="px-3 py-2">
                    <p class="truncate text-sm font-semibold"><?php echo e(auth()->user()->name); ?></p>
                    <p class="truncate text-xs text-stone-500"><?php echo e(auth()->user()->phone); ?></p>
                </div>
                <hr class="my-1 border-stone-100">
                <button type="button" id="open-my-appointments"
                    class="w-full rounded-lg px-3 py-2 text-left text-sm text-stone-700 transition hover:bg-stone-100">
                    Mis turnos
                </button>
                <form method="POST" action="<?php echo e(route('logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit"
                        class="w-full rounded-lg px-3 py-2 text-left text-sm text-red-600 transition hover:bg-red-50">
                        Cerrar sesión
                    </button>
                </form>
            </div>
        </div>
    <?php endif; ?>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <?php if(session('success')): ?>
        <div id="success-card" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
            <div class="w-full max-w-sm rounded-2xl bg-white p-6 text-center shadow-xl">
                <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-green-100">
                    <svg class="h-9 w-9 text-green-600" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M16.7 5.3a1 1 0 010 1.4l-8 8a1 1 0 01-1.4 0l-4-4a1 1 0 011.4-1.4L8 12.6l7.3-7.3a1 1 0 011.4 0z" clip-rule="evenodd" />
                    </svg>
                </span>
                <h2 class="mt-4 text-lg font-bold text-stone-900">¡Turno guardado con éxito!</h2>
                <button type="button" id="success-close"
                    class="mt-5 w-full rounded-lg bg-green-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-green-700">
                    Aceptar
                </button>
            </div>
        </div>
    <?php endif; ?>

    <?php if(session('generated_password')): ?>
        <div class="mb-6 rounded-xl border border-amber-300 bg-amber-50 px-4 py-3 text-sm text-amber-900">
            <p class="font-semibold">¡Cuenta creada! Ya estás conectado.</p>
            <p class="mt-1">Tu contraseña es:
                <span class="ml-1 inline-block rounded-md bg-white px-2 py-0.5 font-mono text-base font-bold tracking-widest text-amber-700"><?php echo e(session('generated_password')); ?></span>
            </p>
            <p class="mt-1 text-amber-800">Guardala para poder identificarte.</p>
        </div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700">
            <?php echo e($errors->first()); ?>

        </div>
    <?php endif; ?>

    <div class="mb-6">
        <h1 class="text-2xl font-bold tracking-tight">Reservá tu turno</h1>
        <p class="mt-1 text-sm text-stone-500">
            Elegí un corte, un día y un horario. Turnos cada 30 minutos de 10:00 a 18:00 hs.
        </p>
    </div>

    <form id="booking-form" method="POST" action="<?php echo e(route('appointments.store')); ?>" class="space-y-6">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="date" id="input-date" value="<?php echo e(old('date')); ?>">
        <input type="hidden" name="time" id="input-time" value="<?php echo e(old('time')); ?>">

        <section>
            <h2 class="mb-3 text-sm font-semibold uppercase tracking-wide text-stone-500">Elegí tu corte</h2>
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                <?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div>
                        <input type="radio" id="service-<?php echo e($index); ?>" name="service" value="<?php echo e($service); ?>"
                            class="peer sr-only" <?php if(old('service', $services[0]) === $service): echo 'checked'; endif; ?>>
                        <label for="service-<?php echo e($index); ?>"
                            class="flex cursor-pointer items-center justify-between rounded-xl border border-stone-200 bg-white px-4 py-3 text-sm font-medium shadow-sm transition hover:border-amber-400 peer-checked:border-amber-500 peer-checked:bg-amber-50 peer-checked:ring-2 peer-checked:ring-amber-500">
                            <span><?php echo e($service); ?></span>
                            <span class="hidden h-2.5 w-2.5 rounded-full bg-amber-500 peer-checked:block"></span>
                        </label>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </section>

        <section>
            <h2 class="mb-3 text-sm font-semibold uppercase tracking-wide text-stone-500">Elegí el día</h2>

            <div class="mb-3 flex items-center justify-between gap-3">
                <?php if($week > 0): ?>
                    <a href="<?php echo e(route('turnero', ['semana' => $week - 1])); ?>"
                        class="flex h-9 w-9 items-center justify-center rounded-lg border border-stone-200 bg-white text-lg text-stone-600 shadow-sm transition hover:bg-stone-50"
                        aria-label="Semana anterior">&lsaquo;</a>
                <?php else: ?>
                    <span class="flex h-9 w-9 cursor-not-allowed items-center justify-center rounded-lg border border-stone-200 bg-white text-lg text-stone-300 opacity-40"
                        aria-hidden="true">&lsaquo;</span>
                <?php endif; ?>

                <p class="text-center text-sm font-semibold text-stone-700">
                    Del <?php echo e($weekStart->locale('es')->isoFormat('D MMM')); ?> al <?php echo e($weekEnd->locale('es')->isoFormat('D MMM YYYY')); ?>

                </p>

                <?php if($week < $maxWeek): ?>
                    <a href="<?php echo e(route('turnero', ['semana' => $week + 1])); ?>"
                        class="flex h-9 w-9 items-center justify-center rounded-lg border border-stone-200 bg-white text-lg text-stone-600 shadow-sm transition hover:bg-stone-50"
                        aria-label="Semana siguiente">&rsaquo;</a>
                <?php else: ?>
                    <span class="flex h-9 w-9 cursor-not-allowed items-center justify-center rounded-lg border border-stone-200 bg-white text-lg text-stone-300 opacity-40"
                        aria-hidden="true">&rsaquo;</span>
                <?php endif; ?>
            </div>

            <div id="days-row" class="grid grid-cols-7 gap-1.5 sm:gap-2">
                <?php $__currentLoopData = $days; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $day): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $date = $day->toDateString();
                        $isToday = $date === $today;
                    ?>
                    <button type="button"
                        class="day-btn relative min-w-0 rounded-xl border border-stone-200 bg-white px-1 py-2.5 text-center shadow-sm transition hover:border-amber-400"
                        data-date="<?php echo e($date); ?>">
                        <span class="block truncate text-[11px] font-semibold uppercase tracking-wide text-stone-500">
                            <?php echo e($day->locale('es')->isoFormat('ddd')); ?>

                        </span>
                        <span class="block text-base font-bold text-stone-800 sm:text-lg">
                            <?php echo e($day->day); ?>

                        </span>
                        <span class="block truncate text-[11px] text-stone-500">
                            <?php echo e($day->locale('es')->isoFormat('MMM')); ?>

                        </span>
                        <?php if($isToday): ?>
                            <span class="mt-1 inline-block rounded-full bg-amber-500 px-1.5 py-0.5 text-[9px] font-bold uppercase text-white">Hoy</span>
                        <?php endif; ?>
                    </button>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </section>

        <section id="slots-section" class="hidden">
            <div class="mb-3 flex flex-wrap items-baseline justify-between gap-2">
                <h2 class="text-sm font-semibold uppercase tracking-wide text-stone-500">Elegí el horario</h2>
                <p id="slots-day-label" class="text-sm font-medium text-stone-600"></p>
            </div>
            <div id="slots-grid"
                class="grid grid-cols-3 gap-2 rounded-xl border border-stone-200 bg-white p-4 shadow-sm sm:grid-cols-4 md:grid-cols-6 lg:grid-cols-8"></div>
        </section>

        <div class="flex flex-wrap items-center justify-between gap-4 rounded-xl border border-stone-200 bg-white p-4 shadow-sm">
            <p id="selection-summary" class="text-sm text-stone-600">Elegí un día y un horario.</p>

            <?php if(auth()->guard()->guest()): ?>
                <button type="button" id="confirm-register"
                    class="rounded-lg bg-stone-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-stone-800">
                    Registrarse para reservar
                </button>
            <?php endif; ?>

            <?php if(auth()->guard()->check()): ?>
                <?php if(! auth()->user()->is_admin): ?>
                    <button type="submit" id="confirm-btn"
                        class="rounded-lg bg-stone-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-stone-800 disabled:cursor-not-allowed disabled:opacity-40"
                        disabled>
                        Confirmar turno
                    </button>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </form>

    <?php if(auth()->guard()->guest()): ?>
        <div id="login-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">
            <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
                <div class="mb-4 flex items-start justify-between gap-4">
                    <div>
                        <h2 class="text-lg font-bold">Iniciar sesión</h2>
                        <p class="mt-1 text-sm text-stone-500">Ingresá tu nombre y la contraseña de 10 dígitos que recibiste al registrarte.</p>
                    </div>
                    <button type="button" class="modal-close text-2xl leading-none text-stone-400 hover:text-stone-700" aria-label="Cerrar">&times;</button>
                </div>

                <?php if($errors->has('login')): ?>
                    <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700">
                        <?php echo e($errors->first('login')); ?>

                    </div>
                <?php endif; ?>

                <form method="POST" action="<?php echo e(route('login')); ?>" class="space-y-4">
                    <?php echo csrf_field(); ?>
                    <div>
                        <label for="login-name" class="mb-1 block text-sm font-medium text-stone-700">Nombre</label>
                        <input type="text" id="login-name" name="login_name" value="<?php echo e(old('login_name')); ?>" required autocomplete="username"
                            class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm outline-none transition focus:border-amber-500 focus:ring-2 focus:ring-amber-200"
                            placeholder="Tu nombre">
                    </div>
                    <div>
                        <label for="login-password" class="mb-1 block text-sm font-medium text-stone-700">Contraseña</label>
                        <input type="password" id="login-password" name="login_password" required autocomplete="current-password" inputmode="numeric"
                            class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm outline-none transition focus:border-amber-500 focus:ring-2 focus:ring-amber-200"
                            placeholder="Contraseña de 10 dígitos">
                    </div>
                    <button type="submit"
                        class="w-full rounded-lg bg-stone-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-stone-800">
                        Iniciar sesión
                    </button>
                </form>
            </div>
        </div>

        <div id="register-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">
            <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
                <div class="mb-4 flex items-start justify-between gap-4">
                    <div>
                        <h2 class="text-lg font-bold">Registrarse</h2>
                        <p class="mt-1 text-sm text-stone-500">Completá tus datos para poder tomar turnos.</p>
                    </div>
                    <button type="button" class="modal-close text-2xl leading-none text-stone-400 hover:text-stone-700" aria-label="Cerrar">&times;</button>
                </div>

                <form method="POST" action="<?php echo e(route('register')); ?>" class="space-y-4">
                    <?php echo csrf_field(); ?>
                    <div>
                        <label for="register-name" class="mb-1 block text-sm font-medium text-stone-700">Nombre</label>
                        <input type="text" id="register-name" name="name" value="<?php echo e(old('name')); ?>" required autocomplete="name"
                            class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm outline-none transition focus:border-amber-500 focus:ring-2 focus:ring-amber-200"
                            placeholder="Tu nombre">
                    </div>
                    <div>
                        <label for="register-phone" class="mb-1 block text-sm font-medium text-stone-700">Teléfono</label>
                        <input type="tel" id="register-phone" name="phone" value="<?php echo e(old('phone')); ?>" required autocomplete="tel"
                            class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm outline-none transition focus:border-amber-500 focus:ring-2 focus:ring-amber-200"
                            placeholder="Ej: 1123456789">
                    </div>
                    <p class="text-xs text-stone-500">
                        Se te asignará una contraseña de 10 dígitos al crear tu cuenta. Quedarás conectado automáticamente.
                    </p>
                    <button type="submit"
                        class="w-full rounded-lg bg-amber-500 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-amber-600">
                        Crear cuenta
                    </button>
                </form>
            </div>
        </div>
    <?php endif; ?>

    <?php if(auth()->guard()->check()): ?>
        <?php if(! auth()->user()->is_admin): ?>
        <div id="appointments-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">
            <div class="max-h-[85vh] w-full max-w-md overflow-y-auto rounded-2xl bg-white p-6 shadow-xl">
                <div class="mb-4 flex items-start justify-between gap-4">
                    <div>
                        <h2 class="text-lg font-bold">Mis turnos</h2>
                        <p class="mt-1 text-sm text-stone-500">Estos son los turnos que reservaste.</p>
                    </div>
                    <button type="button" class="modal-close text-2xl leading-none text-stone-400 hover:text-stone-700" aria-label="Cerrar">&times;</button>
                </div>

                <div class="space-y-3">
                    <?php $__empty_1 = true; $__currentLoopData = $myAppointments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $appointment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="rounded-xl border border-stone-200 bg-stone-50 p-4">
                            <div class="flex items-center justify-between gap-3">
                                <p class="text-base font-bold"><?php echo e($appointment->service); ?></p>
                                <span class="rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-amber-800"><?php echo e($appointment->time); ?> hs</span>
                            </div>
                            <p class="mt-2 text-sm capitalize text-stone-600"><?php echo e($appointment->dateLabel()); ?></p>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p class="rounded-xl border border-dashed border-stone-300 px-4 py-6 text-center text-sm text-stone-500">
                            Todavía no tomaste ningún turno.
                        </p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <script>
        (function () {
            const isAuth = <?php echo json_encode(auth()->check() && ! auth()->user()->is_admin, 15, 512) ?>;
            const openRegisterModal = () => {
                const modal = document.getElementById('register-modal');
                if (modal) {
                    modal.classList.remove('hidden');
                    modal.classList.add('flex');
                    document.getElementById('register-name')?.focus();
                }
            };

            // Registrarse (cabecera y botón de confirmación)
            document.getElementById('open-register')?.addEventListener('click', openRegisterModal);
            document.getElementById('confirm-register')?.addEventListener('click', openRegisterModal);

            // Iniciar sesión
            const loginModal = document.getElementById('login-modal');
            const openLoginModal = () => {
                if (loginModal) {
                    loginModal.classList.remove('hidden');
                    loginModal.classList.add('flex');
                    document.getElementById('login-name')?.focus();
                }
            };
            document.getElementById('open-login')?.addEventListener('click', openLoginModal);

            // Menú de usuario
            const menuToggle = document.getElementById('user-menu-toggle');
            const dropdown = document.getElementById('user-dropdown');
            menuToggle?.addEventListener('click', (event) => {
                event.stopPropagation();
                dropdown.classList.toggle('hidden');
            });
            document.addEventListener('click', (event) => {
                if (dropdown && !dropdown.classList.contains('hidden') && !event.target.closest('#user-menu')) {
                    dropdown.classList.add('hidden');
                }
            });

            // Modal "Mis turnos"
            const appointmentsModal = document.getElementById('appointments-modal');
            document.getElementById('open-my-appointments')?.addEventListener('click', () => {
                dropdown?.classList.add('hidden');
                appointmentsModal?.classList.remove('hidden');
                appointmentsModal?.classList.add('flex');
            });

            // Card de turno guardado
            const successCard = document.getElementById('success-card');
            const closeSuccess = () => successCard?.remove();
            document.getElementById('success-close')?.addEventListener('click', closeSuccess);
            successCard?.addEventListener('click', (event) => {
                if (event.target === successCard) closeSuccess();
            });
            // Cerrar modales (botón, fondo y Escape)
            document.querySelectorAll('.modal-close').forEach((button) => {
                button.addEventListener('click', () => {
                    const modal = button.closest('.fixed');
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                });
            });
            [document.getElementById('register-modal'), loginModal, appointmentsModal].forEach((modal) => {
                modal?.addEventListener('click', (event) => {
                    if (event.target === modal) {
                        modal.classList.add('hidden');
                        modal.classList.remove('flex');
                    }
                });
            });
            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') {
                    closeSuccess();
                    [document.getElementById('register-modal'), loginModal, appointmentsModal].forEach((modal) => {
                        modal?.classList.add('hidden');
                        modal?.classList.remove('flex');
                    });
                    dropdown?.classList.add('hidden');
                }
            });

            // Si hubo un error de registro, reabrir el modal con los datos cargados
            <?php if($errors->has('name') || $errors->has('phone')): ?>
                openRegisterModal();
            <?php endif; ?>
            <?php if($errors->has('login') || $errors->has('login_name') || $errors->has('login_password')): ?>
                openLoginModal();
            <?php endif; ?>

            // Selección de día y horario
            const slots = <?php echo json_encode($slots, 15, 512) ?>;
            const taken = <?php echo json_encode((object) $taken, 15, 512) ?>;
            const today = <?php echo json_encode($today, 15, 512) ?>;
            const nowTime = <?php echo json_encode($nowTime, 15, 512) ?>;

            const dateInput = document.getElementById('input-date');
            const timeInput = document.getElementById('input-time');
            const summary = document.getElementById('selection-summary');
            const confirmBtn = document.getElementById('confirm-btn');
            const daysRow = document.getElementById('days-row');
            const dayButtons = Array.from(document.querySelectorAll('.day-btn'));
            const slotsSection = document.getElementById('slots-section');
            const slotsGrid = document.getElementById('slots-grid');
            const slotsDayLabel = document.getElementById('slots-day-label');

            const formatDate = (value) => {
                const [year, month, day] = value.split('-').map(Number);
                return new Date(year, month - 1, day).toLocaleDateString('es-AR', {
                    weekday: 'long', day: 'numeric', month: 'long',
                });
            };

            const upperFirst = (text) => text.charAt(0).toUpperCase() + text.slice(1);

            const updateSummary = () => {
                if (dateInput.value && timeInput.value) {
                    summary.textContent = 'Turno seleccionado: ' + upperFirst(formatDate(dateInput.value)) + ' · ' + timeInput.value + ' hs';
                    summary.classList.remove('text-red-600');
                    summary.classList.add('text-stone-700');
                    if (confirmBtn) confirmBtn.disabled = false;
                } else if (dateInput.value) {
                    summary.textContent = 'Elegí un horario para el ' + formatDate(dateInput.value) + '.';
                    summary.classList.remove('text-red-600');
                    summary.classList.add('text-stone-700');
                    if (confirmBtn) confirmBtn.disabled = true;
                } else {
                    summary.textContent = 'Elegí un día y un horario.';
                    if (confirmBtn) confirmBtn.disabled = true;
                }
            };

            const highlightDay = () => {
                dayButtons.forEach((button) => {
                    const active = button.dataset.date === dateInput.value;
                    button.classList.toggle('border-amber-500', active);
                    button.classList.toggle('ring-2', active);
                    button.classList.toggle('ring-amber-500', active);
                    button.classList.toggle('bg-amber-50', active);
                });
            };

            const highlightSlot = () => {
                slotsGrid.querySelectorAll('.slot-btn').forEach((button) => {
                    const active = button.dataset.time === timeInput.value;
                    button.classList.toggle('ring-2', active);
                    button.classList.toggle('ring-amber-500', active);
                    button.classList.toggle('bg-amber-500', active);
                    button.classList.toggle('text-white', active);
                    button.classList.toggle('border-amber-500', active);
                });
            };

            const renderSlots = (date) => {
                slotsGrid.innerHTML = '';
                slotsDayLabel.textContent = upperFirst(formatDate(date));

                slots.forEach((slot) => {
                    const occupied = (taken[date] || []).includes(slot);
                    const past = date === today && slot <= nowTime;

                    const button = document.createElement('button');
                    button.type = 'button';
                    button.dataset.date = date;
                    button.dataset.time = slot;
                    button.textContent = slot;

                    let classes = 'slot-btn rounded-lg border px-2 py-2 text-sm font-medium transition ';
                    if (occupied) {
                        classes += 'cursor-not-allowed border-stone-100 bg-stone-100 text-stone-400 line-through';
                        button.disabled = true;
                        button.title = 'Ocupado';
                    } else if (past) {
                        classes += 'cursor-not-allowed border-stone-100 bg-stone-50 text-stone-300';
                        button.disabled = true;
                    } else {
                        classes += 'border-stone-200 bg-white text-stone-700 hover:border-amber-500 hover:bg-amber-50';
                    }
                    button.className = classes;

                    slotsGrid.appendChild(button);
                });

                slotsSection.classList.remove('hidden');
                highlightSlot();
                updateSummary();
            };

            dayButtons.forEach((button) => {
                button.addEventListener('click', () => {
                    if (dateInput.value !== button.dataset.date) {
                        timeInput.value = '';
                    }
                    dateInput.value = button.dataset.date;
                    highlightDay();
                    renderSlots(dateInput.value);
                });
            });

            slotsGrid.addEventListener('click', (event) => {
                const button = event.target.closest('.slot-btn');
                if (!button || button.disabled) return;

                if (!isAuth) {
                    openRegisterModal();
                    return;
                }

                timeInput.value = button.dataset.time;
                highlightSlot();
                updateSummary();
            });

            // Restaurar selección si vuelve con un error (por ejemplo, horario ocupado)
            if (dateInput.value) {
                highlightDay();
                renderSlots(dateInput.value);
            } else {
                updateSummary();
            }

            document.getElementById('booking-form')?.addEventListener('submit', (event) => {
                if (!dateInput.value || !timeInput.value) {
                    event.preventDefault();
                    summary.textContent = 'Elegí un día y un horario.';
                    summary.classList.remove('text-stone-600');
                    summary.classList.add('text-red-600');
                }
            });
        })();
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Xampp\htdocs\turnero-barber\resources\views/turnero.blade.php ENDPATH**/ ?>