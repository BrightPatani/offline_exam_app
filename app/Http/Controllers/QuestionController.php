<?php


// app/Http/Controllers/QuestionController.php
namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class QuestionController extends Controller
{
    public function create(Exam $exam)
    {
        $exam->load('questions');
        return view('teacher.exams.questions.create', compact('exam'));
    }

    public function store(Request $request, Exam $exam)
    {
        $request->validate([
            'questions' => 'required|array|min:1',
            'questions.*.text' => 'required|string',
            'questions.*.option_0' => 'required|string',
            'questions.*.option_1' => 'required|string',
            'questions.*.option_2' => 'required|string',
            'questions.*.option_3' => 'required|string',
            'questions.*.correct_option' => 'required|integer|min:0|max:3',
            'questions.*.diagram' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
        ]);

        foreach ($request->questions as $index => $questionData) {
            $diagramPath = null;

            if (isset($questionData['diagram'])) {
                $file = $questionData['diagram'];
                $filename = time() . '_' . $index . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/diagrams'), $filename);
                $diagramPath = 'uploads/diagrams/' . $filename;
            }

            Question::create([
                'exam_id' => $exam->id,
                'text' => $questionData['text'],
                'options' => [
                    $questionData['option_0'],
                    $questionData['option_1'],
                    $questionData['option_2'],
                    $questionData['option_3'],
                ],
                'correct_option' => $questionData['correct_option'],
                'diagram' => $diagramPath,
                'order' => $index,
            ]);
        }

        return redirect()->route('teacher.exams.questions.show', $exam)
            ->with('success', 'Questions added successfully!');
    }

    public function destroy(Question $question)
    {
        if ($question->diagram && file_exists(public_path($question->diagram))) {
            unlink(public_path($question->diagram));
        }

        $question->delete();

        return back()->with('success', 'Question deleted successfully.');
    }
}
