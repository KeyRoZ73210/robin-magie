import { gsap } from 'gsap'

const TARGETS = '.btn, .hero-slider--prev, .hero-slider--next, .gallery--prev, .gallery--next, .testimonials--prev, .testimonials--next'

// Les boutons attirent légèrement le curseur, puis reviennent en place avec un petit rebond
export function initMagnetic() {
  gsap.utils.toArray(TARGETS).forEach((button) => {
    const moveX = gsap.quickTo(button, 'x', { duration: 0.4, ease: 'power3.out' })
    const moveY = gsap.quickTo(button, 'y', { duration: 0.4, ease: 'power3.out' })

    button.addEventListener('pointermove', (event) => {
      const box = button.getBoundingClientRect()
      moveX((event.clientX - box.left - box.width / 2) * 0.3)
      moveY((event.clientY - box.top - box.height / 2) * 0.3)
    })
    button.addEventListener('pointerleave', () => {
      gsap.to(button, { x: 0, y: 0, duration: 0.8, ease: 'elastic.out(1, 0.4)', overwrite: true })
    })
  })
}
