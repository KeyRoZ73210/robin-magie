<?php
/**
 * Typographie française : espace insécable devant ? ! ; : et à l'intérieur des guillemets « ».
 * Évite qu'un « ? » ou un « : » se retrouve seul en début de ligne.
 *
 * @package wp-dev
 */

if (!defined('ABSPATH')) {
	exit;
}

function theme_french_spacing($text) {
	if (!is_string($text) || $text === '' || strpbrk($text, '?!:;«»') === false) {
		return $text;
	}
	// Les scripts et styles intégrés ne doivent pas être modifiés
	if (stripos($text, '<script') !== false || stripos($text, '<style') !== false) {
		return $text;
	}

	$thin = "\u{202F}";
	$nbsp = "\u{00A0}";
	// Seul le texte est traité : balises et attributs (URL, styles) restent intacts
	$parts = preg_split('/(<[^>]*>)/', $text, -1, PREG_SPLIT_DELIM_CAPTURE);
	foreach ($parts as $i => $part) {
		if ($part === '' || $part[0] === '<') {
			continue;
		}
		$part = preg_replace('/(?: |&nbsp;|\x{00A0}|\x{202F})+([?!;»])/u', $thin . '$1', $part);
		$part = preg_replace('/(?: |&nbsp;|\x{00A0}|\x{202F})+:/u', $nbsp . ':', $part);
		$part = preg_replace('/«(?: |&nbsp;|\x{00A0}|\x{202F})+/u', '«' . $thin, $part);
		$parts[$i] = $part;
	}
	return implode('', $parts);
}

foreach (['the_content', 'the_excerpt', 'get_the_excerpt'] as $hook) {
	add_filter($hook, 'theme_french_spacing', 20);
}

// Titres : seulement sur le site (les champs de titre de l'admin gardent le texte saisi)
add_filter('the_title', static function ($title) {
	return is_admin() ? $title : theme_french_spacing($title);
}, 20);

// Champs SCF texte, zone de texte et éditeur visuel
foreach (['text', 'textarea', 'wysiwyg'] as $type) {
	add_filter('acf/format_value/type=' . $type, 'theme_french_spacing', 20);
}
