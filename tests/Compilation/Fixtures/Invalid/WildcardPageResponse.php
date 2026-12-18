<?php

declare(strict_types=1);

namespace Neos\OpenApi\Tests\Compilation\Fixtures\Invalid;

use Neos\OpenApi\Binding\TypeReference;
use Neos\OpenApi\Response\ApiResponse;
use Neos\OpenApi\Support\HttpStatusCode;
use Neos\OpenApi\Support\MediaTypeRange;
use Neos\OpenApi\Tests\Compilation\Fixtures\PostTitle;

/**
 * A response whose content type is a range: no response goes out as `text/*`.
 */
final readonly class WildcardPageResponse implements ApiResponse
{
    public static function statusCode(): HttpStatusCode
    {
        return HttpStatusCode::fromInteger(200);
    }

    public static function description(): string
    {
        return 'Some kind of text';
    }

    public static function bodyType(): TypeReference
    {
        return TypeReference::of(PostTitle::class);
    }

    public static function contentType(): MediaTypeRange
    {
        return MediaTypeRange::fromString('text/*');
    }

    public function body(): null
    {
        return null;
    }
}
