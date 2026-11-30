@extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Dashboard</h1>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-8">
        <div class="bg-white rounded shadow p-6">
            <p class="text-gray-500">Total Courses</p>
            <p class="text-4xl font-bold text-indigo-700">{{ $totalCourses }}</p>
        </div>
        <div class="bg-white rounded shadow p-6">
            <p class="text-gray-500">Total Students</p>
            <p class="text-4xl font-bold text-indigo-700">{{ $totalStudents }}</p>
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
                @forelse ($latestCourses as $course)
                    <tr class="border-t">
                        <td class="px-4 py-2">{{ $course->title }}</td>
                        <td class="px-4 py-2">{{ $course->price }}</td>
                        <td class="px-4 py-2">{{ $course->students_count }}</td>
                    </tr>
                @empty
                    <tr><td class="px-4 py-2" colspan="3">No courses yet.</td></tr>
                @endforelse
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
                @forelse ($latestStudents as $student)
                    <tr class="border-t">
                        <td class="px-4 py-2">{{ $student->name }}</td>
                        <td class="px-4 py-2">{{ $student->email }}</td>
                        <td class="px-4 py-2">{{ $student->course?->title ?? '—' }}</td>
                    </tr>
                @empty
                    <tr><td class="px-4 py-2" colspan="3">No students yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
