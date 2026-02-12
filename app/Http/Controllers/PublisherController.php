<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\PublisherRequest;
use App\Http\Resources\PublisherResource;
use App\Services\Publisher\ContentPublisherService;
use Illuminate\Http\JsonResponse;
use InvalidArgumentException;

class PublisherController extends Controller
{
    public function __construct(protected readonly ContentPublisherService $publisherService)
    {
    }

    public function publish(PublisherRequest $request): JsonResponse
    {
        try {
            $result = $this->publisherService->publish(
                $request->validated('content'),
                $request->validated('platform')
            );

            return response()->json(new PublisherResource($result));

        } catch (InvalidArgumentException $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }
}
