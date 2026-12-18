<?php

declare(strict_types=1);

namespace Neos\OpenApi\Tests\Compilation\Fixtures\Invalid;

use Neos\OpenApi\Attributes\Operation;
use Neos\OpenApi\Tests\Compilation\Fixtures\CreatedResponse;
use Neos\OpenApi\Tests\Compilation\Fixtures\Post;
use Neos\OpenApi\Tests\Compilation\Fixtures\PostSlug;
use Neos\OpenApi\Tests\Compilation\Fixtures\PostTitle;

final class ConflictingHeadersApi
{
    #[Operation(path: '/drafts', method: 'POST')]
    public function create(): CreatedResponse|CreatedPage
    {
        $slug = PostSlug::create('a-draft');
        return new CreatedResponse(Post::create($slug, PostTitle::create('A draft')), $slug);
    }
}
