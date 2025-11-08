{{-- resources/views/student/exams/take.blade.php --}}
@extends('layouts.app')

@section('title', 'Taking Exam')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pb-8" x-data="examInterface({{ $exam->duration_minutes }}, {{ $exam->questions->count() }})">
    
    <!-- Exam Header Card -->
    <div class="bg-white shadow-md rounded-lg p-6 mb-6 sticky top-0 z-10">
        <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4 mb-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ $exam->title }}</h1>
                <div class="flex items-center mt-2">
                    <svg class="w-4 h-4 text-gray-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                    <p class="text-sm font-medium text-gray-600">{{ $exam->subject->name }}</p>
                </div>
            </div>
            
            <!-- Timer Display -->
            <div class="bg-gradient-to-br from-blue-50 to-blue-100 border-2 border-blue-200 rounded-lg p-4 text-center min-w-[180px]">
                <div class="flex items-center justify-center mb-1">
                    <svg class="w-5 h-5 mr-2" :class="timeRemaining < 300 ? 'text-red-600' : 'text-blue-600'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <p class="text-xs font-semibold uppercase tracking-wider" :class="timeRemaining < 300 ? 'text-red-600' : 'text-blue-600'">Time Remaining</p>
                </div>
                <div class="text-3xl font-bold tabular-nums" :class="timeRemaining < 300 ? 'text-red-600 animate-pulse' : 'text-blue-600'" x-text="formatTime(timeRemaining)"></div>
            </div>
        </div>

        <!-- Instructions -->
        <div class="bg-blue-50 border-l-4 border-blue-500 rounded-r-lg p-4 mb-4">
            <div class="flex items-start">
                <svg class="w-5 h-5 text-blue-600 mr-3 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <p class="text-sm text-blue-800"><strong class="font-semibold">Instructions:</strong> {{ $exam->instructions ?? 'Answer all questions. Select one option for each question.' }}</p>
            </div>
        </div>

        <!-- Progress Bar -->
        <div class="flex items-center justify-between mb-3 pb-3 border-b border-gray-200">
            <div class="flex items-center">
                <span class="text-sm font-medium text-gray-700">Question</span>
                <span class="mx-2 px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm font-bold" x-text="currentQuestion + 1"></span>
                <span class="text-sm text-gray-600">of {{ $exam->questions->count() }}</span>
            </div>
            <div class="flex items-center">
                <span class="text-sm font-medium text-gray-700 mr-2">Progress:</span>
                <span class="px-3 py-1 rounded-full text-xs font-semibold" :class="answeredCount === {{ $exam->questions->count() }} ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'">
                    <span x-text="answeredCount"></span> / {{ $exam->questions->count() }} answered
                </span>
            </div>
        </div>

        <!-- Visual Progress Bar -->
        <div class="w-full bg-gray-200 rounded-full h-2 overflow-hidden">
            <div class="bg-gradient-to-r from-blue-500 to-blue-600 h-2 rounded-full transition-all duration-300" 
                 :style="`width: ${(answeredCount / {{ $exam->questions->count() }}) * 100}%`"></div>
        </div>
    </div>

    <form method="POST" action="{{ route('student.exams.submit', ['exam' => $exam, 'result' => $result]) }}" x-ref="examForm">
        @csrf

        <!-- Question Cards -->
        @foreach($exam->questions as $index => $question)
        <div x-show="currentQuestion === {{ $index }}" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 transform translate-x-4"
             x-transition:enter-end="opacity-100 transform translate-x-0"
             class="bg-white shadow-md rounded-lg p-6 md:p-8 mb-6">
            
            <!-- Question Header -->
            <div class="mb-6 pb-6 border-b border-gray-200">
                <div class="flex items-center mb-3">
                    <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-bold mr-3">Q{{ $index + 1 }}</span>
                    <h2 class="text-xl font-semibold text-gray-900">Question {{ $index + 1 }}</h2>
                </div>
                <p class="text-lg text-gray-800 leading-relaxed">{{ $question->text }}</p>
            </div>

            <!-- Question Diagram -->
            @if($question->diagram)
            <div class="mb-8 bg-gray-50 p-4 rounded-lg">
                <img src="{{ asset($question->diagram) }}" 
                     alt="Question Diagram" 
                     class="max-w-full h-auto rounded-lg border-2 border-gray-200 shadow-sm mx-auto">
            </div>
            @endif

            <!-- Answer Options -->
            <div class="space-y-3">
                @foreach($question->options as $optIndex => $option)
                <label class="flex items-start p-4 border-2 rounded-lg cursor-pointer transition-all duration-200 hover:bg-blue-50 hover:border-blue-500 group"
                       :class="answers[{{ $question->id }}] == {{ $optIndex }} ? 'border-blue-500 bg-blue-50 ring-2 ring-blue-200' : 'border-gray-300'">
                    <input 
                        type="radio" 
                        name="answers[{{ $question->id }}]" 
                        value="{{ $optIndex }}"
                        @change="updateAnswer({{ $question->id }}, {{ $optIndex }})"
                        :checked="answers[{{ $question->id }}] == {{ $optIndex }}"
                        class="mt-1 h-5 w-5 text-blue-600 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 cursor-pointer">
                    <span class="ml-4 flex-1">
                        <span class="inline-flex items-center justify-center w-7 h-7 rounded-full font-bold text-sm mr-3 transition-colors duration-200"
                              :class="answers[{{ $question->id }}] == {{ $optIndex }} ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 group-hover:bg-blue-100'">
                            {{ chr(65 + $optIndex) }}
                        </span>
                        <span class="text-gray-800">{{ $option }}</span>
                    </span>
                </label>
                @endforeach
            </div>
        </div>
        @endforeach

        <!-- Navigation Controls -->
        <div class="bg-white shadow-md rounded-lg p-6 mb-6">
            <div class="flex justify-between items-center gap-4">
                <button 
                    type="button" 
                    @click="prevQuestion"
                    x-show="currentQuestion > 0"
                    class="bg-gray-300 text-gray-700 px-6 py-3 rounded-md hover:bg-gray-400 transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 font-semibold flex items-center min-h-[44px]">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                    Previous
                </button>

                <button 
                    type="button" 
                    @click="nextQuestion"
                    x-show="currentQuestion < {{ $exam->questions->count() - 1 }}"
                    class="bg-blue-600 text-white px-6 py-3 rounded-md hover:bg-blue-700 transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 font-semibold flex items-center ml-auto min-h-[44px]">
                    Next
                    <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </button>

                <button 
                    type="button"
                    @click="confirmSubmit"
                    x-show="currentQuestion === {{ $exam->questions->count() - 1 }}"
                    class="bg-green-600 text-white px-6 py-3 rounded-md hover:bg-green-700 transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 font-semibold flex items-center ml-auto min-h-[44px]">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Submit Exam
                </button>
            </div>
        </div>

        <!-- Question Navigator -->
        <div class="bg-white shadow-md rounded-lg p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-900">Question Navigator</h3>
                <div class="flex items-center gap-4 text-xs">
                    <div class="flex items-center">
                        <div class="w-6 h-6 bg-green-500 rounded-md mr-2"></div>
                        <span class="text-gray-600">Answered</span>
                    </div>
                    <div class="flex items-center">
                        <div class="w-6 h-6 bg-gray-200 rounded-md mr-2"></div>
                        <span class="text-gray-600">Unanswered</span>
                    </div>
                    <div class="flex items-center">
                        <div class="w-6 h-6 bg-blue-500 rounded-md mr-2 ring-4 ring-blue-300"></div>
                        <span class="text-gray-600">Current</span>
                    </div>
                </div>
            </div>
            <div class="grid grid-cols-5 sm:grid-cols-8 md:grid-cols-10 lg:grid-cols-12 gap-2">
                @foreach($exam->questions as $index => $question)
                <button 
                    type="button"
                    @click="currentQuestion = {{ $index }}"
                    class="aspect-square rounded-md font-semibold text-sm transition-all duration-200 hover:opacity-80 focus:outline-none min-h-[44px] min-w-[44px]"
                    :class="{
                        'bg-green-500 text-white': answers[{{ $question->id }}] !== null && currentQuestion !== {{ $index }},
                        'bg-gray-200 text-gray-700': answers[{{ $question->id }}] === null && currentQuestion !== {{ $index }},
                        'bg-blue-500 text-white ring-4 ring-blue-300': currentQuestion === {{ $index }}
                    }">
                    {{ $index + 1 }}
                </button>
                @endforeach
            </div>
        </div>
    </form>
