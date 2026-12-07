<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Enums;

/**
 * Тип медиа продукта.
 */
enum ProductMediaType: string
{
    case PREVIEW = 'preview';
    case IMAGE   = 'image';
    case VIDEO   = 'video';

    /**
     * Заголовок (локализация).
     */
    public function title(): string
    {
        return match ($this) {
            self::PREVIEW => __('enums.media.type.preview'),
            self::IMAGE   => __('enums.media.type.image'),
            self::VIDEO   => __('enums.media.type.video'),
        };
    }

    /**
     * Описание (опционально, если понадобится).
     */
    public function description(): string
    {
        return match ($this) {
            self::PREVIEW => __('enums.media.type.description.preview'),
            self::IMAGE   => __('enums.media.type.description.image'),
            self::VIDEO   => __('enums.media.type.description.video'),
        };
    }

    /**
     * Иконка (если понадобится).
     */
    public function icon(): string
    {
        return match ($this) {
            self::PREVIEW => 'bs.eye',
            self::IMAGE   => 'bs.image',
            self::VIDEO   => 'bs.camera-video',
        };
    }
}
