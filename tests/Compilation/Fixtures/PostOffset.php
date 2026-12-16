<?php

declare(strict_types=1);

namespace Neos\OpenApi\Tests\Compilation\Fixtures;

use Neos\JsonSchema\IntegerSchema;
use Neos\JsonSchema\ProvidesSchema;
use Neos\JsonSchema\Schema;

final readonly class PostOffset implements ProvidesSchema
{
    private function __construct(public int $value) {}

    public static function schema(): Schema
    {
        static $schema = null;
        return $schema ??= IntegerSchema::create(default: 0, minimum: 0);
    }
}
