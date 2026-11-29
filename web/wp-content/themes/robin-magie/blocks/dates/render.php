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

// Les dates se saisissent une seule fois (menu « Dates de spectacle », inc/dates.php)
// et alimentent tous les blocs « Dates » du site.
$timezone = wp_timezone();
$rows     = getThemeOption('shows');
$rows     = is_array($rows) ? $rows : [];
$shows    = [];

foreach ($rows as $row) {
	if (!is_array($row)) {
		continue;
	}

	$date = DateTimeImmutable::createFromFormat('!Ymd', (string) ($row['date'] ?? ''), $timezone);
	if (!$date) {
		continue;
	}

	$iso = $date->format('Y-m-d');
	// Un seul spectacle par jour : la première ligne saisie l'emporte.
	if (isset($shows[$iso])) {
		continue;
	}

	$link = trim((string) ($row['link'] ?? ''));

	$shows[$iso] = [
		'iso'   => $iso,
		'label' => wp_date('l j F Y', $date->getTimestamp(), $timezone),
		'title' => trim((string) ($row['title'] ?? '')),
		'time'  => trim((string) ($row['time'] ?? '')),
		'price' => trim((string) ($row['price'] ?? '')),
		'text'  => trim((string) ($row['text'] ?? '')),
		// Lien provisoire : un simple dièse, Robin mettra la billetterie plus tard.
		'link'  => $link !== '' ? $link : '#',
	];
}

ksort($shows);

include __DIR__ . '/view.php';
