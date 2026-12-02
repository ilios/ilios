<?php

declare(strict_types=1);

namespace App\Classes;

use Exception;
use League\Uri\Components\Path;

/**
 * URL utilities.
 */
class UrlUtils
{
    /**
     * Ensures that the given URL does not contain any dot segments.
     * @psalm-taint-escape url_path
     */
    public static function requireSafePath(string $url): string
    {
        $path = parse_url($url, PHP_URL_PATH);
        if (is_null($path)) {
            return $url;
        }
        $parsedPath = Path::new($path);
        if ($parsedPath->toString() !== $parsedPath->withoutDotSegments()->toString()) {
            throw new Exception('URL path must not contain dot segments.');
        }
        return $url;
    }
}
