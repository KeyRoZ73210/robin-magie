import Swiper from 'swiper/bundle'

// Instancie un Swiper sur le bloc `el` si au moins deux slides existent.
// Les boutons suivent la convention `.{nom}--prev` / `.{nom}--next`.
export function createSlider(el, name, options = {}) {
  const container = el.querySelector('.swiper')
  if (!container || container.querySelectorAll('.swiper-slide').length < 2) return null

  const prevEl = el.querySelector(`.${name}--prev`)
  const nextEl = el.querySelector(`.${name}--next`)
  const dotsEl = el.querySelector(`.${name}--dots`)
  const settings = {
    rewind: true,
    keyboard: { enabled: true, onlyInViewport: true },
    navigation: { prevEl, nextEl },
    // Reprend les libellés déjà présents dans le HTML plutôt que ceux par défaut de Swiper
    a11y: {
      prevSlideMessage: prevEl?.getAttribute('aria-label'),
      nextSlideMessage: nextEl?.getAttribute('aria-label'),
      paginationBulletMessage: 'Aller à la diapositive {{index}}',
    },
    ...options,
  }

  if (dotsEl) {
    settings.pagination = {
      el: dotsEl,
      clickable: true,
      bulletClass: 'slider-dot',
      bulletActiveClass: 'slider-dot--active',
      renderBullet: (index, className) => `<button type="button" class="${className}"></button>`,
    }
  }

  // Pas de défilement automatique pour qui a demandé moins d'animations, ni dans l'éditeur
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches || el.closest('.editor-styles-wrapper')) {
    delete settings.autoplay
  }

  return new Swiper(container, settings)
}
