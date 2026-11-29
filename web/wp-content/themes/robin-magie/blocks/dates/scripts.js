import { gsap } from 'gsap'
import { motionAllowed } from '../../assets/js/utils/motion.js'

const pad = (n) => String(n).padStart(2, '0')
const toIso = (date) => `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())}`

export default class Dates {
  constructor(el) {
    this.el = el
    this.body = el.querySelector('.dates--grid tbody')
    this.monthLabel = el.querySelector('.dates--month')
    this.panels = new Map([...el.querySelectorAll('.dates--detail')].map((panel) => [panel.dataset.date, panel]))
    this.selected = null
    this.init()
  }

  init() {
    // Le mois affiché est celui du prochain spectacle (à défaut le dernier, à défaut aujourd'hui)
    const dates = [...this.panels.keys()].sort()
    const today = toIso(new Date())
    const start = dates.find((iso) => iso >= today) || dates[dates.length - 1] || today
    const [year, month] = start.split('-').map(Number)
    this.year = year
    this.month = month - 1

    this.el.querySelector('.dates--prev').addEventListener('click', () => this.shift(-1))
    this.el.querySelector('.dates--next').addEventListener('click', () => this.shift(1))

    if (dates.length) this.select(start, false)
    this.render()
  }

  shift(step) {
    const date = new Date(this.year, this.month + step, 1)
    this.year = date.getFullYear()
    this.month = date.getMonth()
    this.render()
  }

  render() {
    const first = new Date(this.year, this.month, 1)
    const offset = (first.getDay() + 6) % 7 // la semaine commence le lundi
    const days = new Date(this.year, this.month + 1, 0).getDate()
    const monthName = new Intl.DateTimeFormat('fr-FR', { month: 'long' }).format(first)
    this.monthLabel.textContent = `${monthName} ${this.year}`

    const rows = []
    for (let start = 0; start < offset + days; start += 7) {
      const row = document.createElement('tr')
      for (let cell = start; cell < start + 7; cell++) {
        const day = cell - offset + 1
        const td = document.createElement('td')
        if (day >= 1 && day <= days) td.append(this.day(day, monthName))
        row.append(td)
      }
      rows.push(row)
    }
    this.body.replaceChildren(...rows)
  }

  day(day, monthName) {
    const iso = `${this.year}-${pad(this.month + 1)}-${pad(day)}`
    const panel = this.panels.get(iso)

    // Jour sans spectacle : simple chiffre, rien à cliquer
    if (!panel) {
      const span = document.createElement('span')
      span.className = 'dates--day'
      span.textContent = day
      return span
    }

    // Jour avec spectacle : bouton avec un rond bleu
    const title = panel.querySelector('.dates--detail-title')
    const button = document.createElement('button')
    button.type = 'button'
    button.className = 'dates--day dates--day-show'
    button.dataset.date = iso
    button.setAttribute('aria-pressed', String(iso === this.selected))
    button.setAttribute('aria-label', `${day} ${monthName} ${this.year}${title ? ' : ' + title.textContent : ''}`)
    button.append(document.createTextNode(day))
    const dot = document.createElement('span')
    dot.className = 'dates--dot'
    dot.setAttribute('aria-hidden', 'true')
    button.append(dot)
    button.addEventListener('click', () => this.select(iso))
    return button
  }

  select(iso, animate = true) {
    this.selected = iso
    this.panels.forEach((panel, date) => { panel.hidden = date !== iso })
    this.el.querySelectorAll('.dates--day-show').forEach((button) => {
      button.setAttribute('aria-pressed', String(button.dataset.date === iso))
    })

    const panel = this.panels.get(iso)
    if (animate && panel && motionAllowed()) {
      gsap.fromTo(panel, { opacity: 0, y: 16 }, { opacity: 1, y: 0, duration: 0.5, ease: 'power3.out', overwrite: true })
    }
  }
}
