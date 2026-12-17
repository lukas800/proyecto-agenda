<?php $__env->startSection('title', 'Ingresar · Administración · Barbería'); ?>

<?php $__env->startSection('header-actions'); ?>
    <a href="<?php echo e(route('turnero')); ?>"
        class="rounded-lg border border-stone-200 bg-white px-4 py-2 text-sm font-semibold text-stone-700 shadow-sm transition hover:bg-stone-50">
        Ver turnero
    </a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="mx-auto max-w-sm">
        <div class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
            <div class="mb-5 text-center">
                <h1 class="text-xl font-bold tracking-tight">Acceso de administración</h1>
                <p class="mt-1 text-sm text-stone-500">Ingresá con tu usuario y contraseña.</p>
            </div>

            <?php if($errors->any()): ?>
                <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700">
                    <?php echo e($errors->first()); ?>

                </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e(route('admin.login.submit')); ?>" class="space-y-4">
                <?php echo csrf_field(); ?>
                <div>
                    <label for="admin-username" class="mb-1 block text-sm font-medium text-stone-700">Usuario</label>
                    <input type="text" id="admin-username" name="username" value="<?php echo e(old('username')); ?>" required autocomplete="username" autofocus
                        class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm outline-none transition focus:border-amber-500 focus:ring-2 focus:ring-amber-200"
                        placeholder="Usuario">
                </div>
                <div>
                    <label for="admin-password" class="mb-1 block text-sm font-medium text-stone-700">Contraseña</label>
                    <input type="password" id="admin-password" name="password" required autocomplete="current-password"
                        class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm outline-none transition focus:border-amber-500 focus:ring-2 focus:ring-amber-200"
                        placeholder="Contraseña">
                </div>
                <button type="submit"
                    class="w-full rounded-lg bg-stone-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-stone-800">
                    Ingresar
                </button>
            </form>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Xampp\htdocs\turnero-barber\resources\views/admin-login.blade.php ENDPATH**/ ?>