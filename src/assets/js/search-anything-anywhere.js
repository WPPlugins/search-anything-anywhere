function enhanceFilter(filter) {
  const summary = filter.querySelector('summary');
  const count = summary.querySelector('span');
  filter.addEventListener('change', () => {
    const total = filter.querySelectorAll('input:checked').length;
    count.textContent = total ? `(${total})` : '';
  });
  filter.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && filter.open) {
      event.preventDefault();
      filter.open = false;
      summary.focus();
    }
  });

  const search = filter.querySelector('input[type="search"]');
  if (!search) return;
  const labels = filter.querySelectorAll('label');
  const empty = filter.querySelector('[role="status"]');
  search.hidden = false;
  search.addEventListener('keydown', (event) => {
    if (event.key === 'Enter') event.preventDefault();
  });
  search.addEventListener('input', () => {
    const query = search.value.trim().toLocaleLowerCase();
    let matches = 0;
    labels.forEach((label) => {
      label.hidden = !label.textContent.toLocaleLowerCase().includes(query);
      if (!label.hidden) matches++;
    });
    empty.hidden = matches > 0;
  });
}

document.querySelectorAll('form.search-anything-anywhere-search').forEach((form) => {
  form.querySelectorAll('.saa-filter').forEach(enhanceFilter);
  if (!form.dataset.friendly) return;

  form.addEventListener('submit', (event) => {
    const data = new FormData(form);
    const term = data.get('s').trim();
    // Use native GET when the legacy path cannot represent the input.
    if (data.has('post_type[]') || ['any', '.', '..'].includes(term) || /[/\\]/.test(term)) return;

    const type = data.get('post_type') || 'any';
    const slugs = Array.from(form.querySelectorAll('input:checked'), (box) => box.value);
    // A bare slug cannot identify which of two matching taxonomies was checked.
    if (slugs.length) {
      const selected = new Set(slugs);
      const boxes = form.querySelectorAll('input[type="checkbox"]');
      if (Array.from(boxes).filter((box) => selected.has(box.value)).length > selected.size) return;
    }
    const path = [encodeURIComponent(term || 'any'), encodeURIComponent(type)];
    if (slugs.length) path.push(slugs.join('+'));
    event.preventDefault();
    window.location.assign(form.dataset.friendly + path.join('/'));
  });
});
