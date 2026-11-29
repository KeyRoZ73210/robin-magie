// Filtre les éléments `.{name}--item[data-category]` avec les boutons `.{name}--filter`.
// Un bouton sans catégorie (data-category="") affiche tout.
export function initFilters(el, name) {
  const buttons = [...el.querySelectorAll(`.${name}--filter`)]
  const items = [...el.querySelectorAll(`.${name}--item[data-category]`)]
  if (!buttons.length) return

  buttons.forEach((button) => {
    button.addEventListener('click', () => {
      const category = button.dataset.category
      buttons.forEach((other) => other.setAttribute('aria-pressed', String(other === button)))
      items.forEach((item) => {
        item.hidden = Boolean(category) && item.dataset.category !== category
      })
      document.dispatchEvent(new CustomEvent('filters:change', { detail: { items: items.filter((item) => !item.hidden) } }))
    })
  })
}
