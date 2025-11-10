<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Contracts\Validation\Validator;

class AddUserProjectRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $project = $this->route('project');

        return $this->user()->can('update', $project);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::exists('users', 'email'),
            ],
        ];
    }
    public function messages(): array
    {
        return [
            'email.exists' => 'Користувача з таким email не існує.',
        ];
    }
    public function withValidator(Validator $validator)
    {
        $validator->after(function ($validator) {

            $validated = $validator->validated();

            if (!isset($validated['email'])) {
                return;
            }

            $project = $this->route('project');
            $user = User::where('email', $validated['email'])->first();

            if (!$user) {
                return;
            }

            if ($project->user_id === $user->id) {
                $validator->errors()->add(
                    'email',
                    'Користувач є власником проєкту.'
                );
            }

            if ($project->users()->where('user_id', $user->id)->exists()) {
                $validator->errors()->add(
                    'email',
                    'Користувач вже є учасником проєкту.'
                );
            }
        });
    }
}
