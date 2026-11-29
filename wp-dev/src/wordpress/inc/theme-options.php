<?php
/**
 * Page « Options du thème » (SCF) : logo, coordonnées, réseaux sociaux, pied de page, formulaire.
 * Les champs sont déclarés en PHP pour être versionnés dans Git.
 * Lecture dans les templates : getThemeOption('phone'), getThemeOption('logo'), etc.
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
		'page_title' => 'Options du thème',
		'menu_title' => 'Options du thème',
		'menu_slug'  => 'theme-options',
		// Éditeurs et administrateurs seulement : cette page règle le destinataire du formulaire de contact.
		'capability' => 'edit_others_posts',
		'icon_url'   => 'dashicons-admin-generic',
		'position'   => 2,
		// Sans ça, SCF renvoie vers la première sous-page et ces champs ne s'affichent nulle part
		'redirect'   => false,
	]);

	acf_add_options_sub_page([
		'page_title'  => 'Settings',
		'menu_title'  => 'Settings',
		'menu_slug'   => 'theme-options-settings',
		'parent_slug' => 'theme-options',
		'capability'  => 'edit_others_posts',
	]);
});

add_action('acf/include_fields', function () {
	if (!function_exists('acf_add_local_field_group')) {
		return;
	}

	$tab = static function ($key, $label) {
		return ['key' => 'field_theme_tab_' . $key, 'label' => $label, 'type' => 'tab', 'placement' => 'top'];
	};

	acf_add_local_field_group([
		'key'      => 'group_theme_options',
		'title'    => 'Réglages du thème',
		'style'    => 'seamless',
		'fields'   => [
			$tab('identity', 'Identité'),
			[
				'key'           => 'field_theme_logo',
				'name'          => 'logo',
				'label'         => 'Logo',
				'type'          => 'image',
				'return_format' => 'id',
				'preview_size'  => 'medium',
				'mime_types'    => 'svg,png,webp',
				'instructions'  => 'Affiché dans le header et le footer. Sans logo, le nom et le slogan du site (Réglages › Général) s’affichent en texte.',
			],
			[
				'key'           => 'field_theme_logo_footer',
				'name'          => 'logo_footer',
				'label'         => 'Logo du footer (facultatif)',
				'type'          => 'image',
				'return_format' => 'id',
				'preview_size'  => 'medium',
				'mime_types'    => 'svg,png,webp',
				'instructions'  => 'Une autre version du logo pour le pied de page. Vide : le logo principal est repris.',
			],

			$tab('contact', 'Coordonnées'),
			['key' => 'field_theme_phone', 'name' => 'phone', 'label' => 'Téléphone', 'type' => 'text', 'placeholder' => '06 52 05 47 60'],
			['key' => 'field_theme_email', 'name' => 'email', 'label' => 'E-mail affiché', 'type' => 'email', 'instructions' => 'Adresse visible par les visiteurs (footer, bloc Contact).'],
			['key' => 'field_theme_area', 'name' => 'area', 'label' => 'Zone d’intervention', 'type' => 'text', 'placeholder' => 'Basé en Savoie · France et Suisse'],

			$tab('socials', 'Réseaux sociaux'),
			[
				'key'          => 'field_theme_socials',
				'name'         => 'socials',
				'label'        => 'Réseaux sociaux',
				'type'         => 'repeater',
				'layout'       => 'table',
				'button_label' => 'Ajouter un réseau',
				'sub_fields'   => [
					['key' => 'field_theme_socials_label', 'name' => 'label', 'label' => 'Nom', 'type' => 'text', 'placeholder' => 'Instagram'],
					['key' => 'field_theme_socials_url', 'name' => 'url', 'label' => 'Lien', 'type' => 'url'],
				],
			],

			$tab('footer', 'Pied de page'),
			[
				'key'           => 'field_theme_legal',
				'name'          => 'legal',
				'label'         => 'Page des mentions légales',
				'type'          => 'page_link',
				'post_type'     => ['page'],
				'allow_null'    => 1,
				'instructions'  => 'La politique de confidentialité se règle dans Réglages › Confidentialité.',
			],

			$tab('form', 'Formulaire'),
			['key' => 'field_theme_mail', 'name' => 'mail', 'label' => 'E-mail de réception du formulaire de contact', 'type' => 'email'],
		],
		'location' => [[['param' => 'options_page', 'operator' => '==', 'value' => 'theme-options']]],
	]);
});
