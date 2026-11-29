
<section class="features <?= $boxed ? 'features--boxed ' : '' ?>colored--<?= esc_attr($color) ?>">
	<div class="container-ext">
		<div class="row"><?php if ($eyebrow || $title || $header_link) : ?>
			<div class="col-12 features--header">
				<div><?php if ($eyebrow) : ?><span class="features--eyebrow"><?= esc_html($eyebrow) ?></span><?php endif; ?>
<?php if ($title) : ?>
					<h2 class="features--title"><?= nl2br(esc_html($title)) ?></h2><?php endif; ?>
				</div><?php if ($header_link) : ?><a class="features--link" href="<?= esc_url($header_link['url']) ?>" target="<?= esc_attr($header_link['target']) ?>"><?= esc_html($header_link['title']) ?></a><?php endif; ?>
			</div><?php endif; ?>
<?php foreach ($items as $item) : ?>
			<div class="col-12 col-md-6 col-lg-<?= $col_lg ?> features--item"><?php if (!empty($item['icon'])) : ?>
				<div class="features--icon"><?= wp_img($item['icon'], 'thumbnail', ['alt' => '', 'aria-hidden' => 'true']) ?></div><?php endif; ?>
<?php if (!empty($item['label'])) : ?><span class="features--label"><?= esc_html($item['label']) ?></span><?php endif; ?>
<?php if (!empty($item['title'])) : ?>
				<h3 class="features--item-title"><?= esc_html($item['title']) ?></h3><?php endif; ?>
<?php if (!empty($item['text'])) : ?>
				<p class="features--text"><?= nl2br(esc_html($item['text'])) ?></p><?php endif; ?>
			</div><?php endforeach; ?>
		</div>
	</div>
</section>