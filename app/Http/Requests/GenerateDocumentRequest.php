<?php

namespace App\Http\Requests;

use App\Models\Site;
use Illuminate\Foundation\Http\FormRequest;

/**
 * GenerateDocumentRequest validates document generation payload.
 */
class GenerateDocumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        if (! $user) {
            return false;
        }

        $siteId = (int) $this->input('site_id');

        return Site::query()
            ->where('id', $siteId)
            ->where('user_id', $user->id)
            ->exists();
    }

    public function rules(): array
    {
        return [
            'site_id' => ['required', 'integer', 'exists:sites,id'],
            'type' => ['required', 'in:kvkk,gizlilik,cerez'],
        ];
    }
}
