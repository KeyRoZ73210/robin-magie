
<section class="testimonials <?= $slider ? 'testimonials--slider ' : '' ?>colored--<?= esc_attr($color) ?>">
	<div class="container-ext">
		<div class="row"><?php if ($eyebrow || $title) : ?>
			<div class="col-12 testimonials--header"><?php if ($eyebrow) : ?><span class="testimonials--eyebrow"><?= esc_html($eyebrow) ?></span><?php endif; ?>
<?php if ($title) : ?>
				<h2 class="testimonials--title"><?= nl2br(esc_html($title)) ?></h2><?php endif; ?>
			</div><?php endif; ?>
<?php if (!$slider && count($categories) > 1) : ?>
			<div class="col-12 testimonials--filters" role="group" aria-label="Filtrer les témoignages">
				<button class="testimonials--filter" type="button" aria-pressed="true" data-category="">Tous</button><?php foreach ($categories as $category) : ?>
				<button class="testimonials--filter" type="button" aria-pressed="false" data-category="<?= esc_attr($category) ?>"><?= esc_html($category) ?></button><?php endforeach; ?>
			</div><?php endif; ?>
<?php if ($slider) : ?>
			<div class="col-12 col-lg-8 offset-lg-2">
				<div class="swiper testimonials--items">
					<div class="swiper-wrapper"><?php foreach ($items as $item) : ?>
						<figure class="swiper-slide testimonials--item">
							<svg class="testimonials--icon" width="32" height="32" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
								<path d="M4 18v-5c0-4 2-6.5 6-7v2.5C8 9 7.5 10.5 7.5 12H10v6H4zm10 0v-5c0-4 2-6.5 6-7v2.5c-2 .5-2.5 2-2.5 3.5H20v6h-6z"></path>
							</svg>
							<blockquote class="testimonials--quote"><?= nl2br(esc_html($item['quote'])) ?></blockquote><?php if (!empty($item['author']) || !empty($item['role'])) : ?>
							<figcaption class="testimonials--author"><?php if (!empty($item['author'])) : ?><span class="testimonials--name"><?= esc_html($item['author']) ?></span><?php endif; ?>
<?php if (!empty($item['role'])) : ?><span class="testimonials--role"><?= esc_html($item['role']) ?></span><?php endif; ?>
							</figcaption><?php endif; ?>
						</figure><?php endforeach; ?>
					</div>
				</div><?php if (count($items) > 1) : ?>
				<div class="testimonials--nav">
					<button class="testimonials--prev" type="button" aria-label="Témoignage précédent">
						<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
							<path d="M15 5l-7 7 7 7"></path>
						</svg>
					</button>
					<div class="testimonials--dots"></div>
					<button class="testimonials--next" type="button" aria-label="Témoignage suivant">
						<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
							<path d="M9 5l7 7-7 7"></path>
						</svg>
					</button>
				</div><?php endif; ?>
			</div><?php else : ?>
<?php foreach ($items as $item) : ?>
			<figure class="col-12 col-md-6 col-lg-4 testimonials--item" data-category="<?= esc_attr($item['category'] ?? '') ?>">
				<svg class="testimonials--icon" width="32" height="32" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
					<path d="M4 18v-5c0-4 2-6.5 6-7v2.5C8 9 7.5 10.5 7.5 12H10v6H4zm10 0v-5c0-4 2-6.5 6-7v2.5c-2 .5-2.5 2-2.5 3.5H20v6h-6z"></path>
				</svg>
				<blockquote class="testimonials--quote"><?= nl2br(esc_html($item['quote'])) ?></blockquote><?php if (!empty($item['author']) || !empty($item['role'])) : ?>
				<figcaption class="testimonials--author"><?php if (!empty($item['author'])) : ?><span class="testimonials--name"><?= esc_html($item['author']) ?></span><?php endif; ?>
<?php if (!empty($item['role'])) : ?><span class="testimonials--role"><?= esc_html($item['role']) ?></span><?php endif; ?>
				</figcaption><?php endif; ?>
			</figure><?php endforeach; ?>
<?php endif; ?>
		</div>
	</div>
</section>