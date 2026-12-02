<?php

namespace App\Laravel\Enums;

enum Category: string
{
    case Culture = 'Culture';
    case Design = 'Design';
    case Cities = 'Cities';
    case Food = 'Food';
    case Essays = 'Essays';
    case Books = 'Books';
    case Architecture = 'Architecture';
    case History = 'History';
    case Travel = 'Travel';
    case Music = 'Music';
    case Film = 'Film';
    case Technology = 'Technology';
    case Opinion = 'Opinion';
    case Interview = 'Interview';
    case Other = 'Other';

    public function label(): string
    {
        return strtoupper($this->value);
    }

    public static function values(): array
    {
        return array_map(fn(self $category) => $category->value, self::cases());
    }

    public function icon(): string
    {
        return match ($this) {
            self::Culture => 'bi-palette',
            self::Design => 'bi-pen',
            self::Cities => 'bi-buildings',
            self::Food => 'bi-cup-hot',
            self::Essays => 'bi-journal-text',
            self::Books => 'bi-book',
            self::Architecture => 'bi-bank',
            self::History => 'bi-hourglass-split',
            self::Travel => 'bi-airplane',
            self::Music => 'bi-music-note',
            self::Film => 'bi-camera-reels',
            self::Technology => 'bi-cpu',
            self::Opinion => 'bi-chat-square-quote',
            self::Interview => 'bi-mic',
            self::Other => 'bi-three-dots',
        };
    }
}
