
<section class="page-header colored--<?= esc_attr($color) ?>">
	<div class="container-ext">
		<div class="row">
			<div class="col-12 col-lg-9 page-header--content"><?php if ($eyebrow) : ?><span class="page-header--eyebrow"><?= esc_html($eyebrow) ?></span><?php endif; ?>
<?php if ($title) : ?>
				<h1 class="page-header--title"><?= nl2br(esc_html($title)) ?></h1><?php endif; ?>
<?php if ($text) : ?>
				<p class="page-header--text"><?= nl2br(esc_html($text)) ?></p><?php endif; ?>
			</div>
		</div>
	</div>
</section>