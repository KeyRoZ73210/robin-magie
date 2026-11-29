<?php

/** Template d'un article de blog */

get_header(); ?>

<main class="site-main">
	<?php while (have_posts()) : the_post(); ?>
		<?php get_template_part('blocks/article/view'); ?>
	<?php endwhile; ?>
</main>

<?php get_footer();