</div>

<script>
    function examInterface(durationMinutes, totalQuestions) {
        return {
            currentQuestion: 0,
            timeRemaining: durationMinutes * 60,
            answers: {},
            timer: null,

            init() {
                this.startTimer();
                
                // Auto-submit when time runs out
                this.$watch('timeRemaining', value => {
                    if (value <= 0) {
                        this.autoSubmit();
                    }
                });
            },

            startTimer() {
                this.timer = setInterval(() => {
                    if (this.timeRemaining > 0) {
                        this.timeRemaining--;
                    }
                }, 1000);
            },

            formatTime(seconds) {
                const hours = Math.floor(seconds / 3600);
                const mins = Math.floor((seconds % 3600) / 60);
                const secs = seconds % 60;
                
                if (hours > 0) {
                    return `${hours}:${String(mins).padStart(2, '0')}:${String(secs).padStart(2, '0')}`;
                }
                return `${mins}:${String(secs).padStart(2, '0')}`;
            },

            updateAnswer(questionId, optionIndex) {
                this.answers[questionId] = optionIndex;
            },

            get answeredCount() {
                return Object.keys(this.answers).length;
            },

            nextQuestion() {
                if (this.currentQuestion < totalQuestions - 1) {
                    this.currentQuestion++;
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                }
            },

            prevQuestion() {
                if (this.currentQuestion > 0) {
                    this.currentQuestion--;
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                }
            },

            confirmSubmit() {
                const unanswered = totalQuestions - this.answeredCount;
                let message = 'Are you sure you want to submit your exam?';
                
                if (unanswered > 0) {
                    message += `\n\nYou have ${unanswered} unanswered question(s).`;
                }
                
                if (confirm(message)) {
                    clearInterval(this.timer);
                    this.$refs.examForm.submit();
                }
            },

            autoSubmit() {
                clearInterval(this.timer);
                alert('Time is up! Your exam will be submitted automatically.');
                this.$refs.examForm.submit();
            }
        }
    }
</script>
@endsection