// Un halo de lumière suit la souris sur le hero et les encarts d'appel : la « lampe » du magicien
const TARGETS = '.hero-slider, .cta--box'

export function initSpotlight() {
  document.querySelectorAll(TARGETS).forEach((zone) => {
    let frame = 0
    zone.classList.add('has-spotlight')
    zone.addEventListener('pointermove', (event) => {
      cancelAnimationFrame(frame)
      frame = requestAnimationFrame(() => {
        const box = zone.getBoundingClientRect()
        zone.style.setProperty('--spot-x', `${event.clientX - box.left}px`)
        zone.style.setProperty('--spot-y', `${event.clientY - box.top}px`)
        zone.style.setProperty('--spot', '1')
      })
    })
    zone.addEventListener('pointerleave', () => zone.style.setProperty('--spot', '0'))
  })
}
