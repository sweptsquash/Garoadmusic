<?php

declare(strict_types=1);

use App\Models\Album;
use App\Models\Project;
use App\Support\SameOriginUrl;
use Inertia\Testing\AssertableInertia;

it('strips unsafe html, embeds, and links from project pages', function (): void {
    $project = Project::query()->create([
        'name' => 'Dangerous Project',
        'description' => '<p>Hi</p><script>alert(1)</script><a href="javascript:alert(1)">click</a><img src="x" onerror="alert(1)">',
        'bandcamp_embed_url' => 'https://bandcamp.com/EmbeddedPlayer/album=1/size=large/bgcol=333333/linkcol=ffffff/transparent=true/',
        'youtube_embed_url' => 'https://www.youtube.com.evil.example/embed/abcdefghijk',
        'soundcloud_embed_url' => 'javascript:alert(1)',
        'links' => [
            ['name' => 'Store', 'url' => 'https://store.example/album'],
            ['name' => '<script>Bad</script>', 'url' => 'javascript:alert(1)'],
            ['name' => 'Phish', 'url' => 'https://user:pass@store.example/secret'],
        ],
    ]);

    $this->get(route('projects.show', $project->slug))
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('projects/show')
            ->where('project.bandcamp_embed_url', 'https://bandcamp.com/EmbeddedPlayer/album=1/size=large/bgcol=333333/linkcol=ffffff/transparent=true/')
            ->where('project.youtube_embed_url', null)
            ->where('project.soundcloud_embed_url', null)
            ->where('project.links', [
                ['name' => 'Store', 'url' => 'https://store.example/album'],
            ])
            ->where('project.description', function (string $description): bool {
                return str_contains($description, 'Hi')
                    && ! str_contains(strtolower($description), 'script')
                    && ! str_contains(strtolower($description), 'onerror')
                    && ! str_contains(strtolower($description), 'javascript:');
            }));
});

it('drops unsafe album urls', function (): void {
    Album::query()->create([
        'name' => 'Bad',
        'url' => 'javascript:alert(1)',
    ]);

    Album::query()->create([
        'name' => 'Good',
        'url' => 'https://album.example/good',
    ]);

    $this->get(route('music'))
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->where('albums.data.0.url', 'https://album.example/good')
            ->where('albums.data.1.url', null));
});

it('caps oversized pagination input', function (): void {
    $this->get('/projects?page=999999')->assertOk();
    $this->get('/projects?page[]=1')->assertOk();
    $this->get('/music?page=-4')->assertOk();
});

it('keeps expired-page redirects on this site', function (string $candidate, string $appUrl, string $expected): void {
    expect(SameOriginUrl::resolve($candidate, $appUrl))->toBe($expected);
})->with([
    'external' => ['https://evil.example/phish', 'http://localhost', 'http://localhost'],
    'host suffix' => ['http://localhost.evil.example/phish', 'http://localhost', 'http://localhost'],
    'scheme mismatch' => ['https://localhost/contact', 'http://localhost', 'http://localhost'],
    'userinfo' => ['http://user:pass@localhost/contact', 'http://localhost', 'http://localhost'],
    'same page' => ['http://localhost/contact', 'http://localhost', 'http://localhost/contact'],
    'same port' => ['http://localhost:8000/contact', 'http://localhost:8000', 'http://localhost:8000/contact'],
    'different port' => ['http://localhost/contact', 'http://localhost:8000', 'http://localhost:8000'],
]);
