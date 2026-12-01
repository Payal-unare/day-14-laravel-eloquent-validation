<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSubtaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'task_id' => 'required|exists:tasks,id',
            'title' => 'required|string|min:3|max:255',
            'description' => 'nullable|string|max:1000',
            'status' => 'required|in:pending,in_progress,completed',
        ];
    }

    public function messages(): array
    {
        return [
            'task_id.required' => 'Please select a parent task.',
            'task_id.exists' => 'The selected task does not exist.',
            'title.required' => 'Subtask title is required.',
            'title.min' => 'Subtask title must contain at least 3 characters.',
            'status.in' => 'Please select a valid status.',
        ];
    }
}