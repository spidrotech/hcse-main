<?php

namespace App\Domain\Product;

enum ProductState: string
{
    case DRAFT = 'draft';
    case PUBLISHED = 'published';
    case INVISIBLE = 'invisible';

    public function label(): string
    {
        return match ($this) {
            self::DRAFT => 'Brouillon',
            self::PUBLISHED => 'Publié',
            self::INVISIBLE => 'Invisible',
        };
    }

    /**
     * @return array<int, string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
