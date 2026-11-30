<div class="mb-4">
    <label for="title" class="block font-medium mb-1">Title</label>
    <input type="text" name="title" id="title" value="{{ old('title', $course->title ?? '') }}" class="w-full border rounded px-3 py-2">
    @error('title')
        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>

<div class="mb-4">
    <label for="description" class="block font-medium mb-1">Description</label>
    <textarea name="description" id="description" rows="4" class="w-full border rounded px-3 py-2">{{ old('description', $course->description ?? '') }}</textarea>
    @error('description')
        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>

<div class="mb-4">
    <label for="price" class="block font-medium mb-1">Price</label>
    <input type="number" step="0.01" min="0" name="price" id="price" value="{{ old('price', $course->price ?? '') }}" class="w-full border rounded px-3 py-2">
    @error('price')
        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>

<div class="mb-4">
    <label for="duration_hours" class="block font-medium mb-1">Duration (hours)</label>
    <input type="number" min="1" name="duration_hours" id="duration_hours" value="{{ old('duration_hours', $course->duration_hours ?? '') }}" class="w-full border rounded px-3 py-2">
    @error('duration_hours')
        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>
