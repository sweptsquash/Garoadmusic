<?php

namespace App\Http\Controllers;

use App\Http\Resources\AlbumResource;
use App\Models\Album;
use Inertia\Response;

class MusicController extends Controller
{
    public function __invoke(): Response
    {
        $album = Album::with('media')->orderByDesc('id')->paginate(perPage: 12, page: $this->page());

        return inertia('music', [
            'albums' => AlbumResource::collection($album),
        ]);
    }
}
