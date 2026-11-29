import { initFilters } from '../../assets/js/utils/filters.js'

export default class PostList {
  constructor(el) {
    this.el = el
    this.init()
  }

  init() {
    initFilters(this.el, 'post-list')
  }
}
