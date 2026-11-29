// État partagé des animations du site.
// « pageReady » se résout quand le voile d'entrée commence à s'ouvrir : les apparitions démarrent à ce moment-là.

let resolveReady
export const pageReady = new Promise((resolve) => { resolveReady = resolve })
export const markPageReady = () => resolveReady()

// Animations seulement sur le site (pas dans l'éditeur) et si le visiteur ne demande pas moins d'animations
export function motionAllowed() {
  return document.documentElement.classList.contains('has-motion')
    && !window.matchMedia('(prefers-reduced-motion: reduce)').matches
}

// Pointeur précis (souris) : réserve les effets de survol aux ordinateurs
export const finePointer = () => window.matchMedia('(hover: hover) and (pointer: fine)').matches
