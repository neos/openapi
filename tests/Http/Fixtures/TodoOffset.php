<?php

declare(strict_types=1);

namespace Neos\OpenApi\Tests\Http\Fixtures;

use Neos\JsonSchema\IntegerSchema;
use Neos\JsonSchema\ProvidesSchema;
use Neos\JsonSchema\Schema;

/**
 * A type whose schema says what it is when absent, so an argument of it needs no default of its own.
 */
final readonly class TodoOffset implements ProvidesSchema
{
    private function __construct(
        public int $value,
    ) {}

    public static function schema(): Schema
    {
        static $schema = null;
        return $schema ??= IntegerSchema::create(default: 0, minimum: 0);
    }
}
