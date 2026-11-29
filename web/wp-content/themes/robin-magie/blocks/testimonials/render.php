<?php

$fields = get_fields() ?: [];
$color  = $fields['color'] ?? 'none';
// Garde-fou : un champ cloné peut revenir sous forme de tableau ou de valeur vide.
if (is_array($color)) {
	$color = $color['color'] ?? 'none';
}
$color = in_array($color, ['none', 'primary', 'secondary', 'tertiary', '4'], true) ? $color : 'none';

$rows = static function ($value) {
	return is_array($value) ? array_values($value) : [];
};

$slider  = !empty($fields['slider']);
$eyebrow = trim((string) ($fields['eyebrow'] ?? ''));
$title   = trim((string) ($fields['title'] ?? ''));
$items   = array_values(array_filter($rows($fields['items'] ?? null), static function ($item) {
	return !empty($item['quote']);
}));

$categories = array_values(array_unique(array_filter(array_map(static function ($item) {
	return trim((string) ($item['category'] ?? ''));
}, $items))));

include __DIR__ . '/view.php';
