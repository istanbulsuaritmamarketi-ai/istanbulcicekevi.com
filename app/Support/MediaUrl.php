<?php

namespace App\Support;

class MediaUrl
{
    /** @var array<string, string> */
    protected static array $memo = [];

    public static function clearMemo(): void
    {
        self::$memo = [];
    }

    /**
     * Resolve an image path to an optimized sibling .webp (or -card.webp) when present on disk,
     * falling back seamlessly to the original file so live DB paths remain 100% compatible.
     */
    public static function resolve(?string $path, ?string $variant = null, string $fallback = 'images/logo.png'): string
    {
        $raw = trim((string) $path);
        if ($raw === '') {
            return asset($fallback);
        }

        if (str_starts_with($raw, 'http://') || str_starts_with($raw, 'https://')) {
            return $raw;
        }

        $memoKey = $raw.'|'.($variant ?? '').'|'.$fallback;
        if (isset(self::$memo[$memoKey])) {
            return self::$memo[$memoKey];
        }

        $trimmed = ltrim($raw, '/');
        $candidates = [];

        if (str_starts_with($trimmed, 'storage/')) {
            $candidates[] = $trimmed;
        } elseif (str_starts_with($trimmed, 'images/')) {
            $candidates[] = $trimmed;
        } else {
            $candidates[] = 'images/'.$trimmed;
            $candidates[] = 'storage/'.$trimmed;
        }

        foreach ($candidates as $rel) {
            $ext = strtolower(pathinfo($rel, PATHINFO_EXTENSION));
            $dir = pathinfo($rel, PATHINFO_DIRNAME);
            $stem = pathinfo($rel, PATHINFO_FILENAME);
            $prefix = ($dir && $dir !== '.') ? $dir.'/' : '';

            if ($stem !== '' && in_array($ext, ['png', 'jpg', 'jpeg', 'webp'], true)) {
                $tryFiles = [];
                if ($variant === 'card') {
                    $tryFiles[] = $prefix.$stem.'-card.webp';
                }
                if ($ext !== 'webp') {
                    $tryFiles[] = $prefix.$stem.'.webp';
                }
                $tryFiles[] = $rel;

                foreach ($tryFiles as $tryRel) {
                    $abs = public_path($tryRel);
                    if (is_file($abs)) {
                        $ver = @filemtime($abs);

                        return self::$memo[$memoKey] = asset($tryRel).($ver ? '?v='.$ver : '');
                    }
                }
            } elseif (is_file(public_path($rel))) {
                $ver = @filemtime(public_path($rel));

                return self::$memo[$memoKey] = asset($rel).($ver ? '?v='.$ver : '');
            }
        }

        return self::$memo[$memoKey] = asset($candidates[0]);
    }
}
