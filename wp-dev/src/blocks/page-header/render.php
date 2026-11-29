<?php

$fields = get_fields() ?: [];
$color  = $fields['color'] ?? 'none';
// Garde-fou : un champ cloné peut revenir sous forme de tableau ou de valeur vide.
if (is_array($color)) {
	$color = $color['color'] ?? 'none';
}
$color = in_array($color, ['none', 'primary', 'secondary', 'tertiary', '4'], true) ? $color : 'none';

$eyebrow = trim((string) ($fields['eyebrow'] ?? ''));
$title   = trim((string) ($fields['title'] ?? ''));
$text    = trim((string) ($fields['text'] ?? ''));

include __DIR__ . '/view.php';
