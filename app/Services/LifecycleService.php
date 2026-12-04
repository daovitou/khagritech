<?php

namespace App\Services;

use App\Models\MediaAsset;
use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class LifecycleService
{
    public function __construct(
        private readonly ActivityLogger $logger,
        private readonly MediaCleanupService $mediaCleanup,
    ) {}

    /**
     * Upsert bilingual km/en translations on a parent model.
     *
     * @param  array<string, array<string, mixed>>  $translations
     */
    public function syncTranslations(Model $model, array $translations): void
    {
        if (! method_exists($model, 'translations')) {
            return;
        }

        foreach (['km', 'en'] as $locale) {
            if (! isset($translations[$locale])) {
                continue;
            }

            $model->translations()->updateOrCreate(
                ['locale' => $locale],
                $translations[$locale],
            );
        }
    }

    public function softDelete(Model $model): void
    {
        DB::transaction(function () use ($model): void {
            $model->delete();
            $this->logger->logModel('delete', $model);
        });
    }

    public function restore(Model $model): void
    {
        DB::transaction(function () use ($model): void {
            if (in_array(SoftDeletes::class, class_uses_recursive($model), true) && method_exists($model, 'restore')) {
                $model->restore();
            }
            $this->logger->logModel('restore', $model);
        });
    }

    public function forceDestroy(Model $model): void
    {
        DB::transaction(function () use ($model): void {
            $candidateMediaIds = $this->collectCandidateMediaIds($model);

            if ($model instanceof MediaAsset) {
                if (! $this->mediaCleanup->isReferenced($model)) {
                    $this->mediaCleanup->deleteFileIfOrphaned($model);
                }
            }

            $id = (string) $model->getKey();
            $class = $model::class;
            $model->forceDelete();

            if (! $model instanceof MediaAsset && $candidateMediaIds !== []) {
                $this->mediaCleanup->cleanupOrphanedMediaIds($candidateMediaIds);
            }

            $this->logger->log('destroy', $class, $id);
        });
    }

    /**
     * @param  class-string<Model>  $modelClass
     * @param  list<string>  $ids
     */
    public function bulkSoftDelete(string $modelClass, array $ids): int
    {
        return DB::transaction(function () use ($modelClass, $ids): int {
            $records = $modelClass::query()->whereIn('id', $ids)->get();
            $count = 0;

            foreach ($records as $record) {
                $record->delete();
                $count++;
            }

            $this->logger->log('bulk-delete', $modelClass, null, [
                'ids' => $ids,
                'count' => $count,
            ]);

            return $count;
        });
    }

    /**
     * @param  class-string<Model>  $modelClass
     * @param  list<string>  $ids
     */
    public function bulkForceDestroy(string $modelClass, array $ids): int
    {
        return DB::transaction(function () use ($modelClass, $ids): int {
            /** @var Collection<int, Model> $records */
            $records = in_array(SoftDeletes::class, class_uses_recursive($modelClass), true)
                ? $modelClass::query()->withoutGlobalScope(SoftDeletingScope::class)->whereIn('id', $ids)->get()
                : $modelClass::query()->whereIn('id', $ids)->get();

            $count = 0;
            $candidateMediaIds = [];

            foreach ($records as $record) {
                $candidateMediaIds = array_merge($candidateMediaIds, $this->collectCandidateMediaIds($record));

                if ($record instanceof MediaAsset && ! $this->mediaCleanup->isReferenced($record)) {
                    $this->mediaCleanup->deleteFileIfOrphaned($record);
                }

                $record->forceDelete();
                $count++;
            }

            if ($modelClass !== MediaAsset::class && $candidateMediaIds !== []) {
                $this->mediaCleanup->cleanupOrphanedMediaIds($candidateMediaIds);
            }

            $this->logger->log('bulk-destroy', $modelClass, null, [
                'ids' => $ids,
                'count' => $count,
            ]);

            return $count;
        });
    }

    /**
     * @param  class-string<Model>  $modelClass
     * @param  list<array{id: string, row_no: int}>  $items
     */
    public function reorder(string $modelClass, array $items): void
    {
        DB::transaction(function () use ($modelClass, $items): void {
            foreach ($items as $item) {
                $query = in_array(SoftDeletes::class, class_uses_recursive($modelClass), true)
                    ? $modelClass::query()->withoutGlobalScope(SoftDeletingScope::class)
                    : $modelClass::query();

                $query->where('id', $item['id'])->update(['row_no' => $item['row_no']]);
            }

            $this->logger->log('reorder', $modelClass, null, [
                'items' => $items,
            ]);
        });
    }

    public function storeUploadedMedia(
        UploadedFile $file,
        string $collection,
        ?string $uploadedBy = null,
        ?string $altEn = null,
        ?string $altKm = null,
    ): MediaAsset {
        $path = $file->store('media/'.$collection, 'public');

        $asset = MediaAsset::query()->create([
            'row_no' => 0,
            'disk' => 'public',
            'path' => (string) $path,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType() ?? 'application/octet-stream',
            'size_bytes' => $file->getSize() ?: 0,
            'alt_km' => $altKm,
            'alt_en' => $altEn,
            'collection' => $collection,
            'uploaded_by' => $uploadedBy,
        ]);

        $this->logger->logModel('create', $asset, ['original_name' => $asset->original_name]);

        return $asset;
    }

    /**
     * @return list<string|null>
     */
    private function collectCandidateMediaIds(Model $model): array
    {
        $ids = [];

        foreach (['image_id', 'logo_id', 'custom_icon_id', 'primary_image_id', 'brochure_media_id', 'featured_image_id'] as $attr) {
            $val = $model->getAttribute($attr);
            if (is_string($val)) {
                $ids[] = $val;
            }
        }

        if ($model instanceof Product && is_array($model->gallery_image_ids)) {
            foreach ($model->gallery_image_ids as $galleryId) {
                $ids[] = $galleryId;
            }
        }

        return $ids;
    }
}
