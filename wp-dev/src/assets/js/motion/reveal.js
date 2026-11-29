import { gsap } from 'gsap'
import { ScrollTrigger } from 'gsap/ScrollTrigger'
import { SplitText } from 'gsap/SplitText'
import { pageReady } from '../utils/motion.js'

gsap.registerPlugin(ScrollTrigger, SplitText)

// Le hero gère ses propres animations (hero-slider/scripts.js)
const outsideHero = (elements) => elements.filter((el) => !el.closest('.hero-slider'))
const all = (selector) => outsideHero(gsap.utils.toArray(selector))

// Titres : chaque ligne monte depuis un masque
const TITLES = [
  '.page-header--title', '.text-image--title', '.features--title', '.card-list--title', '.gallery--title',
  '.testimonials--title', '.post-list--title', '.timeline--title', '.logos--title', '.cta--title',
  '.contact--title', '.contact--form-title', '.article--title', '.article--cta-title',
].join(', ')

// Sur-titres : l'espacement des lettres se resserre en apparaissant
const EYEBROWS = '[class*="--eyebrow"], .article--category'

// Textes et liens : léger fondu vers le haut
const FADES = [
  '.page-header--text', '.text-image--text', '[class*="--link"]', '.cta--text', '.cta--action', '.contact--text',
  '[class*="--filters"]', '.article--excerpt', '.article--meta', '.article--breadcrumb', '.testimonials--slider .testimonials--items',
  '.testimonials--nav',
].join(', ')

// Groupes (cartes, colonnes) : apparition en cascade
const GROUPS = [
  '.features--item', '.card-list--item', '.gallery--item', '.testimonials:not(.testimonials--slider) .testimonials--item',
  '.post-list--item', '.post-list--featured', '.logos--item', '.timeline--item', '.contact--info', '.contact--form',
  '.article--toc', '.article--author', '.article--cta', '.article--related', '.footer .row > *',
].join(', ')

// Photos : dévoilées de bas en haut, puis légère parallaxe au défilement
const CURTAINS = '.text-image--media, .article--cover'
const PANELS = '.cta--box'

// Les déclencheurs créés après le chargement ne vérifient leur position qu'au prochain défilement :
// on force une mise à jour dès qu'ils sont créés, pour que ce qui est déjà à l'écran apparaisse tout de suite
let refreshQueued = false
function queueRefresh() {
  if (refreshQueued) return
  refreshQueued = true
  requestAnimationFrame(() => {
    refreshQueued = false
    ScrollTrigger.refresh()
  })
}

// Pas de clamp() : il ramènerait le départ à 0 pour ce qui est déjà à l'écran, qui n'apparaîtrait qu'au premier défilement
function onceInView(trigger, play, start = 'top 88%') {
  ScrollTrigger.create({ trigger, start, once: true, onEnter: play })
  queueRefresh()
}

function titles() {
  all(TITLES).forEach((title) => {
    const split = SplitText.create(title, { type: 'lines', mask: 'lines' })
    gsap.set(split.lines, { yPercent: 110 })
    pageReady.then(() => onceInView(title, () => {
      gsap.to(split.lines, {
        yPercent: 0,
        duration: 1.1,
        ease: 'power4.out',
        stagger: 0.09,
        // Une fois joué, on rend au titre son HTML d'origine (retour à la ligne naturel au redimensionnement)
        onComplete: () => split.revert(),
      })
    }))
  })
}

function eyebrows() {
  all(EYEBROWS).forEach((eyebrow) => {
    const spacing = window.getComputedStyle(eyebrow).letterSpacing
    gsap.set(eyebrow, { opacity: 0 })
    pageReady.then(() => onceInView(eyebrow, () => {
      gsap.fromTo(eyebrow, { letterSpacing: '0.7em' }, { opacity: 1, letterSpacing: spacing, duration: 1.2, ease: 'power3.out', clearProps: 'letterSpacing' })
    }))
  })
}

function fades() {
  all(FADES).forEach((el) => {
    gsap.set(el, { opacity: 0, y: 24 })
    pageReady.then(() => onceInView(el, () => {
      gsap.to(el, { opacity: 1, y: 0, duration: 0.9, delay: 0.15, ease: 'power3.out', clearProps: 'transform' })
    }))
  })
}

function groups() {
  const items = all(GROUPS)
  gsap.set(items, { opacity: 0, y: 48 })
  pageReady.then(() => {
    ScrollTrigger.batch(items, {
      start: 'top 92%',
      once: true,
      onEnter: (batch) => gsap.to(batch, {
        opacity: 1,
        y: 0,
        duration: 1,
        ease: 'power3.out',
        stagger: 0.1,
        overwrite: true,
        clearProps: 'transform',
      }),
    })
    queueRefresh()
  })
}

function curtains() {
  all(CURTAINS).forEach((frame) => {
    const image = frame.querySelector('img')
    gsap.set(frame, { clipPath: 'inset(100% 0% 0% 0%)' })
    pageReady.then(() => onceInView(frame, () => {
      gsap.to(frame, { clipPath: 'inset(0% 0% 0% 0%)', duration: 1.4, ease: 'power4.inOut', clearProps: 'clipPath' })
    }))
    if (image) {
      gsap.fromTo(image, { yPercent: -6, scale: 1.14 }, {
        yPercent: 6,
        ease: 'none',
        scrollTrigger: { trigger: frame, start: 'top bottom', end: 'bottom top', scrub: true },
      })
    }
  })
}

function panels() {
  all(PANELS).forEach((panel) => {
    gsap.set(panel, { opacity: 0, scale: 0.96 })
    pageReady.then(() => onceInView(panel, () => {
      gsap.to(panel, { opacity: 1, scale: 1, duration: 1.1, ease: 'power3.out', clearProps: 'transform' })
    }))
  })
}

// Filtres (galerie, témoignages, blog) : les éléments réaffichés réapparaissent en cascade
function filters() {
  document.addEventListener('filters:change', (event) => {
    const visible = event.detail && event.detail.items ? event.detail.items : []
    gsap.fromTo(visible, { opacity: 0, y: 24 }, { opacity: 1, y: 0, duration: 0.6, ease: 'power3.out', stagger: 0.04, overwrite: true })
    ScrollTrigger.refresh()
  })
}

export function initReveal() {
  const fontsReady = document.fonts ? document.fonts.ready : Promise.resolve()
  Promise.race([fontsReady, new Promise((resolve) => setTimeout(resolve, 500))]).then(titles)
  eyebrows()
  fades()
  groups()
  curtains()
  panels()
  filters()
  // Les images chargées après coup changent la hauteur de la page : on recalcule les positions
  window.addEventListener('load', () => ScrollTrigger.refresh())
}
