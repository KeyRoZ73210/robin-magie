
<section class="gallery <?= $slider ? 'gallery--slider ' : '' ?>colored--<?= esc_attr($color) ?>"><?php $has_nav = $slider && count($items) > 1; ?>
	<div class="container-ext">
		<div class="row"><?php if ($eyebrow || $title || $header_link || $has_nav) : ?>
			<div class="col-12 gallery--header">
				<div><?php if ($eyebrow) : ?><span class="gallery--eyebrow"><?= esc_html($eyebrow) ?></span><?php endif; ?>
<?php if ($title) : ?>
					<h2 class="gallery--title"><?= nl2br(esc_html($title)) ?></h2><?php endif; ?>
				</div><?php if ($header_link || $has_nav) : ?>
				<div class="gallery--actions"><?php if ($header_link) : ?><a class="gallery--link" href="<?= esc_url($header_link['url']) ?>" target="<?= esc_attr($header_link['target']) ?>"><?= esc_html($header_link['title']) ?></a><?php endif; ?>
<?php if ($has_nav) : ?>
					<div class="gallery--nav">
						<button class="gallery--prev" type="button" aria-label="Photo précédente">
							<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
								<path d="M15 5l-7 7 7 7"></path>
							</svg>
						</button>
						<button class="gallery--next" type="button" aria-label="Photo suivante">
							<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
								<path d="M9 5l7 7-7 7"></path>
							</svg>
						</button>
					</div><?php endif; ?>
				</div><?php endif; ?>
			</div><?php endif; ?>
<?php if (!$slider && count($categories) > 1) : ?>
			<div class="col-12 gallery--filters" role="group" aria-label="Filtrer la galerie">
				<button class="gallery--filter" type="button" aria-pressed="true" data-category="">Tous</button><?php foreach ($categories as $category) : ?>
				<button class="gallery--filter" type="button" aria-pressed="false" data-category="<?= esc_attr($category) ?>"><?= esc_html($category) ?></button><?php endforeach; ?>
			</div><?php endif; ?>
		</div><?php if ($slider) : ?>
		<div class="swiper gallery--items">
			<div class="swiper-wrapper"><?php foreach ($items as $item) : ?>
				<figure class="swiper-slide gallery--item">
					<div class="gallery--frame"><?= wp_img($item['image'], 'large') ?></div><?php if (!empty($item['caption'])) : ?>
					<figcaption class="gallery--caption"><?= esc_html($item['caption']) ?></figcaption><?php endif; ?>
				</figure><?php endforeach; ?>
			</div>
		</div><?php else : ?>
		<div class="row gallery--items"><?php foreach ($items as $item) : ?>
			<figure class="col-12 col-md-6 col-lg-4 gallery--item" data-category="<?= esc_attr($item['category'] ?? '') ?>">
				<button class="gallery--open gallery--frame" type="button" aria-label="<?= esc_attr('Agrandir : ' . ($item['caption'] ?: 'photo')) ?>" data-full="<?= esc_url(wp_get_attachment_image_url($item['image'], 'full')) ?>"><?= wp_img($item['image'], 'large') ?></button><?php if (!empty($item['caption'])) : ?>
				<figcaption class="gallery--caption"><?= esc_html($item['caption']) ?></figcaption><?php endif; ?>
			</figure><?php endforeach; ?>
		</div><?php endif; ?>
	</div><?php if (!$slider) : ?>
	<dialog class="gallery--lightbox" aria-label="Visionneuse de photos">
		<button class="gallery--close" type="button" aria-label="Fermer">
			<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" aria-hidden="true">
				<path d="M6 6l12 12M18 6L6 18"></path>
			</svg>
		</button><img class="gallery--full" src="data:," alt=""/>
		<p class="gallery--lightbox-caption"></p>
		<div class="gallery--lightbox-nav">
			<button class="gallery--lightbox-prev" type="button" aria-label="Photo précédente">
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
					<path d="M15 5l-7 7 7 7"></path>
				</svg>
			</button>
			<button class="gallery--lightbox-next" type="button" aria-label="Photo suivante">
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
					<path d="M9 5l7 7-7 7"></path>
				</svg>
			</button>
		</div>
	</dialog><?php endif; ?>
</section>