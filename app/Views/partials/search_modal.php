<!-- Navigation Search Modal -->
<div class="nav-search-modal" id="navSearchModal" role="dialog" aria-modal="true" aria-label="Search HF VI">
  <div class="nav-search-panel">
    <form class="nav-search-form" action="/search" method="GET">
      <i class="fa-solid fa-magnifying-glass" style="font-size: 1.1rem; color: var(--accent);"></i>
      <input
        type="search"
        name="q"
        id="navSearchInput"
        class="nav-search-input"
        aria-label="Search launchers and tutorials"
        placeholder="Search launchers and tutorials..."
        autocomplete="off"
        spellcheck="false"
      >
      <button type="submit" class="nav-search-submit" title="Submit Search" aria-label="Submit search">
        <i class="fa-solid fa-arrow-right"></i>
      </button>
      <button type="button" class="nav-search-close" id="searchCloseBtn" title="Close (Esc)" aria-label="Close search">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </form>

    <div class="nav-search-suggestions" id="searchSuggestions">
      <p class="nav-search-hint">Type at least 2 characters to search launchers and tutorials...</p>
    </div>
  </div>
</div>
