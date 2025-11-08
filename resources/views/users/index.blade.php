{{-- resources/views/users/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Manage Students')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">Manage Students</h1>
        <div class="flex gap-4">
            <a href="{{ route('teacher.users.create') }}" 
               class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700">
                Add Student
            </a>
            <a href="{{ route('teacher.users.bulk-create') }}" 
               class="bg-green-600 text-white px-6 py-2 rounded-md hover:bg-green-700">
                Bulk Import
            </a>
        </div>
    </div>

    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Exams Taken</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Joined</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($students as $student)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 font-medium">{{ $student->name }}</td>
                    <td class="px-6 py-4">{{ $student->email }}</td>
                    <td class="px-6 py-4">{{ $student->results->count() }}</td>
                    <td class="px-6 py-4">{{ $student->created_at->format('M d, Y') }}</td>
                    <td class="px-6 py-4">
                        <form method="POST" action="{{ route('teacher.users.destroy', $student) }}" 
                              onsubmit="return confirm('Are you sure you want to delete this student?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                        No students found. Create your first student account.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection