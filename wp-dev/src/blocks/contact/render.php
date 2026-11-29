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

$eyebrow    = trim((string) ($fields['eyebrow'] ?? ''));
$title      = trim((string) ($fields['title'] ?? ''));
$text       = trim((string) ($fields['text'] ?? ''));
// Champs vides dans le bloc : on reprend les coordonnées des options du thème
$phone      = trim((string) (($fields['phone'] ?? '') ?: getThemeOption('phone')));
$email      = sanitize_email((string) (($fields['email'] ?? '') ?: getThemeOption('email')));
$socials    = array_values(array_filter($rows(($fields['socials'] ?? null) ?: getThemeOption('socials')), static function ($item) {
	return !empty($item['url']);
}));
$form_title = trim((string) ($fields['form_title'] ?? ''));
$form_note  = trim((string) ($fields['form_note'] ?? ''));
$form_id    = 'contact-' . ($block['id'] ?? wp_unique_id());

include __DIR__ . '/view.php';
