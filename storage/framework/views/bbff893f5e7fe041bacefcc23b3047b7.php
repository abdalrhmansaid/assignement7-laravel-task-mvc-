<?php $__env->startSection('content'); ?>
    <h1 class="text-2xl font-bold mb-6">Dashboard</h1>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-8">
        <div class="bg-white rounded shadow p-6">
            <p class="text-gray-500">Total Courses</p>
            <p class="text-4xl font-bold text-indigo-700"><?php echo e($totalCourses); ?></p>
        </div>
        <div class="bg-white rounded shadow p-6">
            <p class="text-gray-500">Total Students</p>
            <p class="text-4xl font-bold text-indigo-700"><?php echo e($totalStudents); ?></p>
        </div>
    </div>

    <h2 class="text-xl font-semibold mb-3">Latest Courses</h2>
    <div class="bg-white rounded shadow overflow-hidden mb-8">
        <table class="min-w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2 text-left">Title</th>
                    <th class="px-4 py-2 text-left">Price</th>
                    <th class="px-4 py-2 text-left">Students</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $latestCourses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="border-t">
                        <td class="px-4 py-2"><?php echo e($course->title); ?></td>
                        <td class="px-4 py-2"><?php echo e($course->price); ?></td>
                        <td class="px-4 py-2"><?php echo e($course->students_count); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td class="px-4 py-2" colspan="3">No courses yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <h2 class="text-xl font-semibold mb-3">Latest Students</h2>
    <div class="bg-white rounded shadow overflow-hidden">
        <table class="min-w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2 text-left">Name</th>
                    <th class="px-4 py-2 text-left">Email</th>
                    <th class="px-4 py-2 text-left">Course</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $latestStudents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="border-t">
                        <td class="px-4 py-2"><?php echo e($student->name); ?></td>
                        <td class="px-4 py-2"><?php echo e($student->email); ?></td>
                        <td class="px-4 py-2"><?php echo e($student->course?->title ?? '—'); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td class="px-4 py-2" colspan="3">No students yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Laravel\training-center-laravel\resources\views/dashboard/index.blade.php ENDPATH**/ ?>