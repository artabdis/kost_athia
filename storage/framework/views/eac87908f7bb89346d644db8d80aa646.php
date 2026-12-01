<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Masuk — Kost Athia</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;

            input:-webkit-autofill,
            input:-webkit-autofill:hover,
            input:-webkit-autofill:focus,
            textarea:-webkit-autofill,
            textarea:-webkit-autofill:hover,
            textarea:-webkit-autofill:focus,
            select:-webkit-autofill,
            select:-webkit-autofill:hover,
            select:-webkit-autofill:focus {
                background-color: #111827 !important;
                -webkit-text-fill-color: #E5E7EB !important;
                transition: background-color 5000s ease-in-out 0s;
            }
        }
    </style>
    <link rel="stylesheet" href="<?php echo e(asset('css/athia-theme.css')); ?>">
</head>

<body class="min-h-screen bg-cover bg-center flex items-center justify-center"
    style="background-image: url('<?php echo e(asset('images/mandala.png')); ?>');">

    <div class="bg-[#1F2937]/60 backdrop-blur-md border border-white/10 w-full max-w-md p-8 rounded-2xl shadow-2xl">

        <!-- <div class="text-center mb-6">
      <h1 class="text-2xl font-semibold text-[#E5E7EB]">Mandala Perpus</h1>
    </div> -->

        <div class="text-center mb-6">
            <h1 class="text-2xl font-semibold text-[#E5E7EB]">KOST ATHIA</h1>
            <p class="text-gray-400 text-sm">Login untuk melanjutkan</p>
        </div>

        <?php if(session('success')): ?>
            <div class="mb-4 p-3 bg-green-500/20 text-green-400 rounded-lg text-sm">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <!-- ERROR MESSAGE -->
        <?php if(session('error')): ?>
            <div class="mb-4 p-3 bg-red-500/20 text-red-400 rounded-lg text-sm">
                <?php echo e(session('error')); ?>

            </div>
        <?php endif; ?>

        <?php if($errors->any()): ?>
            <div class="mb-4 p-3 bg-red-500/20 text-red-400 rounded-lg text-sm">
                <ul>
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="/login" method="POST" class="space-y-4">
            <?php echo csrf_field(); ?>

            <!-- Email -->
            <div>
                <label class="text-sm text-gray-400">Email</label>
                <input type="email" name="email" required placeholder="Masukkan email" value="<?php echo e(old('email')); ?>"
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
                <input type="password" name="password" required placeholder="Masukkan password"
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

            <!-- Options -->
            <!-- <div class="flex justify-between items-center text-sm">
                <a href="#" class="text-[#49769f] hover:underline">Lupa password?</a>
            </div> -->
            <div>
</div>

            <!-- Button -->
            <button type="submit"
                class="w-full py-3 bg-[#1E3A8A] hover:bg-blue-800 transition rounded-xl text-white font-semibold shadow-lg">
                Login
            </button>

        </form>

        <!-- <p class="text-center text-gray-400 text-sm mt-6">
            Belum punya akun?
            <a href="/register" class="text-[#49769f] hover:underline">daftar</a>
        </p> -->

    </div>

</body>

</html>
<?php /**PATH C:\laragon\www\kost_athia\resources\views/login.blade.php ENDPATH**/ ?>