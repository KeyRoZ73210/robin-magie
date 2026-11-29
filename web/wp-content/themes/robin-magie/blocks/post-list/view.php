
<section class="post-list <?= $archive ? 'post-list--archive ' : '' ?>colored--<?= esc_attr($color) ?>">
	<div class="container-ext">
		<div class="row"><?php if ($eyebrow || $title || $header_link) : ?>
			<div class="col-12 post-list--header">
				<div><?php if ($eyebrow) : ?><span class="post-list--eyebrow"><?= esc_html($eyebrow) ?></span><?php endif; ?>
<?php if ($title) : ?>
					<h2 class="post-list--title"><?= nl2br(esc_html($title)) ?></h2><?php endif; ?>
				</div><?php if ($header_link) : ?><a class="post-list--link" href="<?= esc_url($header_link['url']) ?>" target="<?= esc_attr($header_link['target']) ?>"><?= esc_html($header_link['title']) ?></a><?php endif; ?>
			</div><?php endif; ?>
<?php if ($featured) : ?>
			<div class="col-12 post-list--featured">
				<div class="row align-items-center">
					<div class="col-12 col-lg-6 post-list--img"><?= get_the_post_thumbnail($featured, 'large') ?></div>
					<div class="col-12 col-lg-6 post-list--content"><span class="post-list--category">À la une<?= $post_category($featured) ? ' · ' . esc_html($post_category($featured)) : '' ?></span>
						<h2 class="post-list--item-title"><a href="<?= esc_url(get_permalink($featured)) ?>"><?= esc_html(get_the_title($featured)) ?></a></h2>
						<p class="post-list--excerpt"><?= esc_html(get_the_excerpt($featured)) ?></p><span class="post-list--more" aria-hidden="true">Lire l’article</span>
					</div>
				</div>
			</div><?php endif; ?>
<?php if (count($categories) > 1) : ?>
			<div class="col-12 post-list--filters" role="group" aria-label="Filtrer par thème">
				<button class="post-list--filter" type="button" aria-pressed="true" data-category="">Tous</button><?php foreach ($categories as $name) : ?>
				<button class="post-list--filter" type="button" aria-pressed="false" data-category="<?= esc_attr($name) ?>"><?= esc_html($name) ?></button><?php endforeach; ?>
			</div><?php endif; ?>
<?php foreach ($posts as $post_id) : ?>
			<article class="col-12 col-md-6 col-lg-4 post-list--item" data-category="<?= esc_attr($post_category($post_id)) ?>"><?php if (has_post_thumbnail($post_id)) : ?>
				<div class="post-list--img"><?= get_the_post_thumbnail($post_id, 'large') ?></div><?php endif; ?>
<?php if ($post_category($post_id)) : ?><span class="post-list--category"><?= esc_html($post_category($post_id)) ?></span><?php endif; ?>
				<h3 class="post-list--item-title"><a href="<?= esc_url(get_permalink($post_id)) ?>"><?= esc_html(get_the_title($post_id)) ?></a></h3><?php if ($archive) : ?>
				<p class="post-list--excerpt"><?= esc_html(get_the_excerpt($post_id)) ?></p><span class="post-list--more" aria-hidden="true">Lire l’article</span><?php endif; ?>
			</article><?php endforeach; ?>
		</div>
	</div>
</section>