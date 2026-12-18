<?php

declare(strict_types=1);

namespace Neos\OpenApi\Tests\Compilation\Fixtures\Invalid;

use Neos\OpenApi\Attributes\Operation;
use Neos\OpenApi\Tests\Compilation\Fixtures\PostTitle;

final class RejectedDefaultApi
{
    #[Operation(path: '/posts', method: 'GET')]
    public function listPosts(RejectedDefault $offset): PostTitle
    {
        return PostTitle::create('A post');
    }
}
