import { gsap } from 'gsap'
import { SplitText } from 'gsap/SplitText'
import { createSlider } from '../../assets/js/utils/slider.js'
import { motionAllowed, pageReady } from '../../assets/js/utils/motion.js'

gsap.registerPlugin(SplitText)

const PARTS = '.hero-slider--eyebrow, .hero-slider--text, .hero-slider--buttons > *'

export default class HeroSlider {
  constructor(el) {
    this.el = el
    this.swiper = null
    this.splits = new Map()
    this.init()
  }

  init() {
    this.swiper = createSlider(this.el, 'hero-slider', {
      effect: 'fade',
      fadeEffect: { crossFade: true },
      speed: 800,
      autoplay: { delay: 6000, disableOnInteraction: false, pauseOnMouseEnter: true },
    })
    this.count()
    if (motionAllowed()) this.motion()
  }

  count() {
    const count = this.el.querySelector('.hero-slider--count')
    if (!this.swiper || !count) return

    const pad = (n) => String(n).padStart(2, '0')
    const total = pad(this.swiper.slides.length)
    const update = () => { count.textContent = `${pad(this.swiper.realIndex + 1)} / ${total}` }
    update()
    this.swiper.on('slideChange', update)
  }

  motion() {
    const slides = gsap.utils.toArray('.hero-slider--slide', this.el)
    const controls = this.el.querySelector('.hero-slider--controls')

    // Tout est masqué pendant que le voile d'entrée couvre la page
    slides.forEach((slide) => gsap.set(slide.querySelectorAll(PARTS), { opacity: 0 }))
    if (controls) gsap.set(controls, { opacity: 0, y: 24 })

    // Parallaxe : la photo descend un peu moins vite que la page
    gsap.to(this.el.querySelectorAll('.hero-slider--img'), {
      yPercent: 18,
      ease: 'none',
      scrollTrigger: { trigger: this.el, start: 'top top', end: 'bottom top', scrub: true },
    })

    pageReady.then(() => {
      this.play(this.activeSlide(), 0.15)
      if (controls) gsap.to(controls, { opacity: 1, y: 0, duration: 1, delay: 0.9, ease: 'power3.out' })
    })
    if (this.swiper) {
      this.swiper.on('slideChangeTransitionStart', () => this.play(this.activeSlide(), 0.1))
    }
  }

  activeSlide() {
    return this.swiper ? this.swiper.slides[this.swiper.activeIndex] : this.el.querySelector('.hero-slider--slide')
  }

  // Titre découpé en lignes une seule fois par slide
  titleLines(slide) {
    const title = slide.querySelector('.hero-slider--title')
    if (!title) return []
    if (!this.splits.has(title)) this.splits.set(title, SplitText.create(title, { type: 'lines', mask: 'lines' }))
    return this.splits.get(title).lines
  }

  play(slide, delay) {
    if (!slide) return
    const image = slide.querySelector('.hero-slider--img img')
    const lines = this.titleLines(slide)

    gsap.timeline({ delay })
      .fromTo(slide.querySelector('.hero-slider--eyebrow'), { opacity: 0, letterSpacing: '0.8em' }, { opacity: 1, letterSpacing: '0.32em', duration: 1.2, ease: 'power3.out', immediateRender: true }, 0)
      .fromTo(lines, { yPercent: 115 }, { yPercent: 0, duration: 1.1, ease: 'power4.out', stagger: 0.1 }, 0.1)
      .fromTo(slide.querySelectorAll('.hero-slider--text, .hero-slider--buttons > *'), { opacity: 0, y: 30 }, { opacity: 1, y: 0, duration: 0.9, ease: 'power3.out', stagger: 0.1 }, 0.45)

    // La photo recule lentement pendant toute la durée de la slide
    if (image) gsap.fromTo(image, { scale: 1.12 }, { scale: 1, duration: 7, ease: 'power1.out', overwrite: 'auto' })
  }
}
