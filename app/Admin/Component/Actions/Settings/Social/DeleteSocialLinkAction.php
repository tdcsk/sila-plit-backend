<?php

declare(strict_types=1);

namespace App\Admin\Component\Actions\Settings\Social;

use App\Domain\Social\Models\SocialLink;

final class DeleteSocialLinkAction
{
    public function run(SocialLink $social): void
    {
        $social->delete();
    }
}
