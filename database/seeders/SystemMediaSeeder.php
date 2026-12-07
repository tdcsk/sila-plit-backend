<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Http\UploadedFile;
use Orchid\Attachment\File;
use Orchid\Attachment\Models\Attachment;

final class SystemMediaSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedFile(
            public_path('profile.png'),
            'profile.png'
        );
    }

    private function seedFile(string $path, string $originalName): void
    {
        if (!file_exists($path)) {
            return;
        }

        if (Attachment::query()
            ->where('group', 'system')
            ->where('original_name', $originalName)
            ->exists()
        ) {
            return;
        }

        $uploaded = new UploadedFile(
            path: $path,
            originalName: $originalName,
            test: true
        );

        $result = (new File($uploaded))
            ->path('system')
            ->load();

        if ($result instanceof Attachment) {
            $result->update(['group' => 'system']);
            return;
        }

        if ($result instanceof \Illuminate\Support\Collection) {
            $result->each(fn (Attachment $a) => $a->update(['group' => 'system']));
        }
    }
}
