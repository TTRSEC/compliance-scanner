<?php

namespace App\Http\Controllers;

use App\Actions\Documents\GeneratePolicyAction;
use App\Http\Requests\GenerateDocumentRequest;
use App\Models\Site;
use Illuminate\Http\JsonResponse;

/**
 * DocumentController provides policy generation endpoints.
 */
class DocumentController extends Controller
{
    public function generate(GenerateDocumentRequest $request, GeneratePolicyAction $action): JsonResponse
    {
        $data = $request->validated();
        $site = Site::query()->findOrFail($data['site_id']);
        $this->authorize('view', $site);

        $document = $action->execute($site, [
            'website' => $site->url,
            'type' => $data['type'],
        ]);

        return response()->json([
            'data' => $document,
        ]);
    }
}
