<?php

declare(strict_types=1);

namespace Neos\OpenApi\Tests\Compilation\Fixtures\Invalid;

use Neos\JsonSchema\IntegerSchema;
use Neos\JsonSchema\ProvidesSchema;
use Neos\JsonSchema\Schema;

/**
 * A schema whose default its own minimum rules out.
 */
final readonly class RejectedDefault implements ProvidesSchema
{
    private function __construct(public int $value) {}

    public static function schema(): Schema
    {
        static $schema = null;
        return $schema ??= IntegerSchema::create(default: -1, minimum: 0);
    }
}
