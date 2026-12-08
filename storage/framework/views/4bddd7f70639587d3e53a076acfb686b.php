<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Daftar — Kost Athia</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;

            input:-webkit-autofill,
            input:-webkit-autofill:hover,
            input:-webkit-autofill:focus,
            input:-webkit-autofill:active {
                -webkit-box-shadow: 0 0 0 1000px #111827 inset !important;
                -webkit-text-fill-color: #E5E7EB !important;
                caret-color: #E5E7EB;
                border: 1px solid #374151;
                transition: background-color 9999s ease-in-out 0s;
            }

            input::selection {
                background: #1E3A8A;
                color: #E5E7EB;
            }

            input:focus {
                background-color: #111827 !important;
                color: #E5E7EB !important;
            }
        }
    </style>
    <link rel="stylesheet" href="<?php echo e(asset('css/athia-theme.css')); ?>">
</head>

<body class="bg-[#111827] flex items-center justify-center min-h-screen">

    <!-- Card -->
    <div class="bg-[#1F2937] w-full max-w-md p-8 rounded-2xl shadow-2xl">

        <!-- Logo -->
        <div class="text-center mb-6">
            <h1 class="text-2xl font-semibold text-[#E5E7EB]"> Kost Athia</h1>
        </div>

        <!-- Title -->
        <div class="text-center mb-6">
            <h2 class="text-xl font-semibold text-[#E5E7EB]">Buat Akun</h2>
        </div>

        <!-- SUCCESS MESSAGE -->
        <?php if(session('success')): ?>
            <div class="mb-4 p-3 bg-green-500/20 text-green-400 rounded-lg text-sm">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <?php if($selectedRoom ?? false): ?>
            <div class="mb-4 p-3 bg-blue-500/20 text-blue-200 rounded-lg text-sm">
                Kamar yang dipilih:
                <strong><?php echo e($selectedRoom->kode_kamar); ?> — <?php echo e($selectedRoom->nama); ?></strong>
                (Rp <?php echo e(number_format($selectedRoom->harga, 0, ',', '.')); ?> per bulan)
            </div>
        <?php endif; ?>

        <!-- Form -->
        <form method="POST" action="/register" class="space-y-4">
            <!-- CSRF (Laravel) -->
            <?php echo csrf_field(); ?>

            <!-- Name -->
            <div>
                <label class="text-sm text-gray-400">Nama</label>
                <input type="text" name="name" placeholder="Masukkan nama" required value="<?php echo e(old('name')); ?>"
                    class="w-full mt-1 px-4 py-3 bg-[#111827] border border-gray-700 rounded-xl text-[#E5E7EB] focus:outline-none focus:ring-2 focus:ring-[#1E3A8A]">
                <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="text-red-400 text-xs"><?php echo e($message); ?></span>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <!-- Email -->
            <div>
                <label class="text-sm text-gray-400">Email</label>
                <input type="text" name="email" placeholder="Masukkan email" required value="<?php echo e(old('email')); ?>"
                    class="w-full mt-1 px-4 py-3 bg-[#111827] border border-gray-700 rounded-xl text-[#E5E7EB] focus:outline-none focus:ring-2 focus:ring-[#1E3A8A]">
                <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="text-red-400 text-xs"><?php echo e($message); ?></span>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <!-- Password -->
            <div>
                <label class="text-sm text-gray-400">Password</label>
                <input type="password" name="password" placeholder="Masukkan password" required
                    class="w-full mt-1 px-4 py-3 bg-[#111827] border border-gray-700 rounded-xl text-[#E5E7EB] focus:outline-none focus:ring-2 focus:ring-[#1E3A8A]">
                <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="text-red-400 text-xs"><?php echo e($message); ?></span>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <!-- Confirm Password -->
            <div>
                <label class="text-sm text-gray-400">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" placeholder="Ulangi password" required
                    class="w-full mt-1 px-4 py-3 bg-[#111827] border border-gray-700 rounded-xl text-[#E5E7EB] focus:outline-none focus:ring-2 focus:ring-[#1E3A8A]">
            </div>

            <!-- Button -->
            <button
                class="w-full py-3 bg-[#1E3A8A] hover:bg-blue-800 transition rounded-xl text-white font-semibold shadow-lg">
                Register
            </button>
        </form>

        <!-- Footer -->
        <p class="text-center text-gray-400 text-sm mt-6">
            Sudah punya akun?
            <a href="/login" class="text-[#1E3A8A] hover:underline">Login</a>
        </p>

    </div>

</body>

</html>
<?php /**PATH C:\laragon\www\kost_athia\resources\views/register.blade.php ENDPATH**/ ?>