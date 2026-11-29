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

$boxed = !empty($fields['boxed']);
$items = $rows($fields['items'] ?? null);

// Largeur des colonnes en desktop selon le nombre d'éléments (4 par ligne au maximum).
$col_lg = [1 => 12, 2 => 6, 3 => 4][count($items)] ?? (count($items) % 4 === 0 ? 3 : 4);

include __DIR__ . '/view.php';
