@extends('layouts.app')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">Courses</h1>
        <a href="{{ route('courses.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Add Course</a>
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
                @forelse ($courses as $course)
                    <tr class="border-t">
                        <td class="px-4 py-2">{{ $course->title }}</td>
                        <td class="px-4 py-2">{{ $course->price }}</td>
                        <td class="px-4 py-2">{{ $course->duration_hours }}</td>
                        <td class="px-4 py-2">{{ $course->students_count }}</td>
                        <td class="px-4 py-2 flex gap-3">
                            <a href="{{ route('courses.show', $course) }}" class="text-indigo-600 hover:underline">View</a>
                            <a href="{{ route('courses.edit', $course) }}" class="text-amber-600 hover:underline">Edit</a>
                            <form action="{{ route('courses.destroy', $course) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this course?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td class="px-4 py-2" colspan="5">No courses yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $courses->links() }}
    </div>
@endsection
