<?php

namespace App\Support;

/** Panelden girilen adrese istek atılmadan önce, iç ağa veya sunucunun kendisine gitmediğini denetler. */
final class DisAdres
{
    public static function guvenli(string $adres): bool
    {
        $sunucu = trim((string) parse_url($adres, PHP_URL_HOST), '[]');
        if ($sunucu === '' || ! in_array(strtolower((string) parse_url($adres, PHP_URL_SCHEME)), ['http', 'https'], true)) {
            return false;
        }

        $ipler = filter_var($sunucu, FILTER_VALIDATE_IP) ? [$sunucu] : (gethostbynamel($sunucu) ?: []);
        foreach ($ipler as $ip) {
            if (! filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                return false;
            }
        }

        return $ipler !== [];
    }
}
