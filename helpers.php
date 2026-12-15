<?php
namespace Dfp40443;

/**
 * Escape HTML output to mitigate XSS.
 */
function esc(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Render a Bootstrap alert box.
 */
function alert(string $text, string $variant = 'danger'): string
{
    $safeVariant = preg_replace('/[^a-z0-9-]/', '', strtolower($variant)) ?: 'danger';
    return '<div class="alert alert-' . esc($safeVariant) . '" role="alert">' . esc($text) . '</div>';
}

/**
 * Load user records from a PHP array file.
 */
function load_users(string $path): array
{
    if (!is_file($path)) {
        throw new \RuntimeException("Missing user store at: {$path}");
    }

    $records = require $path;
    return is_array($records) ? $records : [];
}