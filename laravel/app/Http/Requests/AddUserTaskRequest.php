<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AddUserTaskRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $task = $this->route('task');
        $project = $this->route('project');

        return [
            'user_id' => [
                'required',
                'integer',

                Rule::exists('users', 'id'),

                // 2. Кастомна логіка
                function ($attribute, $value, $fail) use ($project, $task) {

                    if ($value == $project->user_id) {
                        $fail('Ви не можете додати власника проєкту (він вже має повний доступ).');
                        return;
                    }
                    if (!$project->users()->where('user_id', $value)->exists()) {
                        $fail('Ви можете додавати до завдання тільки тих користувачів, які є учасниками проєкту.');
                        return;
                    }
                    if ($task->users()->where('user_id', $value)->exists()) {
                        $fail('Цей користувач вже прикріплений до даного завдання.');
                        return;
                    }
                }
            ]
        ];
    }
    public function messages(): array
    {
        return [
            'user_id.required' => 'Будь ласка, виберіть користувача.',
            'user_id.exists'   => 'Обраний користувач не існує в системі.',
        ];
    }
}
