
<section class="text-image <?= $reverse ? 'text-image--reverse ' : '' ?>colored--<?= esc_attr($color) ?>">
	<div class="container-ext">
		<div class="row align-items-center"><?php if ($image) : ?>
			<div class="col-12 col-lg-6 text-image--media order-lg-<?= $reverse ? '1' : '2' ?>"><?= wp_img($image, 'large') ?></div><?php endif; ?>
			<div class="col-12 col-lg-<?= $image ? '6' : '8' ?> text-image--content order-lg-<?= $reverse ? '2' : '1' ?>"><?php if ($eyebrow) : ?><span class="text-image--eyebrow"><?= esc_html($eyebrow) ?></span><?php endif; ?>
<?php if ($title) : ?>
<<?= $title_tag ?> class="text-image--title"><?= nl2br(esc_html($title)) ?></<?= $title_tag ?>>
<?php endif; ?>
<?php if ($text) : ?>
				<div class="text-image--text"><?= wp_kses_post($text) ?></div><?php endif; ?>
<?php if ($cta) : ?><a class="text-image--link" href="<?= esc_url($cta['url']) ?>" target="<?= esc_attr($cta['target']) ?>"><?= esc_html($cta['title']) ?></a><?php endif; ?>
			</div>
		</div>
	</div>
</section>