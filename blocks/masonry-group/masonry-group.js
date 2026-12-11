document.addEventListener('DOMContentLoaded', () => {
  if(CSS.supports('display', 'grid-lanes')) return false;  
  document.querySelectorAll('.is-style-masonry.is-layout-grid').forEach((grid) => {
    const gap = parseFloat(getComputedStyle(grid).getPropertyValue('--masonry-gap')) || 0;

    const resize = (item) => {
      const h = item.getBoundingClientRect().height;
      item.style.gridRowEnd = 'span ' + Math.ceil(h + gap);
    };

    // ResizeObserver fires on load, image load, font load and viewport changes
    const ro = new ResizeObserver((entries) => entries.forEach((e) => resize(e.target)));
    Array.from(grid.children).forEach((item) => ro.observe(item));
  });
});