
<section class="dates colored--<?= esc_attr($color) ?>">
	<div class="container-ext">
		<div class="row"><?php if ($eyebrow || $title) : ?>
			<div class="col-12 dates--header">
				<div><?php if ($eyebrow) : ?><span class="dates--eyebrow"><?= esc_html($eyebrow) ?></span><?php endif; ?>
<?php if ($title) : ?>
					<h2 class="dates--title"><?= nl2br(esc_html($title)) ?></h2><?php endif; ?>
				</div>
			</div><?php endif; ?>
			<div class="col-12 col-lg-6">
				<div class="dates--calendar">
					<div class="dates--calendar-head">
						<button class="dates--nav dates--prev" type="button" aria-label="Mois précédent">
							<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
								<path d="M15 5l-7 7 7 7"></path>
							</svg>
						</button>
						<h3 class="dates--month" aria-live="polite"></h3>
						<button class="dates--nav dates--next" type="button" aria-label="Mois suivant">
							<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
								<path d="M9 5l7 7-7 7"></path>
							</svg>
						</button>
					</div>
					<table class="dates--grid">
						<thead>
							<tr>
								<th scope="col" abbr="lundi">L</th>
								<th scope="col" abbr="mardi">M</th>
								<th scope="col" abbr="mercredi">M</th>
								<th scope="col" abbr="jeudi">J</th>
								<th scope="col" abbr="vendredi">V</th>
								<th scope="col" abbr="samedi">S</th>
								<th scope="col" abbr="dimanche">D</th>
							</tr>
						</thead>
						<tbody></tbody>
					</table>
				</div>
			</div>
			<div class="col-12 col-lg-6">
				<div class="dates--panel"><?php if ($shows) : ?>
<?php foreach ($shows as $show) : ?>
					<article class="dates--detail" data-date="<?= esc_attr($show['iso']) ?>">
						<time class="dates--detail-date" datetime="<?= esc_attr($show['iso']) ?>"><?= esc_html($show['label']) ?></time><?php if ($show['title']) : ?>
						<h3 class="dates--detail-title"><?= esc_html($show['title']) ?></h3><?php endif; ?>
<?php if ($show['time'] || $show['price']) : ?>
						<dl class="dates--facts"><?php if ($show['time']) : ?>
							<div>
								<dt>Heure</dt>
								<dd><?= esc_html($show['time']) ?></dd>
							</div><?php endif; ?>
<?php if ($show['price']) : ?>
							<div>
								<dt>Prix</dt>
								<dd><?= esc_html($show['price']) ?></dd>
							</div><?php endif; ?>
						</dl><?php endif; ?>
<?php if ($show['text']) : ?>
						<p class="dates--detail-text"><?= nl2br(esc_html($show['text'])) ?></p><?php endif; ?><a class="btn colored--tertiary" href="<?= esc_url($show['link']) ?>">Réserver</a>
					</article><?php endforeach; ?>
<?php else : ?>
					<p class="dates--empty">Aucune date annoncée pour le moment.</p><?php endif; ?>
				</div>
			</div>
		</div>
	</div>
</section>