<?php

// The legacy views contain root-relative routes. Static assets can stay shared.
ob_start(static function (string $body): string {
    foreach (headers_list() as $header) {
        if (stripos($header, 'Content-Type:') !== 0) continue;
        if (stripos($header, 'text/html') === false && stripos($header, 'application/json') === false) return $body;
    }
    return preg_replace_callback(
        '~(["\x27])(\x5c?/)((?:[a-z][a-z0-9_]*\.php|home|register|myInfo)(?=[/?#&"\x27\x5c]))~i',
        static function (array $route): string {
            return $route[1] . $route[2] . ltrim(FOIA_WORLD_PREFIX, '/') . $route[2] . $route[3];
        },
        $body
    );
});

header_register_callback(static function (): void {
    foreach (headers_list() as $header) {
        if (stripos($header, 'Location: /') !== 0) continue;
        $location = substr($header, strlen('Location: '));
        if (strpos($location, '//') === 0 || strpos($location, FOIA_WORLD_PREFIX . '/') === 0) continue;
        header('Location: ' . FOIA_WORLD_PREFIX . $location, true, http_response_code());
    }
});
