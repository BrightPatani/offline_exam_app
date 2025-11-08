{{-- resources/views/users/bulk-credentials.blade.php --}}
@extends('layouts.app')

@section('title', 'Bulk Import Results')

@section('content')
<div class="max-w-4xl mx-auto">
    <h1 class="text-3xl font-bold mb-6">Students Imported Successfully</h1>

    <div class="bg-green-50 border border-green-200 rounded-lg p-6 mb-6">
        <p class="text-green-800 font-medium">
            {{ count($credentials) }} student account(s) created. Print or save these credentials immediately.
        </p>
    </div>

    <div class="bg-white shadow-md rounded-lg p-6">
        <table class="w-full">
            <thead>
                <tr class="border-b-2 border-gray-300">
                    <th class="text-left py-3 px-4">Name</th>
                    <th class="text-left py-3 px-4">Email (Username)</th>
                    <th class="text-left py-3 px-4">Password</th>
                </tr>
            </thead>
            <tbody>
                @foreach($credentials as $cred)
                <tr class="border-b border-gray-200">
                    <td class="py-3 px-4">{{ $cred['name'] }}</td>
                    <td class="py-3 px-4">{{ $cred['email'] }}</td>
                    <td class="py-3 px-4 font-semibold text-red-600">{{ $cred['password'] }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-6 p-4 bg-yellow-50 border border-yellow-200 rounded">
        <p class="text-sm text-yellow-800">
            <strong>Important:</strong> Print these credentials immediately. Passwords will not be shown again. 
            Students should change their passwords after first login.
        </p>
    </div>

    <div class="mt-6 flex gap-4 no-print">
        <button 
            onclick="window.print()" 
            class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700">
            Print All Credentials
        </button>
        <a 
            href="{{ route('teacher.users.bulk-create') }}" 
            class="bg-green-600 text-white px-6 py-2 rounded-md hover:bg-green-700">
            Import More Students
        </a>
        <a 
            href="{{ route('teacher.users.index') }}" 
            class="bg-gray-300 text-gray-700 px-6 py-2 rounded-md hover:bg-gray-400">
            Back to Students
        </a>
    </div>
</div>
@endsection