<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Domain\Media\Services\MediaService;
use App\Domain\Social\Models\SocialLink;
use Illuminate\Database\Seeder;

class SocialLinkSeeder extends Seeder
{
    public function __construct(
        private readonly MediaService $mediaService,
    ) {}

    public function run(): void
    {
        //
    }
}
