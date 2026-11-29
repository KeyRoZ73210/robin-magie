import { gsap } from 'gsap'

const COUNT = 14

// Petite gerbe d'étincelles au clic sur un bouton, comme un tour qui se réalise
export function initSparkles() {
  document.addEventListener('pointerdown', (event) => {
    const button = event.target.closest('.btn')
    if (!button || event.button !== 0) return

    for (let i = 0; i < COUNT; i++) {
      const spark = document.createElement('span')
      spark.className = i % 3 ? 'sparkle' : 'sparkle sparkle--light'
      spark.style.left = `${event.clientX}px`
      spark.style.top = `${event.clientY}px`
      document.body.appendChild(spark)

      const angle = (Math.PI * 2 * i) / COUNT + gsap.utils.random(-0.25, 0.25)
      const distance = gsap.utils.random(40, 110)
      gsap.fromTo(spark, { scale: gsap.utils.random(0.6, 1.4), opacity: 1 }, {
        x: Math.cos(angle) * distance,
        y: Math.sin(angle) * distance,
        scale: 0,
        opacity: 0,
        duration: gsap.utils.random(0.6, 1),
        ease: 'power3.out',
        onComplete: () => spark.remove(),
      })
    }
  })
}
