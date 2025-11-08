{{-- resources/views/auth/verify-email.blade.php --}}
@extends('layouts.app')

@section('title', 'Verify Email')

@section('content')
<div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
        <div>
            <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
                Email Verification
            </h2>
            <p class="mt-2 text-center text-sm text-gray-600">
                Offline system - Auto-verified
            </p>
        </div>

        <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
            <div class="flex items-center mb-4">
                <svg class="w-6 h-6 text-blue-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                </svg>
                <h3 class="text-lg font-semibold text-blue-900">Offline System Notice</h3>
            </div>
            <p class="text-sm text-blue-800">
                Email verification is not available in this offline system. All accounts are automatically verified upon creation.
            </p>
        </div>

        <div class="bg-white shadow-md rounded-lg p-8 text-center">
            <div class="mb-6">
                <svg class="mx-auto h-20 w-20 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <h3 class="text-2xl font-bold text-gray-900 mb-3">Account Ready!</h3>
            <p class="text-gray-600 mb-6">
                Your account is ready to use. No email verification required for offline system.
            </p>
            <a href="{{ route('login') }}" 
               class="inline-block bg-blue-600 text-white px-8 py-3 rounded-md hover:bg-blue-700">
                Proceed to Login
            </a>
        </div>

        <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
            <div class="flex items-start">
                <svg class="w-5 h-5 text-gray-500 mr-2 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <p class="text-sm text-gray-600">
                    <strong>Note:</strong> Since this is an offline system, email functionality is disabled. 
                    All users can access their accounts immediately after creation.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
