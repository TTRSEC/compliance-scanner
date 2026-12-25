<?php

namespace App\Http\Requests;

use App\Models\Site;
use App\Rules\SafeUrl;
use Illuminate\Foundation\Http\FormRequest;

/**
 * StartScanRequest validates scan start payload and enforces ownership.
 */
class StartScanRequest extends FormRequest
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
            'url' => ['required', 'url', 'max:255', new SafeUrl()],
        ];
    }
}
