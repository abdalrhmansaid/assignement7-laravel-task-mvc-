<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e(config('app.name', 'Training Center')); ?></title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="bg-gray-100 text-gray-900 min-h-screen">
    <header class="bg-indigo-700 text-white">
        <div class="max-w-6xl mx-auto px-4 py-4 flex items-center justify-between">
            <a href="<?php echo e(route('dashboard')); ?>" class="text-xl font-bold">Training Center</a>
            <nav class="flex gap-6">
                <a href="<?php echo e(route('dashboard')); ?>" class="hover:underline">Dashboard</a>
                <a href="<?php echo e(route('courses.index')); ?>" class="hover:underline">Courses</a>
                <a href="<?php echo e(route('students.index')); ?>" class="hover:underline">Students</a>
            </nav>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-4 py-8">
        <?php if(session('success')): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                <?php echo e(session('error')); ?>

            </div>
        <?php endif; ?>

        <?php echo $__env->yieldContent('content'); ?>
    </main>
</body>
</html>
<?php /**PATH D:\Laravel\training-center-laravel\resources\views/layouts/app.blade.php ENDPATH**/ ?>