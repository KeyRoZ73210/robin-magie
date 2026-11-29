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

$title  = trim((string) ($fields['title'] ?? ''));
$text   = trim((string) ($fields['text'] ?? ''));
$button = $link($fields['link'] ?? null);

include __DIR__ . '/view.php';
