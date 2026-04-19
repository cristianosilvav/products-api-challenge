<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Str;

class ProductSlugService
{
    public function generate(string $name, ?string $preferredSlug = null, ?string $ignoreProductUuid = null): string
    {
        $base = Str::slug($preferredSlug ?: $name);

        if ($base === '') {
            $base = 'product';
        }

        $slug = $base;
        $counter = 1;

        while ($this->slugExists($slug, $ignoreProductUuid)) {
            $slug = $base . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    protected function slugExists(string $slug, ?string $ignoreProductUuid = null): bool
    {
        return Product::query()
            ->where('slug', $slug)
            ->whereNull('deleted_at')
            ->when($ignoreProductUuid, function ($query) use ($ignoreProductUuid) {
                $query->where('uuid', '!=', $ignoreProductUuid);
            })
            ->exists();
    }
}