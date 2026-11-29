import { gsap } from 'gsap'
import { createSlider } from '../../assets/js/utils/slider.js'
import { initFilters } from '../../assets/js/utils/filters.js'
import { motionAllowed } from '../../assets/js/utils/motion.js'

export default class Testimonials {
  constructor(el) {
    this.el = el
    this.swiper = null
    this.init()
  }

  init() {
    if (this.el.classList.contains('testimonials--slider')) {
      this.swiper = createSlider(this.el, 'testimonials', {
        spaceBetween: 32,
        speed: 600,
        autoHeight: true,
        autoplay: { delay: 7000, disableOnInteraction: true, pauseOnMouseEnter: true },
      })
      if (this.swiper && motionAllowed()) {
        // La nouvelle citation se dépose doucement, ligne après ligne
        this.swiper.on('slideChangeTransitionStart', () => {
          const slide = this.swiper.slides[this.swiper.activeIndex]
          gsap.fromTo(slide.children, { opacity: 0, y: 24 }, { opacity: 1, y: 0, duration: 0.8, ease: 'power3.out', stagger: 0.12, overwrite: true })
        })
      }
      return
    }
    initFilters(this.el, 'testimonials')
  }
}
