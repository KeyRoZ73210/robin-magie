
<section class="timeline colored--<?= esc_attr($color) ?>">
	<div class="container-ext">
		<div class="row">
			<div class="col-12 col-lg-10 offset-lg-1"><?php if ($title) : ?>
				<h2 class="timeline--title"><?= nl2br(esc_html($title)) ?></h2><?php endif; ?>
<?php if ($items) : ?>
				<ol class="timeline--list"><?php foreach ($items as $item) : ?>
					<li class="row timeline--item"><span class="col-12 col-md-3 timeline--label"><?= esc_html($item['label'] ?? '') ?></span>
						<p class="col-12 col-md-9 timeline--text"><?= nl2br(esc_html($item['text'] ?? '')) ?></p>
					</li><?php endforeach; ?>
				</ol><?php endif; ?>
			</div>
		</div>
	</div>
</section>