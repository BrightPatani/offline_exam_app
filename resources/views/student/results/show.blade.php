{{-- resources/views/student/results/show.blade.php --}}
@extends('layouts.app')

@section('title', 'Exam Result')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Page Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Your Exam Result</h1>
        <p class="mt-2 text-sm text-gray-600">Review your performance and feedback below</p>
    </div>

    <!-- Main Result Card -->
    <div class="bg-white shadow-md rounded-lg p-8 mb-6">
        <!-- Exam Title Section -->
        <div class="text-center mb-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-3">{{ $result->exam->title }}</h2>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800">
                {{ $result->exam->subject->name }}
            </span>
        </div>

        <!-- Score Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <!-- Score Card -->
            <div class="bg-gradient-blue-500 text-white shadow-xl rounded-lg p-6 text-center transform hover:scale-105 transition-transform duration-200">
                <div class="flex flex-col items-center">
                    <svg class="w-12 h-12 mb-3 opacity-90 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <p class="text-md  font-medium mb-2 text-blue-600 opacity-90">Score Achieved:</p>
                    <p class="text-4xl text-green-600 font-bold">{{ $result->score }}/{{ $result->total_questions }}</p>
                </div>
            </div>

            <!-- Percentage Card -->
            <div class="bg-gradient-green-500 text-white shadow-xl rounded-lg p-6 text-center transform hover:scale-105 transition-transform duration-200">
                <div class="flex flex-col items-center">
                    <svg class="w-12 h-12 mb-3 opacity-90 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                    </svg>
                    <p class="text-sm font-medium mb-2 text-blue-600 opacity-90">Percentage</p>
                    <p class="text-4xl font-bold text-green-600">{{ $result->getPercentage() }}%</p>
                    <p class="text-lg opacity-90 text-green-600 font-bold">
                        @php
                            $pct = $result->getPercentage();
                            if($pct >= 70) echo 'Excellent';
                            elseif($pct >= 60) echo 'Good';
                            elseif($pct >= 50) echo 'Average';
                            elseif($pct >= 40) echo 'Pass';
                            else echo 'Needs Improvement';
                        @endphp
                    </p>
                </div>
            </div>
        </div>

        <!-- Performance Badge -->
        <div class="flex justify-center mb-8">
            @php
                $pct = $result->getPercentage();
                if($pct >= 70) {
                    $badge = 'bg-green-100 text-green-800 border-green-200';
                    $icon = 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z';
                    $label = '🎉 Outstanding Performance!';
                } elseif($pct >= 60) {
                    $badge = 'bg-blue-100 text-blue-800 border-blue-200';
                    $icon = 'M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5';
                    $label = '👍 Great Job!';
                } elseif($pct >= 50) {
                    $badge = 'bg-yellow-100 text-yellow-800 border-yellow-200';
                    $icon = 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z';
                    $label = '✓ Good Effort!';
                } else {
                    $badge = 'bg-orange-100 text-orange-800 border-orange-200';
                    $icon = 'M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z';
                    $label = '💪 Keep Practicing!';
                }
            @endphp
            <div class="inline-flex items-center px-6 py-3 rounded-full border-2 {{ $badge }} font-semibold">
                <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $icon }}" />
                </svg>
                {{ $label }}
            </div>
        </div>

        <!-- Exam Details -->
        <div class="border-t border-gray-200 pt-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Exam Details</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Started Time -->
                <div class="flex items-start space-x-3">
                    <div class="bg-blue-100 p-3 rounded-lg flex-shrink-0">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-700">Started</p>
                        @if($result->started_at)
                            <p class="text-base text-gray-900 font-semibold">{{ $result->started_at->format('M d, Y') }}</p>
                            <p class="text-sm text-gray-600">{{ $result->started_at->format('h:i A') }}</p>
                        @else
                            <p class="text-base text-gray-900 font-semibold">N/A</p>
                            <p class="text-sm text-gray-600">Not started</p>
                        @endif
                    </div>
                </div>

                <!-- Completed Time -->
                <div class="flex items-start space-x-3">
                    <div class="bg-green-100 p-3 rounded-lg flex-shrink-0">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-700">Completed</p>
                        @if($result->submitted_at)
                            <p class="text-base text-gray-900 font-semibold">{{ $result->submitted_at->format('M d, Y') }}</p>
                            <p class="text-sm text-gray-600">{{ $result->submitted_at->format('h:i A') }}</p>
                        @else
                            <p class="text-base text-gray-900 font-semibold">In Progress</p>
                            <p class="text-sm text-gray-600">Not submitted</p>
                        @endif
                    </div>
                </div>

                <!-- Duration -->
                <div class="flex items-start space-x-3">
                    <div class="bg-purple-100 p-3 rounded-lg flex-shrink-0">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-700">Time Taken</p>
                        <p class="text-base text-gray-900 font-semibold">
                            @if($result->started_at && $result->submitted_at)
                                {{ $result->started_at->diffForHumans($result->submitted_at, true) }}
                            @elseif($result->started_at && !$result->submitted_at)
                                {{ $result->started_at->diffForHumans(now(), true) }}
                            @else
                                N/A
                            @endif
                        </p>
                        <p class="text-sm text-gray-600">of {{ $result->exam->duration_minutes }} min allowed</p>
                    </div>
                </div>

                <!-- Questions -->
                <div class="flex items-start space-x-3">
                    <div class="bg-orange-100 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-700">Questions</p>
                        <p class="text-base text-gray-900 font-semibold">{{ $result->total_questions }} Total</p>
                        <p class="text-sm text-gray-600">
                            {{ $result->score }} Correct, {{ $result->total_questions - $result->score }} Incorrect
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Teacher's Feedback (if exists) -->
        @if(isset($result->feedback) && $result->feedback)
        <div class="mt-8 border-t border-gray-200 pt-6">
            <div class="bg-blue-50 border-l-4 border-blue-500 px-6 py-4 rounded-r-lg">
                <div class="flex items-start">
                    <svg class="w-6 h-6 text-blue-600 mr-3 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" />
                    </svg>
                    <div>
                        <h3 class="font-semibold text-blue-900 mb-2">Teacher's Feedback</h3>
                        <p class="text-blue-800">{{ $result->feedback }}</p>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>

    <!-- Action Buttons -->
    <div class="flex flex-col sm:flex-row gap-4 no-print">
        <a href="{{ route('student.results.index') }}" 
           class="flex-1 inline-flex justify-center items-center bg-blue-600 text-white px-6 py-3 rounded-md hover:bg-blue-700 transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 font-medium">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
            </svg>
            View All Results
        </a>
        <a href="{{ route('student.exams.index') }}" 
           class="flex-1 inline-flex justify-center items-center bg-gray-300 text-gray-700 px-6 py-3 rounded-md hover:bg-gray-400 transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 font-medium">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            Back to Exams
        </a>
    </div>

    <!-- Print Button (Optional) -->
    <div class="mt-4 text-center no-print">
        <button onclick="window.print()" 
                class="inline-flex items-center text-gray-600 hover:text-gray-900 text-sm font-medium transition-colors duration-200">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
            </svg>
            Print Result
        </button>
    </div>
</div>

@push('styles')
<style>
    @media print {
        .no-print {
            display: none !important;
        }
        body {
            font-size: 12pt;
            background: white;
        }
        .shadow-md, .shadow-xl {
            box-shadow: none !important;
        }
    }
</style>
@endpush
@endsection