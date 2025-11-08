<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\Result;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentExamController extends Controller
{
    public function index()
    {
        $exams = Exam::where('is_active', true)
            ->with('subject')
            ->withCount('questions')
            ->get();

        $completedExamIds = Result::where('student_id', Auth::id())
            ->pluck('exam_id')
            ->toArray();

        return view('student.exams.index', compact('exams', 'completedExamIds'));
    }

    public function start(Exam $exam)
    {
        // Check if already taken
        $existing = Result::where('student_id', Auth::id())
            ->where('exam_id', $exam->id)
            ->first();

        if ($existing) {
            return redirect()->route('student.exams.index')
                ->with('error', 'You have already taken this exam.');
        }

        // Create result record
        $result = Result::create([
            'student_id' => Auth::id(),
            'exam_id' => $exam->id,
            'answers' => [],
            'score' => 0,
            'total_questions' => $exam->questions()->count(),
            'started_at' => now(),
        ]);

        return redirect()->route('student.exams.take', ['exam' => $exam->id, 'result' => $result->id]);
    }

    public function take(Exam $exam, Result $result)
    {
        // Verify ownership
        if ($result->student_id !== Auth::id() || $result->exam_id !== $exam->id) {
            abort(403);
        }

        if ($result->submitted_at) {
            return redirect()->route('student.results.show', $result);
        }

        $exam->load('questions');

        return view('student.exams.take', compact('exam', 'result'));
    }

    public function submit(Request $request, Exam $exam, Result $result)
    {
        // Verify ownership
        if ($result->student_id !== Auth::id() || $result->exam_id !== $exam->id) {
            abort(403);
        }

        if ($result->submitted_at) {
            return redirect()->route('student.results.show', $result)
                ->with('error', 'Exam already submitted.');
        }

        $request->validate([
            'answers' => 'required|array',
        ]);

        $answers = $request->answers;
        $score = 0;

        $questions = $exam->questions;

        foreach ($questions as $question) {
            $studentAnswer = isset($answers[$question->id]) ? (int)$answers[$question->id] : null;

            if ($studentAnswer !== null && $studentAnswer === $question->correct_option) {
                $score++;
            }
        }

        $result->update([
            'answers' => $answers,
            'score' => $score,
            'submitted_at' => now(),
        ]);

        return redirect()->route('student.results.show', $result)
            ->with('success', 'Exam submitted successfully!');
    }

    public function showResult(Result $result)
    {
        if ($result->student_id !== Auth::id()) {
            abort(403);
        }

        $result->load(['exam.subject']);

        return view('student.results.show', compact('result'));
    }

    public function myResults()
    {
        $results = Result::where('student_id', Auth::id())
            ->with(['exam.subject'])
            ->latest()
            ->get();

        return view('student.results.index', compact('results'));
    }
}
