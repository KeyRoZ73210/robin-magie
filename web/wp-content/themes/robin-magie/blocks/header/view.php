<?php $name = get_bloginfo('name'); $tagline = get_bloginfo('description'); $logo = (int) getThemeOption('logo'); ?>
<?php $menu_args = static function ($location, $class) { return ['theme_location' => $location, 'container' => false, 'menu_class' => $class, 'depth' => 1, 'fallback_cb' => false, 'echo' => false]; }; ?>
<?php $nav = has_nav_menu('header') ? wp_nav_menu($menu_args('header', 'header--menu')) : ''; ?>
<?php $panel_location = has_nav_menu('menu') ? 'menu' : 'header'; ?>
<?php $panel = has_nav_menu($panel_location) ? wp_nav_menu($menu_args($panel_location, 'header--panel-menu')) : ''; ?>
<header class="header">
	<div class="container-ext header--inner"><a class="header--logo" href="<?= esc_url(home_url('/')) ?>"><?php if ($logo) : ?>
<?= wp_img($logo, 'medium', ['class' => 'header--img', 'alt' => $name, 'loading' => 'eager']) ?>
<?php else : ?><span class="header--name"><?= esc_html($name) ?></span><?php if ($tagline) : ?><span class="header--tagline"><?= esc_html($tagline) ?></span><?php endif; ?>
<?php endif; ?></a><?php if ($nav) : ?>
		<nav class="header--nav" aria-label="Navigation principale"><?= $nav ?></nav><?php endif; ?>
<?php if ($panel) : ?>
		<button class="header--burger" type="button" aria-expanded="false" aria-controls="header-panel" aria-label="Ouvrir le menu"><span></span><span></span><span></span></button><?php endif; ?>
	</div><?php if ($panel) : ?>
	<div class="header--panel" id="header-panel" hidden="hidden">
		<div class="container-ext">
			<nav aria-label="Menu"><?= $panel ?></nav>
		</div>
	</div><?php endif; ?>
</header>