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

$archive  = !empty($fields['archive']);
$number   = (int) ($fields['number'] ?? 3) ?: 3;
$category = (int) ($fields['category'] ?? 0);

$query_args = [
	'post_type'           => 'post',
	'post_status'         => 'publish',
	'posts_per_page'      => max(-1, $number),
	'ignore_sticky_posts' => true,
	'no_found_rows'       => true,
	'fields'              => 'ids',
];
if ($category) {
	$query_args['cat'] = $category;
}
$posts    = get_posts($query_args);
$featured = $archive && $posts ? array_shift($posts) : 0;

$post_category = static function ($post_id) {
	$terms = get_the_category($post_id);
	return $terms ? $terms[0]->name : '';
};
$categories = $archive ? array_values(array_unique(array_filter(array_map($post_category, $posts)))) : [];

include __DIR__ . '/view.php';
