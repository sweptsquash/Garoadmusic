<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\Project;
use App\Support\SafePublicContent;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

/** @mixin Project */
class ProjectResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => SafePublicContent::html($this->description),
            'developer' => $this->developer,
            'publisher' => $this->publisher,
            'release_date' => $this->release_date,
            'bandcamp_embed_url' => SafePublicContent::embedUrl($this->bandcamp_embed_url),
            'soundcloud_embed_url' => SafePublicContent::embedUrl($this->soundcloud_embed_url),
            'youtube_embed_url' => SafePublicContent::embedUrl($this->youtube_embed_url),
            'quote' => $this->quote,
            'quote_author' => $this->quote_author,
            'links' => SafePublicContent::links($this->links),
            'albums' => AlbumResource::collection($this->whenLoaded('albums')),
            'cover' => $this->getImages($this->getFirstMedia('cover')),
            'banner' => $this->getImages($this->getFirstMedia('banner')),
            'logo' => $this->getImages($this->getFirstMedia('logo')),
            'show_logo' => $this->show_logo,
        ];
    }

    private function getImages(?Media $media): array
    {
        if (! $media instanceof Media) {
            return [
                'original' => null,
                'webp' => null,
            ];
        }

        return [
            'original' => $media->getUrl(),
            'webp' => $media->hasGeneratedConversion('webp') ? $media->getUrl('webp') : null,
        ];
    }
}
