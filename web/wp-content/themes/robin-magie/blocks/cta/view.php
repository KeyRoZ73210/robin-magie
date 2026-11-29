
<section class="cta colored--<?= esc_attr($color) ?>">
	<div class="container-ext">
		<div class="row">
			<div class="col-12">
				<div class="row align-items-center cta--box">
					<div class="col-12 col-lg-8"><?php if ($title) : ?>
						<h2 class="cta--title"><?= nl2br(esc_html($title)) ?></h2><?php endif; ?>
<?php if ($text) : ?>
						<p class="cta--text"><?= nl2br(esc_html($text)) ?></p><?php endif; ?>
					</div><?php if ($button) : ?>
					<div class="col-12 col-lg-4 cta--action"><a class="btn colored--tertiary" href="<?= esc_url($button['url']) ?>" target="<?= esc_attr($button['target']) ?>"><?= esc_html($button['title']) ?></a></div><?php endif; ?>
				</div>
			</div>
		</div>
	</div>
</section>