
<section class="card-list colored--<?= esc_attr($color) ?>">
	<div class="container-ext">
		<div class="row"><?php if ($eyebrow || $title || $header_link) : ?>
			<div class="col-12 card-list--header">
				<div><?php if ($eyebrow) : ?><span class="card-list--eyebrow"><?= esc_html($eyebrow) ?></span><?php endif; ?>
<?php if ($title) : ?>
					<h2 class="card-list--title"><?= nl2br(esc_html($title)) ?></h2><?php endif; ?>
				</div><?php if ($header_link) : ?><a class="card-list--link" href="<?= esc_url($header_link['url']) ?>" target="<?= esc_attr($header_link['target']) ?>"><?= esc_html($header_link['title']) ?></a><?php endif; ?>
			</div><?php endif; ?>
<?php foreach ($items as $item) : ?>
<?php $item_link = $link($item['link'] ?? null); ?>
			<div class="col-12 col-md-6 col-lg-<?= $col_lg ?> card-list--item"><?php if (!empty($item['image'])) : ?>
				<div class="card-list--img"><?= wp_img($item['image'], 'large') ?></div><?php endif; ?>
<?php if (!empty($item['title'])) : ?>
				<h3 class="card-list--item-title"><?php if ($item_link) : ?><a href="<?= esc_url($item_link['url']) ?>" target="<?= esc_attr($item_link['target']) ?>"><?= esc_html($item['title']) ?></a><?php else : ?><?= esc_html($item['title']) ?><?php endif; ?></h3><?php endif; ?>
<?php if (!empty($item['text'])) : ?>
				<p class="card-list--text"><?= nl2br(esc_html($item['text'])) ?></p><?php endif; ?>
			</div><?php endforeach; ?>
		</div>
	</div>
</section>