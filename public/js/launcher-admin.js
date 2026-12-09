document.addEventListener('click', (event) => {
  const addAssetButton = event.target.closest('[data-add-asset]');
  if (!addAssetButton) return;
  const form = addAssetButton.closest('form');
  const list = form && form.querySelector('[data-assets-list]');
  const source = list && list.querySelector('.vi-asset-fields');
  if (!source) return;
  const fields = source.cloneNode(true);
  fields.querySelectorAll('input').forEach(input => { input.value = ''; });
  list.append(fields);
});

const launcherSearch = document.querySelector('[data-launcher-search]');
if (launcherSearch) {
  const launcherEntries = [...document.querySelectorAll('[data-launcher-entry]')];
  const visibleCount = document.querySelector('[data-launcher-visible-count]');
  const emptyState = document.querySelector('[data-launcher-empty]');

  launcherSearch.addEventListener('input', () => {
    const query = launcherSearch.value.trim().toLocaleLowerCase();
    let visible = 0;

    launcherEntries.forEach(entry => {
      const matches = entry.dataset.searchText.includes(query);
      entry.hidden = !matches;
      if (matches) visible += 1;
    });

    if (visibleCount) visibleCount.textContent = String(visible);
    if (emptyState) emptyState.hidden = visible > 0 || launcherEntries.length === 0;
  });
}
