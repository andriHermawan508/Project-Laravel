<html>
    <head>
        <title>Login toko andri</title>
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="bg-gray-100 flex items-center justify-center h-screen">
        <div class="bg-white p-6 rounded-2xl shadow-md w-80">
            <h2 class="text-2x1 font-bold mb-4 text-center">Login Toko Andri</h2>

            <form action="<?php echo e(route('login.process')); ?>" method="post">
                    <?php echo csrf_field(); ?> 
                    <label for="email" class="text-sm">Email</label>
                    <input type="email" name="email" class="w-full border p-2 mb-3 rouded-2x1" required>

                    <label for="password" class="text-sm">Password</label>
                    <input type="password" name="password" class="w-full border p-2 mb-3 rouded-2x1" required>

                    <button type="submit" class="bg-blue-500 text-white w-full py-2 rounded-2x1">Login</button>
                </form>
                <?php $__errorArgs = ['login_error'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <p class="text-red-500 text-sm mb-3 text-center"><?php echo e($message); ?></p>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>
    </body>
</html><?php /**PATH C:\xamppp\htdocs\toko_andri\resources\views/login.blade.php ENDPATH**/ ?>