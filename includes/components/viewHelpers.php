<?php

if (!function_exists('growumFormatDate')) {
    function growumFormatDate(?string $timestamp): string
    {
        $time = $timestamp !== null ? strtotime($timestamp) : false;

        if ($time === false) {
            return (string) $timestamp;
        }

        return date('M j, Y \a\t g:i A', $time);
    }
}

if (!function_exists('growumAvatar')) {
    /*
        $base is the path back to the project root from the current page
        ('' for root pages, '../' for pages inside a folder).
    */
    function growumAvatar(?string $picture, string $username, string $base, string $size = 'md', string $alt = ''): string
    {
        $classes = 'g-avatar g-avatar--' . $size;

        if (!empty($picture)) {
            return '<img class="' . $classes . '" src="'
                . htmlspecialchars($base . 'uploads/' . $picture, ENT_QUOTES, 'UTF-8')
                . '" alt="' . htmlspecialchars($alt, ENT_QUOTES, 'UTF-8') . '" loading="lazy">';
        }

        $initial = mb_strtoupper(mb_substr($username, 0, 1, 'UTF-8'), 'UTF-8');

        return '<span class="' . $classes . ' g-avatar--initial" aria-hidden="true">'
            . htmlspecialchars($initial, ENT_QUOTES, 'UTF-8') . '</span>';
    }
}
