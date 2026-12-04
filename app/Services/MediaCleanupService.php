<?php

namespace App\Services;

use App\Models\CaseStudy;
use App\Models\Category;
use App\Models\Crop;
use App\Models\HeroSlide;
use App\Models\MediaAsset;
use App\Models\Post;
use App\Models\Product;
use App\Models\SocialLink;
use App\Models\Sponsor;
use Illuminate\Support\Facades\Storage;

class MediaCleanupService
{
    /**
     * Check if a media asset is still referenced by any non-deleted or trashed records.
     */
    public function isReferenced(MediaAsset $asset): bool
    {
        $id = $asset->id;

        if (Category::withTrashed()->where('image_id', $id)->exists()) {
            return true;
        }

        if (Crop::withTrashed()->where('image_id', $id)->exists()) {
            return true;
        }

        if (Product::withTrashed()->where('primary_image_id', $id)->orWhere('brochure_media_id', $id)->exists()) {
            return true;
        }

        if (Post::withTrashed()->where('featured_image_id', $id)->exists()) {
            return true;
        }

        if (CaseStudy::withTrashed()->where('featured_image_id', $id)->exists()) {
            return true;
        }

        if (HeroSlide::withTrashed()->where('image_id', $id)->exists()) {
            return true;
        }

        if (Sponsor::withTrashed()->where('logo_id', $id)->exists()) {
            return true;
        }

        if (SocialLink::withTrashed()->where('custom_icon_id', $id)->exists()) {
            return true;
        }

        return Product::withTrashed()
            ->whereNotNull('gallery_image_ids')
            ->get(['id', 'gallery_image_ids'])
            ->contains(fn (Product $p): bool => in_array($id, $p->gallery_image_ids ?? [], true));
    }

    /**
     * Permanently delete physical file if no other MediaAsset points to the same path and it is not referenced.
     */
    public function deleteFileIfOrphaned(MediaAsset $asset): void
    {
        if (str_starts_with($asset->path, 'http://') || str_starts_with($asset->path, 'https://') || str_starts_with($asset->path, '/')) {
            return;
        }

        $otherAssetExists = MediaAsset::withTrashed()
            ->where('id', '!=', $asset->id)
            ->where('disk', $asset->disk)
            ->where('path', $asset->path)
            ->exists();

        if ($otherAssetExists) {
            return;
        }

        if (Storage::disk($asset->disk)->exists($asset->path)) {
            Storage::disk($asset->disk)->delete($asset->path);
        }
    }

    /**
     * Clean up media assets that were attached to a permanently destroyed model if no longer referenced anywhere.
     *
     * @param  list<string|null>  $candidateMediaIds
     */
    public function cleanupOrphanedMediaIds(array $candidateMediaIds): void
    {
        $ids = array_values(array_unique(array_filter($candidateMediaIds, fn (?string $id): bool => is_string($id) && $id !== '')));

        if ($ids === []) {
            return;
        }

        $assets = MediaAsset::withTrashed()->whereIn('id', $ids)->get();
        foreach ($assets as $asset) {
            if (! $this->isReferenced($asset) && $asset->trashed()) {
                $this->deleteFileIfOrphaned($asset);
                $asset->forceDelete();
            }
        }
    }
}
