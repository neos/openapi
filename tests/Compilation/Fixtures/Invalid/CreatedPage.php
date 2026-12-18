<?php

declare(strict_types=1);

namespace Neos\OpenApi\Tests\Compilation\Fixtures\Invalid;

use Neos\OpenApi\Binding\BuiltinType;
use Neos\OpenApi\Binding\TypeReference;
use Neos\OpenApi\Response\ApiResponseWithHeaders;
use Neos\OpenApi\Response\ResponseHeader;
use Neos\OpenApi\Response\ResponseHeaders;
use Neos\OpenApi\Support\HttpStatusCode;
use Neos\OpenApi\Support\MediaTypeRange;

/**
 * A 201 as HTML that declares `X-Post-Slug` as a plain string, where
 * {@see \Neos\OpenApi\Tests\Compilation\Fixtures\CreatedResponse} declares it as a `PostSlug`.
 */
final readonly class CreatedPage implements ApiResponseWithHeaders
{
    public static function statusCode(): HttpStatusCode
    {
        return HttpStatusCode::fromInteger(201);
    }

    public static function description(): string
    {
        return 'The post was created, as HTML';
    }

    public static function bodyType(): TypeReference
    {
        return TypeReference::builtin(BuiltinType::string);
    }

    public static function contentType(): MediaTypeRange
    {
        return MediaTypeRange::fromString('text/html');
    }

    public static function headerTypes(): ResponseHeaders
    {
        return ResponseHeaders::create(
            ResponseHeader::create('X-Post-Slug', TypeReference::builtin(BuiltinType::string)),
        );
    }

    public function body(): string
    {
        return '<p>Created</p>';
    }

    public function headers(): array
    {
        return ['X-Post-Slug' => 'a-post'];
    }
}
