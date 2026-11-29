const FALLBACK_ERROR = 'Le message n’a pas pu être envoyé, réessayez plus tard.'

export default class Contact {
  constructor(el) {
    this.el = el
    this.init()
  }

  init() {
    this.form = this.el.querySelector('.contact--form')
    if (!this.form) return
    this.status = this.form.querySelector('.contact--status')
    this.button = this.form.querySelector('[type="submit"]')
    this.form.addEventListener('submit', (event) => this.submit(event))
  }

  async submit(event) {
    event.preventDefault()
    // Dans l'éditeur, le formulaire n'est qu'un aperçu
    if (this.el.closest('.editor-styles-wrapper')) return

    this.form.querySelectorAll('[aria-invalid]').forEach((field) => field.removeAttribute('aria-invalid'))
    this.button.disabled = true
    this.setStatus('Envoi en cours…')

    try {
      // getAttribute : le champ caché name="action" masque la propriété form.action
      const response = await fetch(this.form.getAttribute('action'), {
        method: 'POST',
        body: new FormData(this.form),
        credentials: 'same-origin',
      })
      const result = await response.json()
      const data = result && result.data ? result.data : {}

      if (result && result.success) {
        this.form.reset()
        this.setStatus(data.message || 'Merci, votre message a bien été envoyé.', 'success')
      } else {
        this.setStatus(data.message || FALLBACK_ERROR, 'error')
        const field = data.field ? this.form.elements.namedItem(data.field) : null
        if (field) {
          field.setAttribute('aria-invalid', 'true')
          field.focus()
        }
      }
    } catch (error) {
      this.setStatus(FALLBACK_ERROR, 'error')
    }

    this.button.disabled = false
  }

  setStatus(text, state = '') {
    if (!this.status) return
    this.status.textContent = text
    this.status.dataset.state = state
  }
}
