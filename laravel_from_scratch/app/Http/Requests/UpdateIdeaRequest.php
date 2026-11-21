<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\IdeaStatus;

class UpdateIdeaRequest extends FormRequest
{
    // Seperate error bag so step validation errors don't open the edit form
    protected $errorBag = 'editIdea';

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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => ['required', Rule::in(IdeaStatus::values())],
            'image' => 'nullable|image|max:5120',
            'remove_image' => 'nullable|boolean',
            'links' => 'nullable|array',
            'links.*' => 'nullable|url|max:255'
        ];
    }
}
