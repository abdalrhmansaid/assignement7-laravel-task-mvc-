<?php $__env->startSection('content'); ?>
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">Students</h1>
        <a href="<?php echo e(route('students.create')); ?>" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Add Student</a>
    </div>

    <form action="<?php echo e(route('students.index')); ?>" method="GET" class="bg-white rounded shadow p-4 mb-6 flex flex-col sm:flex-row gap-3">
        <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Search by name..." class="flex-1 border rounded px-3 py-2">
        <select name="course_id" class="border rounded px-3 py-2">
            <option value="">All Courses</option>
            <?php $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($course->id); ?>" <?php echo e((string) request('course_id') === (string) $course->id ? 'selected' : ''); ?>><?php echo e($course->title); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Filter</button>
        <a href="<?php echo e(route('students.index')); ?>" class="px-4 py-2 text-gray-600 hover:underline self-center">Reset</a>
    </form>

    <div class="bg-white rounded shadow overflow-hidden">
        <table class="min-w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2 text-left">Name</th>
                    <th class="px-4 py-2 text-left">Email</th>
                    <th class="px-4 py-2 text-left">Phone</th>
                    <th class="px-4 py-2 text-left">Course</th>
                    <th class="px-4 py-2 text-left">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="border-t">
                        <td class="px-4 py-2"><?php echo e($student->name); ?></td>
                        <td class="px-4 py-2"><?php echo e($student->email); ?></td>
                        <td class="px-4 py-2"><?php echo e($student->phone ?? '—'); ?></td>
                        <td class="px-4 py-2"><?php echo e($student->course?->title ?? '—'); ?></td>
                        <td class="px-4 py-2 flex gap-3">
                            <a href="<?php echo e(route('students.show', $student)); ?>" class="text-indigo-600 hover:underline">View</a>
                            <a href="<?php echo e(route('students.edit', $student)); ?>" class="text-amber-600 hover:underline">Edit</a>
                            <form action="<?php echo e(route('students.destroy', $student)); ?>" method="POST" onsubmit="return confirm('Are you sure you want to delete this student?');">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="text-red-600 hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td class="px-4 py-2" colspan="5">No students found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        <?php echo e($students->links()); ?>

    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Laravel\training-center-laravel\resources\views/students/index.blade.php ENDPATH**/ ?>