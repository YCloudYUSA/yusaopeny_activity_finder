/**
 * Gives the elements of a selector equal heights per row.
 *
 * Rows are the elements with the same top offset (1px tolerance), as the
 * jQuery matchHeight plugin grouped them; runs now and on every resize.
 *
 * @param {string} selector
 *   CSS selector of the elements.
 */
export default function matchHeight(selector) {
  const update = function () {
    const items = Array.from(document.querySelectorAll(selector));
    items.forEach(function (item) {
      item.style.height = '';
    });
    rowsOf(items).forEach(setRowHeight);
  };
  update();
  window.addEventListener('resize', update);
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
