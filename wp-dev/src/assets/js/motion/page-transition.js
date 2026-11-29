import { gsap } from 'gsap'
import { markPageReady } from '../utils/motion.js'

const ORIGIN_KEY = 'pt-origin'
const VISITED_KEY = 'pt-visited'
const FILE_EXTENSION = /\.(?!php$|html?$)[a-z0-9]{2,5}$/i

// sessionStorage peut être indisponible (navigation privée stricte) : on ne bloque jamais la navigation pour ça
const storage = {
  get(key) { try { return sessionStorage.getItem(key) } catch (error) { return null } },
  set(key, value) { try { sessionStorage.setItem(key, value) } catch (error) { /* rien */ } },
  remove(key) { try { sessionStorage.removeItem(key) } catch (error) { /* rien */ } },
}

const circle = (radius, point) => `circle(${radius} at ${point.x * 100}% ${point.y * 100}%)`

// Lien vers une autre page du site, ouvert dans le même onglet
function isInternalPage(link) {
  if (link.target && link.target !== '_self') return false
  if (link.hasAttribute('download') || link.closest('#wpadminbar, [data-no-transition]')) return false
  const url = new URL(link.href, window.location.href)
  if (url.origin !== window.location.origin || !/^https?:$/.test(url.protocol)) return false
  if (/^\/wp-(admin|login)/.test(url.pathname) || FILE_EXTENSION.test(url.pathname)) return false
  // Même page (ancre comprise) : défilement natif, pas de transition
  return !(url.pathname === window.location.pathname && url.search === window.location.search)
}

export default class PageTransition {
  constructor(el) {
    this.el = el
    this.mark = el.querySelector('.page-transition--mark')
    this.leaving = false
    this.prefetched = new Set()
    this.init()
  }

  init() {
    this.enter()
    document.addEventListener('click', (event) => this.onClick(event))
    document.addEventListener('pointerover', (event) => this.prefetch(event), { passive: true })
    document.addEventListener('focusin', (event) => this.prefetch(event))
    // Retour arrière depuis le cache du navigateur : la page revient avec le voile fermé, on le retire
    window.addEventListener('pageshow', (event) => { if (event.persisted) this.reset() })
  }

  enter() {
    const stored = storage.get(ORIGIN_KEY)
    storage.remove(ORIGIN_KEY)
    let point = { x: 0.5, y: 0.5 }
    try { point = stored ? JSON.parse(stored) : point } catch (error) { /* point par défaut */ }

    // Première page de la visite : le logo reste un peu plus longtemps, comme un lever de rideau
    const firstVisit = !stored && !storage.get(VISITED_KEY)
    storage.set(VISITED_KEY, '1')

    gsap.set(this.el, { visibility: 'visible', clipPath: circle('150vmax', point) })
    gsap.timeline({
      delay: firstVisit ? 0.7 : 0.1,
      onComplete: () => this.reset(),
    })
      .to(this.mark, { opacity: 0, scale: 0.96, duration: 0.3, ease: 'power1.in' })
      .to(this.el, { clipPath: circle('0vmax', point), duration: 0.85, ease: 'power3.inOut' }, '<0.1')
      .add(markPageReady, '<0.2')
  }

  leave(url, event) {
    this.leaving = true
    // Clic clavier (Entrée) : pas de coordonnées, on part du centre
    const point = event.detail === 0
      ? { x: 0.5, y: 0.5 }
      : { x: event.clientX / window.innerWidth, y: event.clientY / window.innerHeight }
    storage.set(ORIGIN_KEY, JSON.stringify(point))

    this.ring(point)
    gsap.timeline({ onComplete: () => { window.location.href = url } })
      .set(this.el, { visibility: 'visible', clipPath: circle('0vmax', point) })
      .set(this.mark, { opacity: 0, scale: 1.04 })
      .to(this.el, { clipPath: circle('150vmax', point), duration: 0.7, ease: 'power3.inOut' })
      .to(this.mark, { opacity: 1, scale: 1, duration: 0.35, ease: 'power2.out' }, '-=0.25')
  }

  ring(point) {
    const ring = document.createElement('span')
    ring.className = 'page-transition-ring'
    ring.style.left = `${point.x * 100}%`
    ring.style.top = `${point.y * 100}%`
    document.body.appendChild(ring)
    gsap.to(ring, {
      width: '300vmax',
      height: '300vmax',
      opacity: 0,
      duration: 0.9,
      ease: 'power3.inOut',
      onComplete: () => ring.remove(),
    })
  }

  onClick(event) {
    if (this.leaving || event.defaultPrevented || event.button !== 0) return
    if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return
    const link = event.target.closest('a[href]')
    if (!link || !isInternalPage(link)) return
    event.preventDefault()
    this.leave(link.href, event)
  }

  // Précharge la page visée dès le survol : la transition masque le reste du chargement
  prefetch(event) {
    const link = event.target.closest && event.target.closest('a[href]')
    if (!link || this.prefetched.has(link.href) || !isInternalPage(link)) return
    this.prefetched.add(link.href)
    const hint = document.createElement('link')
    hint.rel = 'prefetch'
    hint.href = link.href
    document.head.appendChild(hint)
  }

  reset() {
    this.leaving = false
    gsap.killTweensOf([this.el, this.mark])
    gsap.set([this.el, this.mark], { clearProps: 'all' })
    document.documentElement.classList.remove('pt-enter')
    document.querySelectorAll('.page-transition-ring').forEach((ring) => ring.remove())
    markPageReady()
  }
}
