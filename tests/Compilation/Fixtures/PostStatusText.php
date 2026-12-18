<?php

declare(strict_types=1);

namespace Neos\OpenApi\Tests\Compilation\Fixtures;

use Neos\OpenApi\Binding\TypeReference;
use Neos\OpenApi\Response\ApiResponse;
use Neos\OpenApi\Support\HttpStatusCode;
use Neos\OpenApi\Support\MediaTypeRange;
use Neos\OpenApi\Tests\Schematic\Fixtures\PostStatus;

/**
 * A body that is not JSON, typed by a string-backed enum: it serializes to a string just like a value object.
 */
final readonly class PostStatusText implements ApiResponse
{
    public static function statusCode(): HttpStatusCode
    {
        return HttpStatusCode::fromInteger(200);
    }

    public static function description(): string
    {
        return 'The status of the post as plain text';
    }

    public static function bodyType(): TypeReference
    {
        return TypeReference::of(PostStatus::class);
    }

    public static function contentType(): MediaTypeRange
    {
        return MediaTypeRange::fromString('text/plain');
    }

    public function body(): PostStatus
    {
        return PostStatus::published;
    }
}
