<?php

namespace App\Models\Concerns;

use App\Models\SlugRedirect;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

trait RecordsSlugRedirects
{
    abstract public function publicRoutePath(string $slug): string;

    protected static function bootRecordsSlugRedirects(): void
    {
        static::updating(function (Model $model): void {
            if (! $model->isDirty('slug')) {
                return;
            }

            $oldSlug = (string) $model->getOriginal('slug');
            $newSlug = (string) $model->getAttribute('slug');

            if ($oldSlug === '' || $newSlug === '' || $oldSlug === $newSlug) {
                return;
            }

            $oldPath = $model->publicRoutePath($oldSlug);
            $newPath = $model->publicRoutePath($newSlug);

            DB::transaction(function () use ($model, $oldSlug, $newSlug, $oldPath, $newPath): void {
                SlugRedirect::query()->where('old_path', $newPath)->delete();

                SlugRedirect::query()
                    ->where('redirectable_type', $model->getMorphClass())
                    ->where('redirectable_id', $model->getKey())
                    ->where('new_path', $oldPath)
                    ->update([
                        'new_slug' => $newSlug,
                        'new_path' => $newPath,
                    ]);

                SlugRedirect::query()->updateOrCreate(
                    ['old_path' => $oldPath],
                    [
                        'redirectable_type' => $model->getMorphClass(),
                        'redirectable_id' => $model->getKey(),
                        'old_slug' => $oldSlug,
                        'new_slug' => $newSlug,
                        'new_path' => $newPath,
                        'status_code' => 301,
                    ],
                );
            });
        });

        static::deleted(function (Model $model): void {
            SlugRedirect::query()
                ->where('redirectable_type', $model->getMorphClass())
                ->where('redirectable_id', $model->getKey())
                ->delete();
        });
    }
}
