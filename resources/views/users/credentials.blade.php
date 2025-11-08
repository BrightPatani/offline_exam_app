{{-- resources/views/users/credentials.blade.php --}}
@extends('layouts.app')

@section('title', 'Student Login Details')

@section('content')
<div class="max-w-2xl mx-auto">
    <h1 class="text-3xl font-bold mb-6">Student Account Created</h1>

    <div class="bg-green-50 border border-green-200 rounded-lg p-6 mb-6">
        <p class="text-green-800 font-medium mb-4">Account created successfully! Please provide these login details to the student:</p>
        
        <div class="bg-white p-6 rounded border-2 border-dashed border-green-300">
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Student Name:</label>
                <p class="text-lg font-semibold">{{ $user->name }}</p>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Email (Username):</label>
                <p class="text-lg font-semibold">{{ $user->email }}</p>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Temporary Password:</label>
                <p class="text-lg font-semibold text-red-600">{{ $password }}</p>
            </div>
        </div>

        <div class="mt-4 p-4 bg-yellow-50 border border-yellow-200 rounded">
            <p class="text-sm text-yellow-800">
                <strong>Important:</strong> Write down or print these credentials immediately. The password will not be shown again. 
                Students should change their password after first login.
            </p>
        </div>
    </div>

    <div class="flex gap-4 no-print">
        <button 
            onclick="window.print()" 
            class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700">
            Print Credentials
        </button>
        <a 
            href="{{ route('teacher.users.create') }}" 
            class="bg-green-600 text-white px-6 py-2 rounded-md hover:bg-green-700">
            Create Another Student
        </a>
        <a 
            href="{{ route('teacher.users.index') }}" 
            class="bg-gray-300 text-gray-700 px-6 py-2 rounded-md hover:bg-gray-400">
            Back to Students
        </a>
    </div>
</div>
@endsection