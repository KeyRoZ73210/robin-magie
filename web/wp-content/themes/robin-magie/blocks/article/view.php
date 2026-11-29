<?php $post_id = get_the_ID(); $terms = get_the_category($post_id); $category = $terms ? $terms[0] : null; ?>
<?php [$content, $toc] = theme_article_toc((string) apply_filters('the_content', get_the_content())); ?>
<?php $posts_page = (int) get_option('page_for_posts'); $blog_url = $posts_page ? get_permalink($posts_page) : theme_page_url('blog'); ?>
<?php $related = theme_related_posts($post_id); $author_id = (int) get_post_field('post_author', $post_id); $author = trim(get_the_author_meta('first_name', $author_id) . ' ' . get_the_author_meta('last_name', $author_id)) ?: get_the_author_meta('display_name', $author_id); ?>
<?php $bio = get_the_author_meta('description', $author_id) ?: get_bloginfo('description'); $initials = mb_strtoupper(implode('', array_map(static function ($word) { return mb_substr($word, 0, 1); }, array_slice(preg_split('/\s+/', trim($author)), 0, 2)))); ?>
<article class="article colored--primary">
	<div class="container-ext">
		<nav class="article--breadcrumb" aria-label="Fil d’Ariane"><a href="<?= esc_url(home_url('/')) ?>">Accueil</a><span aria-hidden="true">/</span><a href="<?= esc_url($blog_url) ?>">Blog</a><?php if ($category) : ?><span aria-hidden="true">/</span><span aria-current="page"><?= esc_html($category->name) ?></span><?php endif; ?></nav>
		<header class="article--header"><?php if ($category) : ?><span class="article--category"><?= esc_html($category->name) ?></span><?php endif; ?>
			<h1 class="article--title"><?= esc_html(get_the_title()) ?></h1><?php if (has_excerpt()) : ?>
			<p class="article--excerpt"><?= esc_html(get_the_excerpt()) ?></p><?php endif; ?>
			<p class="article--meta">Par <?= esc_html($author) ?> · 
				<time datetime="<?= esc_attr(get_the_date('c')) ?>"><?= esc_html(get_the_date()) ?></time>
			</p>
		</header><?php if (has_post_thumbnail()) : ?>
		<div class="article--cover"><?= get_the_post_thumbnail(null, 'full', ['loading' => 'eager', 'fetchpriority' => 'high']) ?></div><?php endif; ?>
		<div class="row article--layout">
			<div class="col-12 col-lg-8 article--main"><?php if (count($toc) > 1) : ?>
				<nav class="article--toc" aria-label="Sommaire"><span class="article--toc-title">Sommaire</span>
					<ol><?php foreach ($toc as $entry) : ?>
						<li><a href="#<?= esc_attr($entry['id']) ?>"><?= esc_html($entry['title']) ?></a></li><?php endforeach; ?>
					</ol>
				</nav><?php endif; ?>
				<div class="article--content"><?= $content ?></div>
				<div class="article--author"><span class="article--avatar" aria-hidden="true"><?= esc_html($initials) ?></span>
					<div><span class="article--author-name"><?= esc_html($author) ?></span><?php if ($bio) : ?>
						<p class="article--bio"><?= esc_html($bio) ?></p><?php endif; ?>
					</div>
				</div>
			</div>
			<aside class="col-12 col-lg-4 article--aside">
				<div class="article--cta">
					<h2 class="article--cta-title">Un événement en préparation ?</h2>
					<p>Parlez-moi de votre événement et de votre date : je vous réponds rapidement.</p><a class="btn colored--tertiary" href="<?= esc_url(theme_page_url('contact')) ?>">Me contacter</a>
				</div><?php if ($related) : ?>
				<div class="article--related"><span class="article--related-title">À lire aussi</span><?php foreach ($related as $related_id) : ?><a href="<?= esc_url(get_permalink($related_id)) ?>"><?= esc_html(get_the_title($related_id)) ?></a><?php endforeach; ?></div><?php endif; ?>
			</aside>
		</div>
	</div>
</article>