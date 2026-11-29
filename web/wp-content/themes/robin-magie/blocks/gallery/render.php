<?php

$fields = get_fields() ?: [];
$color  = $fields['color'] ?? 'none';
// Garde-fou : un champ cloné peut revenir sous forme de tableau ou de valeur vide.
if (is_array($color)) {
	$color = $color['color'] ?? 'none';
}
$color = in_array($color, ['none', 'primary', 'secondary', 'tertiary', '4'], true) ? $color : 'none';

// Lien SCF normalisé : null si vide, sinon url / title / target.
$link = static function ($value) {
	if (!is_array($value) || empty($value['url'])) {
		return null;
	}
	return ['url' => $value['url'], 'title' => $value['title'] ?? '', 'target' => ($value['target'] ?? '') ?: '_self'];
};

$eyebrow     = trim((string) ($fields['eyebrow'] ?? ''));
$title       = trim((string) ($fields['title'] ?? ''));
$header_link = $link($fields['link'] ?? null);

$rows = static function ($value) {
	return is_array($value) ? array_values($value) : [];
};

$slider = !empty($fields['slider']);
$items  = array_values(array_filter($rows($fields['items'] ?? null), static function ($item) {
	return !empty($item['image']);
}));

// Filtres : une entrée par catégorie renseignée, dans l'ordre d'apparition.
$categories = array_values(array_unique(array_filter(array_map(static function ($item) {
	return trim((string) ($item['category'] ?? ''));
}, $items))));

include __DIR__ . '/view.php';
