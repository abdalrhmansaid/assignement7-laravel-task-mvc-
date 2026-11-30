<?php $__env->startSection('content'); ?>
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">Courses</h1>
        <a href="<?php echo e(route('courses.create')); ?>" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Add Course</a>
    </div>

    <div class="bg-white rounded shadow overflow-hidden">
        <table class="min-w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2 text-left">Title</th>
                    <th class="px-4 py-2 text-left">Price</th>
                    <th class="px-4 py-2 text-left">Duration (hours)</th>
                    <th class="px-4 py-2 text-left">Students</th>
                    <th class="px-4 py-2 text-left">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="border-t">
                        <td class="px-4 py-2"><?php echo e($course->title); ?></td>
                        <td class="px-4 py-2"><?php echo e($course->price); ?></td>
                        <td class="px-4 py-2"><?php echo e($course->duration_hours); ?></td>
                        <td class="px-4 py-2"><?php echo e($course->students_count); ?></td>
                        <td class="px-4 py-2 flex gap-3">
                            <a href="<?php echo e(route('courses.show', $course)); ?>" class="text-indigo-600 hover:underline">View</a>
                            <a href="<?php echo e(route('courses.edit', $course)); ?>" class="text-amber-600 hover:underline">Edit</a>
                            <form action="<?php echo e(route('courses.destroy', $course)); ?>" method="POST" onsubmit="return confirm('Are you sure you want to delete this course?');">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="text-red-600 hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td class="px-4 py-2" colspan="5">No courses yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        <?php echo e($courses->links()); ?>

    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Laravel\training-center-laravel\resources\views/courses/index.blade.php ENDPATH**/ ?>