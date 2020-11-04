<?php

namespace App\Enum;

use \Spatie\Enum\Enum;

/**
 * @method static self SQUARE()
 * @method static self HEADER()
 * @method static self SLIDE()
 * @method static self CARD()
 * @method static self MAP()
 */

final class MediaCategoryEnum extends Enum
{
    protected static function labels(): array
    {
        return [
            'SQUARE' => 'square image',
            'HEADER' => 'header image',
            'SLIDE' => 'slide image',
            'CARD' => 'card image',
            'MAP' => 'map image',
        ];
    }
}