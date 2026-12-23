<?php

declare(strict_types=1);

namespace Neos\OpenApi\Tests\Compilation\Fixtures\Invalid;

use Neos\OpenApi\Attributes\Operation;
use Neos\OpenApi\Tests\Compilation\Fixtures\PostPage;
use Neos\OpenApi\Tests\Compilation\Fixtures\PostTitle;

final class TwoPagesApi
{
    #[Operation(path: '/page', method: 'GET')]
    public function page(): PostPage|AnotherPostPage
    {
        return new PostPage(PostTitle::create('A post'));
    }
}
