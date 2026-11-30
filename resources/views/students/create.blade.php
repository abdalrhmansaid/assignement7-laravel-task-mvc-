@extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Add Student</h1>

    <div class="bg-white rounded shadow p-6">
        <form action="{{ route('students.store') }}" method="POST">
            @csrf
            @include('students._form')
            <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Save Student</button>
            <a href="{{ route('students.index') }}" class="ml-3 text-gray-600 hover:underline">Cancel</a>
        </form>
    </div>
@endsection
