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

$reverse   = !empty($fields['reverse']);
$image     = (int) ($fields['image'] ?? 0);
$eyebrow   = trim((string) ($fields['eyebrow'] ?? ''));
$title     = trim((string) ($fields['title'] ?? ''));
$title_tag = ($fields['title_tag'] ?? 'h2') === 'h1' ? 'h1' : 'h2';
$text      = (string) ($fields['text'] ?? '');
$cta       = $link($fields['link'] ?? null);

include __DIR__ . '/view.php';
