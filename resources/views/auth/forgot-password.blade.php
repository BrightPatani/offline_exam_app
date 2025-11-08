{{-- resources/views/auth/forgot-password.blade.php --}}
@extends('layouts.app')

@section('title', 'Forgot Password')

@section('content')
<div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-2xl w-full space-y-6">
        <div>
            <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
                Password Reset Information
            </h2>
            <p class="mt-2 text-center text-sm text-gray-600">
                Offline system - Manual reset required
            </p>
        </div>

        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
            <div class="flex items-start">
                <svg class="w-6 h-6 text-yellow-600 mr-3 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
                <div>
                    <p class="text-sm font-semibold text-yellow-800 mb-1">Offline System Notice</p>
                    <p class="text-sm text-yellow-800">
                        Password reset functionality is not available in this offline system. 
                        Please contact your system administrator to reset your password manually.
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-white shadow-md rounded-lg p-6" x-data="{ activeTab: 'student' }">
            <h3 class="text-lg font-semibold mb-4">Password Reset Options</h3>
            
            <div class="flex border-b mb-6">
                <button 
                    @click="activeTab = 'student'"
                    :class="activeTab === 'student' ? 'border-b-2 border-blue-500 text-blue-600' : 'text-gray-600'"
                    class="px-4 py-2 font-medium focus:outline-none">
                    For Students
                </button>
                <button 
                    @click="activeTab = 'teacher'"
                    :class="activeTab === 'teacher' ? 'border-b-2 border-blue-500 text-blue-600' : 'text-gray-600'"
                    class="px-4 py-2 font-medium focus:outline-none">
                    For Teachers
                </button>
                <button 
                    @click="activeTab = 'admin'"
                    :class="activeTab === 'admin' ? 'border-b-2 border-blue-500 text-blue-600' : 'text-gray-600'"
                    class="px-4 py-2 font-medium focus:outline-none">
                    For Admins
                </button>
            </div>

            <div x-show="activeTab === 'student'">
                <div class="border-l-4 border-blue-500 pl-4 bg-blue-50 p-4 rounded-r">
                    <h4 class="font-semibold text-gray-900 mb-2">Student Password Reset</h4>
                    <p class="text-sm text-gray-700 mb-3">
                        Contact your teacher to reset your password. They can generate a new password for you through the Student Management section.
                    </p>
                    <div class="bg-white p-3 rounded border border-blue-200">
                        <p class="text-xs text-gray-600">
                            <strong>Steps:</strong><br>
                            1. Contact your subject teacher<br>
                            2. Provide your email address<br>
                            3. Teacher will reset and provide new password<br>
                            4. Login and change password immediately
                        </p>
                    </div>
                </div>
            </div>

            <div x-show="activeTab === 'teacher'">
                <div class="border-l-4 border-green-500 pl-4 bg-green-50 p-4 rounded-r">
                    <h4 class="font-semibold text-gray-900 mb-2">Teacher Password Reset</h4>
                    <p class="text-sm text-gray-700 mb-3">
                        Contact the system administrator. They can reset your password via phpMyAdmin or the command line.
                    </p>
                    <div class="bg-white p-3 rounded border border-green-200">
                        <p class="text-xs text-gray-600">
                            <strong>Steps:</strong><br>
                            1. Contact system administrator<br>
                            2. Verify your identity<br>
                            3. Admin will reset password<br>
                            4. Login with new password
                        </p>
                    </div>
                </div>
            </div>

            <div x-show="activeTab === 'admin'">
                <div class="border-l-4 border-purple-500 pl-4 bg-purple-50 p-4 rounded-r">
                    <h4 class="font-semibold text-gray-900 mb-2">Administrator Password Reset</h4>
                    <p class="text-sm text-gray-700 mb-3">
                        Use phpMyAdmin or run the following command via artisan tinker:
                    </p>
                    <div class="bg-gray-900 p-4 rounded overflow-x-auto">
                        <code class="text-xs text-green-400 font-mono">
                            php artisan tinker<br><br>
                            $user = User::where('email', 'your@email.com')->first();<br>
                            $user->password = Hash::make('newpassword123');<br>
                            $user->save();<br>
                            exit
                        </code>
                    </div>
                    <p class="text-xs text-gray-600 mt-3">
                        <strong>Alternative:</strong> Use phpMyAdmin to update the password field directly in the users table.
                    </p>
                </div>
            </div>
        </div>

        <div class="text-center">
            <a href="{{ route('login') }}" 
               class="inline-flex items-center font-medium text-blue-600 hover:text-blue-500">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Back to Login
            </a>
        </div>
    </div>
</div>
@endsection