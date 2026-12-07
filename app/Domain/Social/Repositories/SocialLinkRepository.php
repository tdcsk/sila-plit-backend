<?php

declare(strict_types=1);

namespace App\Domain\Social\Repositories;

use App\Domain\Social\Models\SocialLink;
use Illuminate\Support\Collection;

class SocialLinkRepository
{
    /**
     * Получить все социальные сети в порядке sort_order, id.
     *
     * @return Collection<int, AuthProvider>
     */
    public function getActiveOrdered(): Collection
    {
        return SocialLink::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }
}
