<?php

declare(strict_types=1);

namespace App\Admin\Component\Actions\Settings\Social;

use App\Domain\Social\Models\SocialLink;
use App\Domain\Social\Services\SocialLinkService;
use Illuminate\Support\Facades\DB;

final class UpdateSocialLinkAction
{
    public function __construct(
        private readonly SocialLinkService $socialService
    ) {}

    public function run(SocialLink $social, array $data): void
    {
        $social = DB::transaction(fn () =>
            $social->update($data['social'])
        );

        $this->socialService->clearCache();
    }
}
