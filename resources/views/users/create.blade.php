{{-- resources/views/users/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Create Student Account')

@section('content')
<div class="max-w-2xl mx-auto">
    <h1 class="text-3xl font-bold mb-6">Create Student Account</h1>

    <div class="bg-white shadow-md rounded-lg p-6">
        <form method="POST" action="{{ route('teacher.users.store') }}">
            @csrf

            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Student Name</label>
                <input 
                    type="text" 
                    id="name" 
                    name="name" 
                    value="{{ old('name') }}"
                    required
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="mb-6">
                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    value="{{ old('email') }}"
                    required
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                <p class="mt-1 text-sm text-gray-500">This will be used as the student's login username</p>
            </div>

            <div class="flex gap-4">
                <button 
                    type="submit" 
                    class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700">
                    Create Student
                </button>
                <a 
                    href="{{ route('teacher.users.index') }}" 
                    class="bg-gray-300 text-gray-700 px-6 py-2 rounded-md hover:bg-gray-400">
                    Cancel
                </a>
            </div>
        </form>

        <div class="mt-8 pt-6 border-t">
            <p class="text-sm text-gray-600 mb-2">Need to create multiple students?</p>
            <a 
                href="{{ route('teacher.users.bulk-create') }}" 
                class="text-blue-600 hover:text-blue-800 font-medium">
                Use Bulk Import (CSV)
            </a>
        </div>
    </div>
</div>
@endsection