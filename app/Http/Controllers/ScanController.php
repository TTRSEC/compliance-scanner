<?php

namespace App\Http\Controllers;

use App\Actions\Sites\ScanSiteAction;
use App\Http\Requests\StartScanRequest;
use App\Models\Scan;
use App\Models\Site;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * ScanController provides a thin HTTP layer for starting scans.
 */
class ScanController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $data = $request->validate([
            'site_id' => 'nullable|integer|exists:sites,id',
            'limit' => 'nullable|integer|min:1|max:100',
        ]);

        $query = Scan::query()
            ->with(['site', 'findings'])
            ->whereHas('site', fn ($q) => $q->where('user_id', $request->user()->id))
            ->latest();

        if (! empty($data['site_id'])) {
            $query->where('site_id', $data['site_id']);
        }

        $limit = $data['limit'] ?? 20;

        return response()->json([
            'data' => $query->limit($limit)->get(),
        ]);
    }

    public function start(StartScanRequest $request, ScanSiteAction $action): JsonResponse
    {
        $data = $request->validated();
        $site = Site::query()->findOrFail($data['site_id']);
        $this->authorize('view', $site);

        $scan = $action->execute($site, $data['url']);

        return response()->json([
            'data' => $scan->load(['site', 'findings']),
        ]);
    }

    public function show(Request $request, Scan $scan): JsonResponse
    {
        $this->authorize('view', $scan);

        return response()->json([
            'data' => $scan->load(['site', 'findings']),
        ]);
    }

    public function findings(Request $request, Scan $scan): JsonResponse
    {
        $this->authorize('view', $scan);

        return response()->json([
            'data' => $scan->findings()->get(),
        ]);
    }
}
