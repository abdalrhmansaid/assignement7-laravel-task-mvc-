<?php $__env->startSection('content'); ?>
    <h1 class="text-2xl font-bold mb-6">Edit Student</h1>

    <div class="bg-white rounded shadow p-6">
        <form action="<?php echo e(route('students.update', $student)); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            <?php echo $__env->make('students._form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Update Student</button>
            <a href="<?php echo e(route('students.index')); ?>" class="ml-3 text-gray-600 hover:underline">Cancel</a>
        </form>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Laravel\training-center-laravel\resources\views/students/edit.blade.php ENDPATH**/ ?>