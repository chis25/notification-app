<?php

namespace App\Http\Requests;

use App\Enums\Channel;
use App\Enums\Priority;
use App\Enums\Type;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SendNotificationsRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'channel' => ['required', Rule::in(Channel::cases())],
            'priority' => [Rule::in(Priority::cases())],
            'text' => 'required|string|max:1000',
            'users_ids' => 'required|array|max:100',
            'users_ids.*' => 'integer',
        ];
    }
}
