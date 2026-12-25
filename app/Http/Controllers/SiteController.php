<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSiteRequest;
use App\Models\Site;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * SiteController manages CRUD for sites (limited to owner).
 */
class SiteController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $sites = Site::query()
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return response()->json([
            'data' => $sites,
        ]);
    }

    public function store(StoreSiteRequest $request): JsonResponse
    {
        $this->authorize('create', Site::class);

        $data = $request->validated();

        $site = Site::create([
            'user_id' => $request->user()->id,
            'url' => $data['url'],
            'name' => $data['name'] ?? null,
        ]);

        return response()->json([
            'data' => $site,
        ], 201);
    }
}
