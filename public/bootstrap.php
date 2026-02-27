<?php

declare(strict_types=1);

require_once __DIR__ . '/security.php';

const DATA_FILE = __DIR__ . '/../data/site_data.json';

function loadSiteData(): array
{
    if (!file_exists(DATA_FILE)) {
        return ['site' => [], 'products' => []];
    }

    $content = file_get_contents(DATA_FILE);
    if ($content === false || $content === '') {
        return ['site' => [], 'products' => []];
    }

    $data = json_decode($content, true);
    if (!is_array($data)) {
        return ['site' => [], 'products' => []];
    }

    $data['site'] = $data['site'] ?? [];
    $data['products'] = is_array($data['products'] ?? null) ? $data['products'] : [];

    return $data;
}

function saveSiteData(array $data): bool
{
    $encoded = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    if ($encoded === false) {
        return false;
    }

    return file_put_contents(DATA_FILE, $encoded . PHP_EOL) !== false;
}

function esc(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function whatsappLink(string $phone): string
{
    $digits = preg_replace('/\D+/', '', $phone) ?: '';

    return 'https://wa.me/' . $digits;
}

function whatsappLinkWithMessage(string $phone, string $message): string
{
    $digits = preg_replace('/\D+/', '', $phone) ?: '';
    $encoded = urlencode($message);

    return 'https://wa.me/' . $digits . '?text=' . $encoded;
}