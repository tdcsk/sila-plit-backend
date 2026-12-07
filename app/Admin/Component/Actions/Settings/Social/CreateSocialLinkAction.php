<?php

declare(strict_types=1);

namespace App\Admin\Component\Actions\Settings\Social;

use App\Domain\Social\Models\SocialLink;
use App\Domain\Social\Services\SocialLinkService;
use Illuminate\Support\Facades\DB;

final class CreateSocialLinkAction
{
    public function __construct(
        private readonly SocialLinkService $socialService
    ) {}

    public function run(array $data): SocialLink
    {
        $social = DB::transaction(fn () =>
            SocialLink::create($data['social'])
        );

        $this->socialService->clearCache();

        return $social;
    }
}
