<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Exam System')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @media print {
            .no-print { display: none !important; }
            body { font-size: 12pt; }
        }
    </style>
</head>
<body class="bg-gray-100">
    @auth
    <nav class="bg-white shadow-lg no-print">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <span class="text-xl font-bold text-gray-800">Exam System</span>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-gray-700">{{ auth()->user()->name }}</span>
                    <span class="px-2 py-1 text-xs font-semibold rounded-full 
                        @if(auth()->user()->role === 'student') bg-blue-100 text-blue-800
                        @elseif(auth()->user()->role === 'teacher') bg-green-100 text-green-800
                        @else bg-purple-100 text-purple-800
                        @endif">
                        {{ ucfirst(auth()->user()->role) }}
                    </span>
                    
                    @if(auth()->user()->isStudent())
                        <a href="{{ route('student.dashboard') }}" class="text-gray-700 hover:text-gray-900">Dashboard</a>
                        <a href="{{ route('student.exams.index') }}" class="text-gray-700 hover:text-gray-900">Exams</a>
                        <a href="{{ route('student.results.index') }}" class="text-gray-700 hover:text-gray-900">My Results</a>
                    @elseif(auth()->user()->isTeacher())
                        <a href="{{ route('teacher.dashboard') }}" class="text-gray-700 hover:text-gray-900">Dashboard</a>
                        <a href="{{ route('teacher.subjects.index') }}" class="text-gray-700 hover:text-gray-900">Subjects</a>
                        <a href="{{ route('teacher.exams.index') }}" class="text-gray-700 hover:text-gray-900">Exams</a>
                        <a href="{{ route('teacher.results.index') }}" class="text-gray-700 hover:text-gray-900">Results</a>
                        <a href="{{ route('teacher.users.index') }}" class="text-gray-700 hover:text-gray-900">Students</a>
                    @endif
                    
                    <a href="{{ route('profile.edit') }}" class="text-gray-700 hover:text-gray-900">Profile</a>
                    
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-red-600 hover:text-red-800">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>
    @endauth

    <main class="{{ auth()->check() ? 'py-6' : '' }}">
        <div class="{{ auth()->check() ? 'max-w-7xl mx-auto px-4 sm:px-6 lg:px-8' : '' }}">
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded no-print">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded no-print">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded no-print">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>
    </main>
</body>
</html>