<?php

namespace App\Statamic;

use Illuminate\Support\Collection;
use Statamic\StaticCaching\Cacher;
use Statamic\StaticCaching\Cachers\NullCacher;
use Statamic\StaticCaching\WarmableUrls as StatamicWarmableUrls;

class WarmableUrls extends StatamicWarmableUrls
{
    protected function discover(): Collection
    {
        // Statamic's URL discovery calls isExcluded(), which NullCacher does not implement.
        if (app(Cacher::class) instanceof NullCacher) {
            return collect();
        }

        return parent::discover();
    }
}
