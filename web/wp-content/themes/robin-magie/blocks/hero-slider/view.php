
<section class="hero-slider colored--<?= esc_attr($color) ?>">
	<div class="swiper hero-slider--track">
		<div class="swiper-wrapper"><?php foreach ($items as $index => $slide) : ?>
<?php $button = $link($slide['button'] ?? null); $button_secondary = $link($slide['button_secondary'] ?? null); ?>
			<div class="hero-slider--slide swiper-slide"><?php if (!empty($slide['image'])) : ?>
				<div class="hero-slider--img"><?= wp_img($slide['image'], 'full', ['loading' => $index ? 'lazy' : 'eager']) ?></div><?php endif; ?>
				<div class="container-ext">
					<div class="row">
						<div class="col-12 col-lg-8 hero-slider--content"><?php if (!empty($slide['eyebrow'])) : ?><span class="hero-slider--eyebrow"><?= esc_html($slide['eyebrow']) ?></span><?php endif; ?>
<?php if (!empty($slide['title'])) : ?>
<<?= $index ? 'p' : 'h1' ?> class="hero-slider--title"><?= nl2br(esc_html($slide['title'])) ?></<?= $index ? 'p' : 'h1' ?>>
<?php endif; ?>
<?php if (!empty($slide['text'])) : ?>
							<p class="hero-slider--text"><?= nl2br(esc_html($slide['text'])) ?></p><?php endif; ?>
<?php if ($button || $button_secondary) : ?>
							<div class="hero-slider--buttons"><?php if ($button) : ?><a class="btn colored--tertiary" href="<?= esc_url($button['url']) ?>" target="<?= esc_attr($button['target']) ?>"><?= esc_html($button['title']) ?></a><?php endif; ?>
<?php if ($button_secondary) : ?><a class="btn btn--outline" href="<?= esc_url($button_secondary['url']) ?>" target="<?= esc_attr($button_secondary['target']) ?>"><?= esc_html($button_secondary['title']) ?></a><?php endif; ?>
							</div><?php endif; ?>
						</div>
					</div>
				</div>
			</div><?php endforeach; ?>
		</div>
	</div>
	<div class="container-ext hero-slider--controls">
		<div class="row">
			<div class="col-12"><?php if (count($items) > 1) : ?>
				<div class="hero-slider--nav">
					<div class="hero-slider--arrows">
						<button class="hero-slider--prev" type="button" aria-label="Diapositive précédente">
							<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
								<path d="M15 5l-7 7 7 7"></path>
							</svg>
						</button>
						<button class="hero-slider--next" type="button" aria-label="Diapositive suivante">
							<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
								<path d="M9 5l7 7-7 7"></path>
							</svg>
						</button>
					</div>
					<div class="hero-slider--dots"></div><span class="hero-slider--count" aria-hidden="true"></span>
				</div><?php endif; ?>
			</div>
		</div>
	</div>
</section>