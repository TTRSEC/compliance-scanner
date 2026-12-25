<?php

namespace App\Providers;

use App\Models\Finding;
use App\Models\GeneratedDocument;
use App\Models\Scan;
use App\Models\Site;
use App\Policies\FindingPolicy;
use App\Policies\GeneratedDocumentPolicy;
use App\Policies\ScanPolicy;
use App\Policies\SitePolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

/**
 * AuthServiceProvider registers model policies.
 */
class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Site::class => SitePolicy::class,
        Scan::class => ScanPolicy::class,
        Finding::class => FindingPolicy::class,
        GeneratedDocument::class => GeneratedDocumentPolicy::class,
    ];
}
