<?php
/**
 * Page « Dates de spectacle » (SCF) : les dates se saisissent une seule fois ici,
 * et tous les blocs « Dates » du site (accueil, prestations…) affichent la même liste.
 * Les champs sont déclarés en PHP pour être versionnés dans Git.
 * Lecture dans les templates : getThemeOption('shows').
 *
 * @package wp-dev
 */

if (!defined('ABSPATH')) {
	exit;
}

add_action('acf/init', function () {
	if (!function_exists('acf_add_options_page')) {
		return;
	}

	acf_add_options_page([
		'page_title' => 'Dates de spectacle',
		'menu_title' => 'Dates de spectacle',
		'menu_slug'  => 'show-dates',
		'capability' => 'edit_others_posts',
		'icon_url'   => 'dashicons-calendar-alt',
		'position'   => 3,
		'redirect'   => false,
	]);
});

add_action('acf/include_fields', function () {
	if (!function_exists('acf_add_local_field_group')) {
		return;
	}

	acf_add_local_field_group([
		'key'    => 'group_show_dates',
		'title'  => 'Dates de spectacle',
		'style'  => 'seamless',
		'fields' => [
			[
				'key'          => 'field_shows',
				'name'         => 'shows',
				'label'        => 'Spectacles',
				'type'         => 'repeater',
				'instructions' => 'Un seul spectacle par jour. Chaque date apparaît avec un rond bleu dans le calendrier du site.',
				'layout'       => 'block',
				'collapsed'    => 'field_shows_title',
				'button_label' => 'Ajouter un spectacle',
				'sub_fields'   => [
					[
						'key'            => 'field_shows_date',
						'name'           => 'date',
						'label'          => 'Date',
						'type'           => 'date_picker',
						'required'       => 1,
						'display_format' => 'd/m/Y',
						'return_format'  => 'Ymd',
						'first_day'      => 1,
						'wrapper'        => ['width' => '25'],
					],
					[
						'key'      => 'field_shows_title',
						'name'     => 'title',
						'label'    => 'Titre du spectacle',
						'type'     => 'text',
						'required' => 1,
						'wrapper'  => ['width' => '45'],
					],
					[
						'key'         => 'field_shows_time',
						'name'        => 'time',
						'label'       => 'Heure',
						'type'        => 'text',
						'placeholder' => '20h30',
						'wrapper'     => ['width' => '15'],
					],
					[
						'key'         => 'field_shows_price',
						'name'        => 'price',
						'label'       => 'Prix',
						'type'        => 'text',
						'placeholder' => '15 €',
						'wrapper'     => ['width' => '15'],
					],
					[
						'key'          => 'field_shows_text',
						'name'         => 'text',
						'label'        => 'Courte description',
						'type'         => 'textarea',
						'rows'         => 3,
						'maxlength'    => 400,
						'new_lines'    => '',
						'instructions' => 'Deux ou trois phrases.',
					],
					[
						'key'          => 'field_shows_link',
						'name'         => 'link',
						'label'        => 'Lien de réservation',
						'type'         => 'url',
						'placeholder'  => 'https://…',
						'instructions' => 'Lien de la billetterie. Laissé vide, le bouton « Réserver » renvoie en haut de la page (#).',
					],
				],
			],
		],
		'location' => [[['param' => 'options_page', 'operator' => '==', 'value' => 'show-dates']]],
	]);
});

// Un seul spectacle par jour : on refuse l'enregistrement si une date est saisie deux fois.
add_filter('acf/validate_value/key=field_shows_date', function ($valid, $value) {
	if ($valid !== true || !$value) {
		return $valid;
	}

	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- le nonce est vérifié par SCF avant la validation.
	$rows  = isset($_POST['acf']['field_shows']) && is_array($_POST['acf']['field_shows']) ? wp_unslash($_POST['acf']['field_shows']) : [];
	$count = 0;

	foreach ($rows as $row) {
		if (is_array($row) && (string) ($row['field_shows_date'] ?? '') === (string) $value) {
			$count++;
		}
	}

	return $count > 1 ? 'Un seul spectacle par jour : cette date est déjà utilisée.' : $valid;
}, 10, 2);

// TEMPORAIRE : remplit des dates fictives au premier chargement de l'admin (si la liste est vide).
// À supprimer avant la mise en production (ce bloc + l'option « robin_shows_demo_seeded »).
add_action('admin_init', function () {
	if (!function_exists('update_field') || get_option('robin_shows_demo_seeded')) {
		return;
	}

	if (!empty(get_field('field_shows', 'option', false))) {
		update_option('robin_shows_demo_seeded', 1);
		return;
	}

	$demo = [
		[ 5, 'Spectacle de mentalisme', '20h30', '15 €', 'Une soirée pour douter, rire et se laisser surprendre. Exemple de texte.'],
		[12, 'Close-up au marché de Noël', '17h00', 'Gratuit', 'De la magie à quelques centimètres des visiteurs. Exemple de texte.'],
		[19, 'Soirée magie en famille', '18h00', '10 €', 'Un spectacle pour tous les âges, avec participation du public. Exemple de texte.'],
		[33, 'Vœux de la commune', '19h00', 'Gratuit', 'Un format court et convivial pour ouvrir l’année. Exemple de texte.'],
		[47, 'Spectacle de mentalisme', '20h30', '15 €', 'Une soirée pour douter, rire et se laisser surprendre. Exemple de texte.'],
	];

	$rows = [];
	foreach ($demo as [$days, $title, $time, $price, $text]) {
		$rows[] = [
			'field_shows_date'  => wp_date('Ymd', strtotime("+{$days} days")),
			'field_shows_title' => $title,
			'field_shows_time'  => $time,
			'field_shows_price' => $price,
			'field_shows_text'  => $text,
			'field_shows_link'  => '',
		];
	}

	update_field('field_shows', $rows, 'option');
	update_option('robin_shows_demo_seeded', 1);
});

// TEMPORAIRE : ajoute le bloc « Dates » aux pages Accueil et Prestations (une seule fois par page).
// Placé avant le bloc témoignages / cta s'il existe, sinon à la fin. À supprimer après la mise en place.
add_action('admin_init', function () {
	$pages = [
		(int) get_option('page_on_front'),
		($p = get_page_by_path('prestations')) ? (int) $p->ID : 0,
	];

	$block = '<!-- wp:acf/dates {"name":"acf/dates","data":{"eyebrow":"Prochaines dates","_eyebrow":"field_block_dates_eyebrow","title":"Retrouvez Robin sur scène.","_title":"field_block_dates_title"},"mode":"preview"} /-->';

	foreach (array_filter($pages) as $id) {
		$post = get_post($id);
		if (!$post || get_post_meta($id, '_robin_dates_block_added', true) || str_contains($post->post_content, 'wp:acf/dates')) {
			continue;
		}

		$content = $post->post_content;
		$pos     = false;
		foreach (['<!-- wp:acf/testimonials', '<!-- wp:acf/cta'] as $marker) {
			$pos = strpos($content, $marker);
			if ($pos !== false) {
				break;
			}
		}

		$content = $pos !== false
			? substr($content, 0, $pos) . $block . "\n\n" . substr($content, $pos)
			: rtrim($content) . "\n\n" . $block;

		wp_update_post(['ID' => $id, 'post_content' => wp_slash($content)]);
		update_post_meta($id, '_robin_dates_block_added', 1);
	}
});
