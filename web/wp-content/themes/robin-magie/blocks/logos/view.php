
<section class="logos colored--<?= esc_attr($color) ?>">
	<div class="container-ext">
		<div class="row align-items-center"><?php if ($title) : ?>
			<div class="col-12">
				<h2 class="logos--title"><?= nl2br(esc_html($title)) ?></h2>
			</div><?php endif; ?>
<?php foreach ($items as $item) : ?>
			<div class="col-6 col-md-4 col-lg-3 logos--item"><?php $logo = wp_img($item['image'], 'medium', ['alt' => $item['name'] ?? '']); ?>
<?php if (!empty($item['url'])) : ?><a href="<?= esc_url($item['url']) ?>" target="_blank" rel="noopener"><?= $logo ?></a><?php else : ?>
<?= $logo ?>
<?php endif; ?>
			</div><?php endforeach; ?>
		</div>
	</div>
</section>