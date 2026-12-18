<?php

declare(strict_types=1);

namespace Neos\OpenApi\Tests\Compilation\Fixtures;

use Neos\OpenApi\Attributes\Operation;

final class PageApi
{
    #[Operation(path: '/posts/{slug}/page', method: 'GET')]
    public function page(PostSlug $slug): PostPage
    {
        return new PostPage(PostTitle::create($slug->value));
    }

    /**
     * The same post as JSON or as HTML, both a 200: one entry, with a media type for each.
     */
    #[Operation(path: '/posts/{slug}', method: 'GET')]
    public function post(PostSlug $slug, bool $html = false): Post|PostPage
    {
        $title = PostTitle::create($slug->value);
        return $html ? new PostPage($title) : Post::create($slug, $title);
    }

    #[Operation(path: '/posts/{slug}/status', method: 'GET')]
    public function status(PostSlug $slug): PostStatusText
    {
        return new PostStatusText();
    }
}
