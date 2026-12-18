<?php

declare(strict_types=1);

namespace Neos\OpenApi\Tests\Compilation\Fixtures\Invalid;

use Neos\OpenApi\Binding\TypeReference;
use Neos\OpenApi\Response\ApiResponse;
use Neos\OpenApi\Support\HttpStatusCode;
use Neos\OpenApi\Support\MediaTypeRange;
use Neos\OpenApi\Tests\Compilation\Fixtures\PostTitle;

/**
 * A second HTML 200 next to {@see \Neos\OpenApi\Tests\Compilation\Fixtures\PostPage} — its charset parameter does
 * not make it a different media type.
 */
final readonly class AnotherPostPage implements ApiResponse
{
    public static function statusCode(): HttpStatusCode
    {
        return HttpStatusCode::fromInteger(200);
    }

    public static function description(): string
    {
        return 'The post as other HTML';
    }

    public static function bodyType(): TypeReference
    {
        return TypeReference::of(PostTitle::class);
    }

    public static function contentType(): MediaTypeRange
    {
        return MediaTypeRange::fromString('text/html; charset=utf-8');
    }

    public function body(): null
    {
        return null;
    }
}
