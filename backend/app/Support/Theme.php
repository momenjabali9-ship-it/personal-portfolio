<?php

namespace App\Support;

/** Full class names, so Tailwind finds them when it builds the CSS. */
class Theme
{
    public const ALL = [
        'cyan' => ['label' => 'سماوي', 'icon' => 'text-cyan-400', 'cover' => 'from-cyan-500/25 to-blue-600/10', 'bar' => 'bg-gradient-to-r from-cyan-500 to-blue-500', 'hover' => 'hover:border-cyan-400/40'],
        'blue' => ['label' => 'أزرق', 'icon' => 'text-blue-500', 'cover' => 'from-blue-500/25 to-cyan-500/10', 'bar' => 'bg-gradient-to-r from-blue-500 to-cyan-500', 'hover' => 'hover:border-blue-500/40'],
        'sky' => ['label' => 'أزرق فاتح', 'icon' => 'text-sky-400', 'cover' => 'from-sky-400/25 to-cyan-500/10', 'bar' => 'bg-sky-500', 'hover' => 'hover:border-sky-500/40'],
        'orange' => ['label' => 'برتقالي', 'icon' => 'text-orange-500', 'cover' => 'from-orange-500/25 to-red-500/10', 'bar' => 'bg-orange-500', 'hover' => 'hover:border-orange-500/40'],
        'yellow' => ['label' => 'أصفر', 'icon' => 'text-yellow-400', 'cover' => 'from-yellow-400/25 to-amber-500/10', 'bar' => 'bg-yellow-400', 'hover' => 'hover:border-yellow-400/40'],
        'emerald' => ['label' => 'أخضر', 'icon' => 'text-emerald-400', 'cover' => 'from-emerald-500/25 to-cyan-500/10', 'bar' => 'bg-emerald-500', 'hover' => 'hover:border-emerald-500/40'],
        'violet' => ['label' => 'بنفسجي', 'icon' => 'text-violet-400', 'cover' => 'from-violet-500/25 to-blue-500/10', 'bar' => 'bg-violet-500', 'hover' => 'hover:border-violet-500/40'],
        'rose' => ['label' => 'وردي', 'icon' => 'text-rose-400', 'cover' => 'from-rose-500/25 to-orange-400/10', 'bar' => 'bg-rose-500', 'hover' => 'hover:border-rose-500/40'],
    ];

    public static function get(?string $theme, string $part): string
    {
        return (self::ALL[$theme] ?? self::ALL['cyan'])[$part];
    }

    public static function options(): array
    {
        return array_map(fn ($t) => $t['label'], self::ALL);
    }
}
