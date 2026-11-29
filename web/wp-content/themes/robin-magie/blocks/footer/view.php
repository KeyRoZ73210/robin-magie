<?php $name = get_bloginfo('name'); $tagline = get_bloginfo('description'); ?>
<?php $logo = (int) (getThemeOption('logo_footer') ?: getThemeOption('logo')); $area = trim((string) getThemeOption('area')); $legal = (string) getThemeOption('legal'); ?>
<?php $phone = trim((string) getThemeOption('phone')); $email = sanitize_email((string) getThemeOption('email')); ?>
<?php $socials = array_filter((array) (getThemeOption('socials') ?: []), static function ($social) { return !empty($social['url']); }); ?>
<?php $menu = has_nav_menu('footer') ? wp_nav_menu(['theme_location' => 'footer', 'container' => false, 'menu_class' => 'footer--menu', 'depth' => 1, 'fallback_cb' => false, 'echo' => false]) : ''; ?>
<?php $privacy = get_privacy_policy_url(); ?>
<footer class="footer">
	<div class="container-ext">
		<div class="row">
			<div class="col-12 col-lg-5 footer--brand"><?php if ($logo) : ?>
<?= wp_img($logo, 'medium', ['class' => 'footer--img', 'alt' => $name]) ?>
<?php else : ?><span class="footer--name"><?= esc_html($name) ?></span><?php if ($tagline) : ?><span class="footer--tagline"><?= esc_html($tagline) ?></span><?php endif; ?>
<?php endif; ?>
<?php if ($area) : ?>
				<p class="footer--area"><?= esc_html($area) ?></p><?php endif; ?>
			</div><?php if ($menu) : ?>
			<nav class="col-12 col-md-6 col-lg-3" aria-label="Pied de page"><?= $menu ?></nav><?php endif; ?>
<?php if ($phone || $email || $socials) : ?>
			<div class="col-12 col-md-6 col-lg-4 footer--contact"><?php if ($phone) : ?><a href="tel:<?= esc_attr(preg_replace('/[^0-9+]/', '', $phone)) ?>"><?= esc_html($phone) ?></a><?php endif; ?>
<?php if ($email) : ?><a href="mailto:<?= esc_attr($email) ?>"><?= esc_html($email) ?></a><?php endif; ?>
<?php if ($socials) : ?>
				<div class="footer--socials"><?php foreach ($socials as $social) : ?><a href="<?= esc_url($social['url']) ?>" target="_blank" rel="noopener"><?= esc_html($social['label'] ?: $social['url']) ?></a><?php endforeach; ?></div><?php endif; ?>
			</div><?php endif; ?>
		</div>
		<p class="footer--legal">
			© <?= esc_html(wp_date('Y')) ?> <?= esc_html($name) ?><?php if ($legal) : ?> · <a href="<?= esc_url($legal) ?>">Mentions légales</a><?php endif; ?>
<?php if ($privacy) : ?> · <a href="<?= esc_url($privacy) ?>">Politique de confidentialité</a><?php endif; ?>
		</p>
	</div>
</footer>