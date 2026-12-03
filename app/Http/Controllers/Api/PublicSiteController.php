<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Legal\LegalInformation;
use App\Services\Registries\RegistryAccessGuide;
use Illuminate\Http\JsonResponse;

/**
 * Public facts for the website, available without signing in: the registries studies come
 * from and the details the legal documents are built from.
 */
final class PublicSiteController extends Controller
{
    public function registries(RegistryAccessGuide $guide): JsonResponse
    {
        return response()->json(['data' => $guide->publicSources()]);
    }

    public function legal(LegalInformation $legal): JsonResponse
    {
        return response()->json(['data' => $legal->toArray()]);
    }
}
