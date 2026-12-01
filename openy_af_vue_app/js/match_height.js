// Selectors that are kept equal, with the number of components that asked for
// each. One resize listener serves all of them and exists while there is one.
const selectors = new Map();

function updateAll() {
  selectors.forEach(function (count, selector) {
    update(selector);
  });
}

function update(selector) {
  const items = Array.from(document.querySelectorAll(selector));
  items.forEach(function (item) {
    item.style.height = '';
  });
  rowsOf(items).forEach(setRowHeight);
}

/**
 * Gives the elements of a selector equal heights per row.
 *
 * Rows are the elements with the same top offset (1px tolerance), as the
 * jQuery matchHeight plugin grouped them; runs now and on every resize.
 *
 * @param {string} selector
 *   CSS selector of the elements.
 *
 * @return {function}
 *   Call it when the component is destroyed: it ends the resizing for this
 *   call and removes the window listener when no selector is left.
 */
export default function matchHeight(selector) {
  if (selectors.size === 0) {
    window.addEventListener('resize', updateAll);
  }
  selectors.set(selector, (selectors.get(selector) || 0) + 1);
  update(selector);
  return function stop() {
    const count = selectors.get(selector) - 1;
    if (count > 0) {
      selectors.set(selector, count);
      return;
    }
    selectors.delete(selector);
    if (selectors.size === 0) {
      window.removeEventListener('resize', updateAll);
    }
  };
}

function rowsOf(items) {
  const rows = [];
  items.forEach(function (item) {
    const top = item.getBoundingClientRect().top + window.scrollY;
    const last = rows[rows.length - 1];
    if (last && Math.abs(last.top - top) <= 1) {
      last.items.push(item);
      return;
    }
    rows.push({top, items: [item]});
  });
  return rows.map(function (row) {
    return row.items;
  });
}

function setRowHeight(row) {
  const tallest = Math.max(...row.map(function (item) {
    return item.getBoundingClientRect().height;
  }));
  row.forEach(function (item) {
    const style = window.getComputedStyle(item);
    const extra = style.boxSizing === 'border-box' ? 0 :
      ['paddingTop', 'paddingBottom', 'borderTopWidth', 'borderBottomWidth']
        .reduce(function (sum, name) {
          return sum + parseFloat(style[name]);
        }, 0);
    item.style.height = (tallest - extra) + 'px';
  });
}
