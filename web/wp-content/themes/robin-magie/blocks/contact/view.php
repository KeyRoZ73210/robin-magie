
<section class="contact colored--<?= esc_attr($color) ?>">
	<div class="container-ext">
		<div class="row">
			<div class="col-12 col-lg-5 contact--infos"><?php if ($eyebrow) : ?><span class="contact--eyebrow"><?= esc_html($eyebrow) ?></span><?php endif; ?>
<?php if ($title) : ?>
				<h1 class="contact--title"><?= nl2br(esc_html($title)) ?></h1><?php endif; ?>
<?php if ($text) : ?>
				<p class="contact--text"><?= nl2br(esc_html($text)) ?></p><?php endif; ?>
<?php if ($phone) : ?>
				<div class="contact--info"><span class="contact--label">Téléphone</span><a class="contact--value" href="tel:<?= esc_attr(preg_replace('/[^0-9+]/', '', $phone)) ?>"><?= esc_html($phone) ?></a></div><?php endif; ?>
<?php if ($email) : ?>
				<div class="contact--info"><span class="contact--label">E-mail</span><a class="contact--value contact--email" href="mailto:<?= esc_attr($email) ?>"><?= esc_html($email) ?></a></div><?php endif; ?>
<?php if ($socials) : ?>
				<div class="contact--info"><span class="contact--label">Réseaux</span>
					<div class="contact--socials"><?php foreach ($socials as $social) : ?><a href="<?= esc_url($social['url']) ?>" target="_blank" rel="noopener"><?= esc_html($social['label'] ?: $social['url']) ?></a><?php endforeach; ?></div>
				</div><?php endif; ?>
			</div>
			<div class="col-12 col-lg-6 offset-lg-6">
				<form class="contact--form" method="post" action="<?= esc_url(theme_contact_url()) ?>" novalidate="novalidate"><?php if ($form_title) : ?>
					<h2 class="contact--form-title"><?= esc_html($form_title) ?></h2><?php endif; ?>
<?= theme_contact_nonce_field() ?>
<?= theme_contact_honeypot() ?>
					<div class="row">
						<div class="col-12 col-md-6 contact--field">
							<label for="<?= esc_attr($form_id) ?>-nom">Nom et prénom</label>
							<input id="<?= esc_attr($form_id) ?>-nom" type="text" name="nom" autocomplete="name"/>
						</div>
						<div class="col-12 col-md-6 contact--field">
							<label for="<?= esc_attr($form_id) ?>-entreprise">Structure</label>
							<input id="<?= esc_attr($form_id) ?>-entreprise" type="text" name="entreprise" autocomplete="organization" placeholder="Commune, salle, association…"/>
						</div>
						<div class="col-12 col-md-6 contact--field">
							<label for="<?= esc_attr($form_id) ?>-email">E-mail<span aria-hidden="true">&nbsp;*</span></label>
							<input id="<?= esc_attr($form_id) ?>-email" type="email" name="email" autocomplete="email" required="required"/>
						</div>
						<div class="col-12 col-md-6 contact--field">
							<label for="<?= esc_attr($form_id) ?>-tel">Téléphone</label>
							<input id="<?= esc_attr($form_id) ?>-tel" type="tel" name="tel" autocomplete="tel"/>
						</div>
						<div class="col-12 col-md-6 contact--field">
							<label for="<?= esc_attr($form_id) ?>-prestation">Prestation souhaitée</label>
							<select id="<?= esc_attr($form_id) ?>-prestation" name="prestation">
								<option value="">Choisir…</option>
								<option>Spectacle sur scène</option>
								<option>Close-up</option>
								<option>Atelier d’apprentissage</option>
								<option>Événement</option>
								<option>Autre</option>
							</select>
						</div>
						<div class="col-12 col-md-6 contact--field">
							<label for="<?= esc_attr($form_id) ?>-date">Date envisagée</label>
							<input id="<?= esc_attr($form_id) ?>-date" type="date" name="date"/>
						</div>
						<div class="col-12 contact--field">
							<label for="<?= esc_attr($form_id) ?>-message">Votre message<span aria-hidden="true">&nbsp;*</span></label>
							<textarea id="<?= esc_attr($form_id) ?>-message" name="message" rows="5" required="required" placeholder="Lieu, public attendu, durée souhaitée…"></textarea>
						</div>
						<div class="col-12 contact--submit">
							<button class="btn colored--tertiary" type="submit">Envoyer</button>
							<p class="contact--status" role="status" aria-live="polite"></p><?php if ($form_note) : ?>
							<p class="contact--note"><?= nl2br(esc_html($form_note)) ?></p><?php endif; ?>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
</section>