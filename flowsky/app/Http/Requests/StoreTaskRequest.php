<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreTaskRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
{
    return [
        'title' => ['required', 'string', 'max:255'],
        'description' => ['nullable', 'string'],
        'priority' => ['required', 'in:critical,high,medium,low'],
        'due_date' => ['nullable', 'date'],
        'assignees' => ['nullable', 'array'],
        'assignees.*' => ['exists:users,id'],
    ];
}
}
