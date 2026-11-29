import Header from '../../blocks/header/scripts.js'
import HeroSlider from '../../blocks/hero-slider/scripts.js'
import Gallery from '../../blocks/gallery/scripts.js'
import Testimonials from '../../blocks/testimonials/scripts.js'
import PostList from '../../blocks/post-list/scripts.js'
import Contact from '../../blocks/contact/scripts.js'
import Dates from '../../blocks/dates/scripts.js'
import { initMotion } from './motion/index.js'

const blocks = [
  ['header.header', Header],
  ['.hero-slider', HeroSlider],
  ['section.gallery', Gallery],
  ['section.testimonials', Testimonials],
  ['section.post-list', PostList],
  ['section.contact', Contact],
  ['section.dates', Dates],
]

// Le dataset évite de réinstancier un bloc déjà initialisé (l'éditeur rejoue l'init à chaque rendu)
function initBlocks(root = document) {
  blocks.forEach(([selector, Block]) => {
    root.querySelectorAll(selector).forEach(el => {
      if (el.dataset.ready) return
      el.dataset.ready = '1'
      new Block(el)
    })
  })
}

function init() {
  initBlocks()
  initMotion()

  // Dans l'éditeur, ACF remplace le HTML des blocs à chaque modification : on réinitialise
  if (document.body.classList.contains('editor-styles-wrapper')) {
    let pending = false
    new MutationObserver(() => {
      if (pending) return
      pending = true
      requestAnimationFrame(() => {
        pending = false
        initBlocks()
      })
    }).observe(document.body, { childList: true, subtree: true })
  }
}

// Dans l'éditeur le script peut être chargé après DOMContentLoaded
if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', init)
} else {
  init()
}
