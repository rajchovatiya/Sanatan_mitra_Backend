<?php

use App\Models\Category;
use App\Models\Poster;
use App\Support\Media;
use Illuminate\Database\Migrations\Migration;

/**
 * Deletes the old posters of the "Mahadev" category (IDs 209–296, 88 posters
 * on 2026-11-30) and their image files, as the owner asked: new Mahadev
 * pictures will be uploaded instead. The category itself stays. Only these
 * IDs are touched, so posters uploaded later are never removed by this.
 * Cannot be undone (files are deleted).
 */
return new class extends Migration
{
    public function up(): void
    {
        $mahadev = Category::query()
            ->where('type', 'poster')
            ->get()
            ->filter(fn (Category $c) => strcasecmp(trim((string) ($c->name['en'] ?? '')), 'Mahadev') === 0)
            ->pluck('id');

        $posters = Poster::query()
            ->whereIn('category_id', $mahadev)
            ->whereBetween('id', [209, 296])
            ->get(['id', 'image_path']);

        foreach ($posters as $poster) {
            $poster->delete();
            try {
                Media::delete($poster->image_path);
            } catch (\Throwable) {
                // A missing file must not stop the deploy.
            }
        }
    }

    public function down(): void
    {
        // Deleted files cannot be brought back.
    }
};
