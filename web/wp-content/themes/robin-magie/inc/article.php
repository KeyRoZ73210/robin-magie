<?php
/**
 * Aides du template article (single.php) : sommaire automatique, lien vers une page, articles liés.
 *
 * @package wp-dev
 */

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Ajoute un id à chaque <h2> du contenu et renvoie le sommaire correspondant.
 *
 * @return array{0: string, 1: array<int, array{id: string, title: string}>} Contenu modifié, entrées du sommaire.
 */
function theme_article_toc(string $content): array {
	$toc  = [];
	$used = [];
	$content = preg_replace_callback('/<h2([^>]*)>(.*?)<\/h2>/is', static function ($match) use (&$toc, &$used) {
		$attrs = $match[1];
		$title = trim(wp_strip_all_tags($match[2]));
		if ($title === '') {
			return $match[0];
		}
		if (preg_match('/\sid=("|\')([^"\']+)\1/', $attrs, $id_match)) {
			$id = $id_match[2];
		} else {
			// Deux titres identiques ne doivent pas partager la même ancre
			$base = sanitize_title($title) ?: 'section';
			$id   = $base;
			for ($i = 2; isset($used[$id]); $i++) {
				$id = $base . '-' . $i;
			}
			$attrs .= ' id="' . esc_attr($id) . '"';
		}
		$used[$id] = true;
		$toc[]     = ['id' => $id, 'title' => $title];
		return '<h2' . $attrs . '>' . $match[2] . '</h2>';
	}, $content) ?? $content;

	return [$content, $toc];
}

/** URL d'une page par son slug (repli sur /slug/ si la page n'existe pas). */
function theme_page_url(string $slug): string {
	$page = get_page_by_path($slug);
	return $page ? (string) get_permalink($page) : home_url('/' . $slug . '/');
}

/**
 * Articles liés : même catégorie d'abord, complétés par les plus récents.
 *
 * @return int[] Identifiants des articles.
 */
function theme_related_posts(int $post_id, int $number = 3): array {
	$categories = wp_get_post_categories($post_id);
	$base = [
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => $number,
		'post__not_in'        => [$post_id],
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
		'fields'              => 'ids',
	];
	$ids = $categories ? get_posts($base + ['category__in' => $categories]) : [];
	if (count($ids) < $number) {
		$ids = array_merge($ids, get_posts(array_merge($base, [
			'posts_per_page' => $number - count($ids),
			'post__not_in'   => array_merge([$post_id], $ids),
		])));
	}
	return array_map('intval', $ids);
}
