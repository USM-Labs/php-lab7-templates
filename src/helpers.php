<?php

declare(strict_types=1);

/**
 * Escapes text before HTML output in native PHP templates.
 */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

/**
 * Returns a visible label for category keys.
 */
function categoryLabel(string $category): string
{
    $labels = [
        'study' => 'Учеба',
        'work' => 'Работа',
        'life' => 'Жизнь',
        'fun' => 'Забавное',
    ];

    return $labels[$category] ?? $category;
}

/**
 * Returns a visible label for mood keys.
 */
function moodLabel(string $mood): string
{
    $labels = [
        'calm' => 'Спокойное',
        'happy' => 'Радостное',
        'sad' => 'Грустное',
        'chaotic' => 'Хаотичное',
    ];

    return $labels[$mood] ?? $mood;
}

/**
 * Twig filter: returns a small text icon for mood keys.
 */
function moodIcon(string $mood): string
{
    $icons = [
        'calm' => ':)',
        'happy' => ':D',
        'sad' => ':(',
        'chaotic' => ':|',
    ];

    return $icons[$mood] ?? '?';
}
