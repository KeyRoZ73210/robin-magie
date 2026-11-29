import { motionAllowed } from '../../assets/js/utils/motion.js'

export default class Header {
  constructor(el) {
    this.el = el
    this.init()
  }

  init() {
    if (motionAllowed()) this.autoHide()
    this.button = this.el.querySelector('.header--burger')
    this.panel = this.el.querySelector('.header--panel')
    if (!this.button || !this.panel) return

    this.button.addEventListener('click', () => this.toggle(this.panel.hidden))
    // Retour arrière depuis le cache du navigateur : le menu ne doit pas rester ouvert
    window.addEventListener('pageshow', (event) => { if (event.persisted) this.toggle(false) })
    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape' && !this.panel.hidden) {
        this.toggle(false)
        this.button.focus()
      }
    })

    // Le panneau se referme si l'écran passe en mode ordinateur, où le menu principal prend le relais
    if (this.el.querySelector('.header--nav')) {
      window.matchMedia('(min-width: 992px)').addEventListener('change', (event) => {
        if (event.matches) this.toggle(false)
      })
    }
  }

  // En descendant, le header s'efface pour laisser la place au contenu ; il revient dès qu'on remonte
  autoHide() {
    let last = window.scrollY
    let frame = 0
    const update = () => {
      const y = window.scrollY
      const menuOpen = this.panel && !this.panel.hidden
      const hide = y > 160 && y > last && !menuOpen && !this.el.contains(document.activeElement)
      this.el.classList.toggle('header--hidden', hide)
      this.el.classList.toggle('header--scrolled', y > 10)
      last = y
      frame = 0
    }
    window.addEventListener('scroll', () => { if (!frame) frame = requestAnimationFrame(update) }, { passive: true })
  }

  toggle(open) {
    this.panel.hidden = !open
    this.button.setAttribute('aria-expanded', String(open))
    this.button.setAttribute('aria-label', open ? 'Fermer le menu' : 'Ouvrir le menu')
    document.documentElement.classList.toggle('is-menu-open', open)
  }
}
