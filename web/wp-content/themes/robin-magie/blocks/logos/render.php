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

$title = trim((string) ($fields['title'] ?? ''));
$items = array_values(array_filter($rows($fields['items'] ?? null), static function ($item) {
	return !empty($item['image']);
}));

include __DIR__ . '/view.php';
