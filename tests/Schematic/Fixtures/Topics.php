<?php

declare(strict_types=1);

namespace Neos\OpenApi\Tests\Schematic\Fixtures;

use Neos\JsonSchema\ProvidesSchema;
use Neos\JsonSchema\Schema;
use Neos\JsonSchema\StringSchema;
use Neos\JsonSchema\Validation\ValidationFailedException;

/**
 * A comma-separated list of topics, where a topic prefixed with "!" is excluded. The schema says it is a non-empty
 * string; that every entry names a topic after its "!" is a rule only the constructor enforces.
 */
final readonly class Topics implements ProvidesSchema
{
    private function __construct(public string $value)
    {
        foreach (explode(',', $value) as $topic) {
            if (ltrim($topic, '!') === '') {
                throw ValidationFailedException::because(sprintf('"%s" names no topic', $topic));
            }
        }
    }

    public static function schema(): Schema
    {
        static $schema = null;
        return $schema ??= StringSchema::create(minLength: 1);
    }
}
