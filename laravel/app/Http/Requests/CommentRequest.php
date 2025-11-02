<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CommentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $project = $this->route('project');
        $task = $this->route('task');
        $currentUser = $this->user();

        $isOwner = $currentUser->id === $project->user_id;

        $isAssignedToTask = $task->users()->where('user_id', $currentUser->id)->exists();

        return $isOwner || $isAssignedToTask;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'content' => 'required|min:1',
        ];
    }
}
