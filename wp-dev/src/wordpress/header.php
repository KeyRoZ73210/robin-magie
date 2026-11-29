<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta content="telephone=no" name="format-detection" />
  <meta name="theme-color" content="#07090F" />
  <link type="text/plain" rel="author" href="/humans.txt" />

  <?php // Active les animations avant le premier affichage : le voile de transition couvre la page pendant le chargement ?>
  <script>
    (function (h) {
      if (!window.matchMedia || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
      h.classList.add('has-motion', 'pt-enter');
      // Filet de sécurité : si le JavaScript ne démarre pas, le voile disparaît et la page reste lisible
      setTimeout(function () { if (!window.__motionReady) h.classList.remove('has-motion', 'pt-enter'); }, 2500);
    })(document.documentElement);
  </script>

  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
  <?php wp_body_open(); ?>

  <?php $pt_logo = function_exists('getThemeOption') ? (int) getThemeOption('logo') : 0; ?>
  <div class="page-transition" aria-hidden="true">
    <div class="page-transition--mark">
      <?php if ($pt_logo) : ?>
        <?php echo wp_get_attachment_image($pt_logo, 'medium', false, ['class' => 'page-transition--logo', 'alt' => '', 'loading' => 'eager']); ?>
      <?php else : ?>
        <span class="page-transition--name"><?php echo esc_html(get_bloginfo('name')); ?></span>
      <?php endif; ?>
    </div>
  </div>

  <?php get_template_part( 'blocks/header/view' ); ?>
