<div class="mb-4">
    <label for="name" class="block font-medium mb-1">Name</label>
    <input type="text" name="name" id="name" value="{{ old('name', $student->name ?? '') }}" class="w-full border rounded px-3 py-2">
    @error('name')
        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>

<div class="mb-4">
    <label for="email" class="block font-medium mb-1">Email</label>
    <input type="email" name="email" id="email" value="{{ old('email', $student->email ?? '') }}" class="w-full border rounded px-3 py-2">
    @error('email')
        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>

<div class="mb-4">
    <label for="phone" class="block font-medium mb-1">Phone (optional)</label>
    <input type="text" name="phone" id="phone" value="{{ old('phone', $student->phone ?? '') }}" class="w-full border rounded px-3 py-2">
    @error('phone')
        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>

<div class="mb-4">
    <label for="course_id" class="block font-medium mb-1">Course</label>
    <select name="course_id" id="course_id" class="w-full border rounded px-3 py-2">
        <option value="">Select a course</option>
        @foreach ($courses as $course)
            <option value="{{ $course->id }}" {{ (string) old('course_id', $student->course_id ?? '') === (string) $course->id ? 'selected' : '' }}>{{ $course->title }}</option>
        @endforeach
    </select>
    @error('course_id')
        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>
