<?php
// app/Http/Controllers/ExamController.php
namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\Subject;
use Illuminate\Http\Request;

class ExamController extends Controller
{
    public function index()
    {
        $exams = Exam::with('subject')->latest()->get();
        return view('exams.index', compact('exams'));
    }

    public function create()
    {
        $subjects = Subject::all();
        return view('exams.create', compact('subjects'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'title' => 'required|string|max:255',
            'instructions' => 'nullable|string',
            'duration_minutes' => 'required|integer|min:1',
            'total_marks' => 'required|integer|min:1',
        ]);

        $exam = Exam::create($request->all());

        return redirect()->route('teacher.questions.create', ['exam' => $exam->id])
            ->with('success', 'Exam created! Now add questions.');
    }

    public function show(Exam $exam)
    {
        $exam->load('questions', 'subject');
        return view('exams.show', compact('exam'));
    }

    public function edit(Exam $exam)
    {
        $subjects = Subject::all();
        return view('exams.edit', compact('exam', 'subjects'));
    }

    public function update(Request $request, Exam $exam)
    {
        $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'title' => 'required|string|max:255',
            'instructions' => 'nullable|string',
            'duration_minutes' => 'required|integer|min:1',
            'total_marks' => 'required|integer|min:1',
            'is_active' => 'boolean',
        ]);

        $exam->update($request->all());

        return redirect()->route('teacher.exams.show', $exam)
            ->with('success', 'Exam updated successfully.');
    }

    public function destroy(Exam $exam)
    {
        $exam->delete();
        return redirect()->route('teacher.exams.index')
            ->with('success', 'Exam deleted successfully.');
    }
}