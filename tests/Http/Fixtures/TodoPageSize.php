<?php

declare(strict_types=1);

namespace Neos\OpenApi\Tests\Http\Fixtures;

use Neos\JsonSchema\IntegerSchema;
use Neos\JsonSchema\ProvidesSchema;
use Neos\JsonSchema\Schema;

final readonly class TodoPageSize implements ProvidesSchema
{
    private function __construct(
        public int $value,
    ) {}

    public static function schema(): Schema
    {
        static $schema = null;
        return $schema ??= IntegerSchema::create(default: 10, minimum: 1, maximum: 50);
    }
}
