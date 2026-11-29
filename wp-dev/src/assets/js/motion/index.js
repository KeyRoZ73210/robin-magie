import { motionAllowed, finePointer, markPageReady } from '../utils/motion.js'
import PageTransition from './page-transition.js'
import { initReveal } from './reveal.js'
import { initMagnetic } from './magnetic.js'
import { initSparkles } from './sparkles.js'
import { initSpotlight } from './spotlight.js'

export function initMotion() {
  if (!motionAllowed()) {
    markPageReady()
    return
  }
  // Signale au script de l'en-tête que les animations ont démarré (le voile ne sera pas retiré de force)
  window.__motionReady = true

  initReveal()
  initSparkles()
  if (finePointer()) {
    initMagnetic()
    initSpotlight()
  }

  const overlay = document.querySelector('.page-transition')
  if (overlay) {
    new PageTransition(overlay)
  } else {
    markPageReady()
  }
}
