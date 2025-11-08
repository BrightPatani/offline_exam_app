{{-- resources/views/admin/dashboard.blade.php --}}
@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="max-w-7xl mx-auto">
    <h1 class="text-3xl font-bold mb-6">Admin Dashboard</h1>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white shadow-md rounded-lg p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Total Teachers</p>
                    <p class="text-3xl font-bold">{{ \App\Models\User::where('role', 'teacher')->count() }}</p>
                </div>
                <div class="bg-blue-100 p-4 rounded-full">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white shadow-md rounded-lg p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Total Students</p>
                    <p class="text-3xl font-bold">{{ \App\Models\User::where('role', 'student')->count() }}</p>
                </div>
                <div class="bg-green-100 p-4 rounded-full">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white shadow-md rounded-lg p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Total Subjects</p>
                    <p class="text-3xl font-bold">{{ \App\Models\Subject::count() }}</p>
                </div>
                <div class="bg-purple-100 p-4 rounded-full">
                    <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white shadow-md rounded-lg p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Total Exams</p>
                    <p class="text-3xl font-bold">{{ \App\Models\Exam::count() }}</p>
                </div>
                <div class="bg-orange-100 p-4 rounded-full">
                    <svg class="w-8 h-8 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white shadow-md rounded-lg p-6">
            <h2 class="text-xl font-bold mb-4">System Overview</h2>
            <div class="space-y-4">
                <div class="flex justify-between items-center p-4 bg-gray-50 rounded">
                    <span class="text-gray-700">Total Exam Submissions</span>
                    <span class="font-bold text-lg">{{ \App\Models\Result::count() }}</span>
                </div>
                <div class="flex justify-between items-center p-4 bg-gray-50 rounded">
                    <span class="text-gray-700">Active Exams</span>
                    <span class="font-bold text-lg">{{ \App\Models\Exam::where('is_active', true)->count() }}</span>
                </div>
                <div class="flex justify-between items-center p-4 bg-gray-50 rounded">
                    <span class="text-gray-700">Total Questions</span>
                    <span class="font-bold text-lg">{{ \App\Models\Question::count() }}</span>
                </div>
                <div class="flex justify-between items-center p-4 bg-gray-50 rounded">
                    <span class="text-gray-700">Questions with Diagrams</span>
                    <span class="font-bold text-lg">{{ \App\Models\Question::whereNotNull('diagram')->count() }}</span>
                </div>
            </div>
        </div>

        <div class="bg-white shadow-md rounded-lg p-6">
            <h2 class="text-xl font-bold mb-4">Quick Actions</h2>
            <div class="space-y-3">
                <a href="{{ route('teacher.subjects.index') }}" 
                   class="block p-4 border border-gray-300 rounded-lg hover:bg-gray-50">
                    <p class="font-semibold">Manage Subjects</p>
                    <p class="text-sm text-gray-600">View and manage all subjects</p>
                </a>
                <a href="{{ route('teacher.exams.index') }}" 
                   class="block p-4 border border-gray-300 rounded-lg hover:bg-gray-50">
                    <p class="font-semibold">Manage Exams</p>
                    <p class="text-sm text-gray-600">View and manage all exams</p>
                </a>
                <a href="{{ route('teacher.users.index') }}" 
                   class="block p-4 border border-gray-300 rounded-lg hover:bg-gray-50">
                    <p class="font-semibold">Manage Students</p>
                    <p class="text-sm text-gray-600">View and manage student accounts</p>
                </a>
                <a href="{{ route('teacher.results.index') }}" 
                   class="block p-4 border border-gray-300 rounded-lg hover:bg-gray-50">
                    <p class="font-semibold">View All Results</p>
                    <p class="text-sm text-gray-600">Check all exam submissions</p>
                </a>
            </div>
        </div>
    </div>

    <div class="mt-6 bg-white shadow-md rounded-lg p-6">
        <h2 class="text-xl font-bold mb-4">Recent Activity</h2>
        <div class="space-y-3">
            @forelse(\App\Models\Result::with(['student', 'exam'])->latest()->take(10)->get() as $result)
            <div class="flex justify-between items-center p-4 border border-gray-200 rounded">
                <div>
                    <p class="font-semibold">{{ $result->student->name }}</p>
                    <p class="text-sm text-gray-600">Completed {{ $result->exam->title }}</p>
                </div>
                <div class="text-right">
                    <p class="text-sm text-gray-500">{{ $result->submitted_at->diffForHumans() }}</p>
                    <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $result->getPercentage() >= 70 ? 'bg-green-100 text-green-800' : ($result->getPercentage() >= 50 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                        {{ $result->getPercentage() }}%
                    </span>
                </div>
            </div>
            @empty
            <p class="text-gray-500 text-center py-4">No recent activity</p>
            @endforelse
        </div>
    </div>
</div>
@endsection