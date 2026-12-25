<?php

namespace App\Http\Requests;

use App\Rules\SafeUrl;
use Illuminate\Foundation\Http\FormRequest;

/**
 * StoreSiteRequest validates site creation payload.
 */
class StoreSiteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user();
    }

    public function rules(): array
    {
        return [
            'url' => ['required', 'url', 'max:255', new SafeUrl()],
            'name' => ['nullable', 'string', 'max:255'],
        ];
    }
}
