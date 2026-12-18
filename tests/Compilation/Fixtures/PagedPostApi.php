<?php

declare(strict_types=1);

namespace Neos\OpenApi\Tests\Compilation\Fixtures;

use Neos\OpenApi\Attributes\Operation;

/**
 * A type whose schema declares a default, once in the query and once in the path.
 */
final class PagedPostApi
{
    #[Operation(path: '/posts', method: 'GET')]
    public function listPosts(PostOffset $offset): PostTitle
    {
        return PostTitle::create('A post');
    }

    #[Operation(path: '/pages/{page}', method: 'GET')]
    public function page(PostOffset $page): PostTitle
    {
        return PostTitle::create('A post');
    }
}
