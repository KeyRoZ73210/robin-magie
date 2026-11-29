import { createSlider } from '../../assets/js/utils/slider.js'
import { gsap } from 'gsap'
import { initFilters } from '../../assets/js/utils/filters.js'
import { motionAllowed } from '../../assets/js/utils/motion.js'

export default class Gallery {
  constructor(el) {
    this.el = el
    this.swiper = null
    this.init()
  }

  init() {
    if (this.el.classList.contains('gallery--slider')) {
      this.swiper = createSlider(this.el, 'gallery', {
        slidesPerView: 1.15,
        spaceBetween: 16,
        breakpoints: {
          768: { slidesPerView: 2, spaceBetween: 24 },
          1024: { slidesPerView: 3, spaceBetween: 24 },
        },
      })
      return
    }
    initFilters(this.el, 'gallery')
    this.lightbox()
  }

  lightbox() {
    const dialog = this.el.querySelector('.gallery--lightbox')
    if (!dialog || typeof dialog.showModal !== 'function') return

    const full = dialog.querySelector('.gallery--full')
    const caption = dialog.querySelector('.gallery--lightbox-caption')
    // On ne fait défiler que les photos visibles avec le filtre en cours
    const visible = () => [...this.el.querySelectorAll('.gallery--item:not([hidden]) .gallery--open')]
    let current = 0

    const show = (index) => {
      const list = visible()
      if (!list.length) return
      current = (index + list.length) % list.length
      const button = list[current]
      const image = button.querySelector('img')
      full.src = button.dataset.full
      full.alt = image ? image.alt : ''
      const text = button.closest('.gallery--item').querySelector('.gallery--caption')
      caption.textContent = text ? text.textContent : ''
      if (motionAllowed()) {
        gsap.fromTo(full, { opacity: 0, scale: 0.94 }, { opacity: 1, scale: 1, duration: 0.6, ease: 'power3.out', overwrite: true })
      }
    }

    this.el.querySelectorAll('.gallery--open').forEach((button) => {
      button.addEventListener('click', () => {
        show(visible().indexOf(button))
        dialog.showModal()
        if (motionAllowed()) gsap.fromTo(dialog, { opacity: 0 }, { opacity: 1, duration: 0.4, ease: 'power2.out' })
      })
    })
    dialog.querySelector('.gallery--close').addEventListener('click', () => dialog.close())
    dialog.querySelector('.gallery--lightbox-prev').addEventListener('click', () => show(current - 1))
    dialog.querySelector('.gallery--lightbox-next').addEventListener('click', () => show(current + 1))
    dialog.addEventListener('keydown', (event) => {
      if (event.key === 'ArrowLeft') show(current - 1)
      if (event.key === 'ArrowRight') show(current + 1)
    })
    // Un clic sur le fond (hors image et boutons) ferme la visionneuse
    dialog.addEventListener('click', (event) => {
      if (event.target === dialog) dialog.close()
    })
  }
}
