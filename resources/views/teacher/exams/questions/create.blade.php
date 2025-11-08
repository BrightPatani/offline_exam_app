{{-- resources/views/questions/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Add Questions')

@section('content')
<div class="max-w-5xl mx-auto">
    <h1 class="text-3xl font-bold mb-2">Add Questions to Exam</h1>
    <p class="text-gray-600 mb-6">{{ $exam->title }} - {{ $exam->subject->name }}</p>

    @if($exam->questions->count() > 0)
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
        <p class="text-blue-800">This exam currently has {{ $exam->questions->count() }} question(s).</p>
    </div>
    @endif

    <div class="bg-white shadow-md rounded-lg p-6" x-data="questionForm()">
        <form method="POST" action="{{ route('teacher.questions.store', $exam) }}" enctype="multipart/form-data">
            @csrf

            <template x-for="(question, index) in questions" :key="index">
                <div class="mb-8 p-6 border-2 border-gray-200 rounded-lg">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold" x-text="'Question ' + (index + 1)"></h3>
                        <button 
                            type="button" 
                            @click="removeQuestion(index)"
                            x-show="questions.length > 1"
                            class="text-red-600 hover:text-red-800 text-sm">
                            Remove
                        </button>
                    </div>

                    <div class="mb-4">
                        <label :for="'text_' + index" class="block text-sm font-medium text-gray-700 mb-2">
                            Question Text <span class="text-red-600">*</span>
                        </label>
                        <textarea 
                            :name="'questions[' + index + '][text]'"
                            :id="'text_' + index"
                            x-model="question.text"
                            required
                            rows="3"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <template x-for="optIndex in 4" :key="optIndex">
                            <div>
                                <label :for="'option_' + index + '_' + (optIndex - 1)" class="block text-sm font-medium text-gray-700 mb-2">
                                    Option <span x-text="String.fromCharCode(64 + optIndex)"></span> <span class="text-red-600">*</span>
                                </label>
                                <input 
                                    type="text"
                                    :name="'questions[' + index + '][option_' + (optIndex - 1) + ']'"
                                    :id="'option_' + index + '_' + (optIndex - 1)"
                                    x-model="question.options[optIndex - 1]"
                                    required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                        </template>
                    </div>

                    <div class="mb-4">
                        <label :for="'correct_' + index" class="block text-sm font-medium text-gray-700 mb-2">
                            Correct Answer <span class="text-red-600">*</span>
                        </label>
                        <select 
                            :name="'questions[' + index + '][correct_option]'"
                            :id="'correct_' + index"
                            x-model="question.correct_option"
                            required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Select correct answer</option>
                            <option value="0">Option A</option>
                            <option value="1">Option B</option>
                            <option value="2">Option C</option>
                            <option value="3">Option D</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label :for="'diagram_' + index" class="block text-sm font-medium text-gray-700 mb-2">
                            Diagram (Optional)
                        </label>
                        <input 
                            type="file"
                            :name="'questions[' + index + '][diagram]'"
                            :id="'diagram_' + index"
                            accept="image/png,image/jpeg,image/jpg"
                            @change="previewDiagram($event, index)"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <p class="mt-1 text-sm text-gray-500">PNG, JPG, or JPEG. Max 2MB.</p>
                        
                        <div x-show="question.preview" class="mt-4">
                            <p class="text-sm font-medium text-gray-700 mb-2">Preview:</p>
                            <img :src="question.preview" class="max-w-md border border-gray-300 rounded">
                        </div>
                    </div>
                </div>
            </template>

            <div class="flex gap-4 mb-6">
                <button 
                    type="button" 
                    @click="addQuestion"
                    class="bg-green-600 text-white px-6 py-2 rounded-md hover:bg-green-700">
                    + Add Another Question
                </button>
            </div>

            <div class="border-t pt-6 flex gap-4">
                <button 
                    type="submit" 
                    class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700">
                    Save All Questions
                </button>
                <a 
                    href="{{ route('exams.show', $exam) }}" 
                    class="bg-gray-300 text-gray-700 px-6 py-2 rounded-md hover:bg-gray-400">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    function questionForm() {
        return {
            questions: [
                {
                    text: '',
                    options: ['', '', '', ''],
                    correct_option: '',
                    preview: null
                }
            ],
            
            addQuestion() {
                this.questions.push({
                    text: '',
                    options: ['', '', '', ''],
                    correct_option: '',
                    preview: null
                });
            },
            
            removeQuestion(index) {
                if (this.questions.length > 1) {
                    this.questions.splice(index, 1);
                }
            },
            
            previewDiagram(event, index) {
                const file = event.target.files[0];
                if (file) {
                    if (file.size > 2048000) {
                        alert('File size must be less than 2MB');
                        event.target.value = '';
                        return;
                    }
                    
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        this.questions[index].preview = e.target.result;
                    };
                    reader.readAsDataURL(file);
                }
            }
        }
    }
</script>
@endsection