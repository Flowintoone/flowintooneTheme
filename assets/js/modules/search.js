(function () {
  // Elements
  const input   = document.getElementById('searchInput');
  const button  = document.getElementById('searchBtn');
  const results = document.getElementById('searchResults');
  const loadMoreBtn = document.getElementById('searchLoadMore'); // optional button

  if (!input || !results) return;

  // Config from PHP
  const AJAX_URL  = (window.MyAjax && MyAjax.ajaxurl) || window.ajaxurl;
  const NONCE     = window.MyAjax && MyAjax.nonce;
  const MINLEN    = (window.MyAjax && MyAjax.minLength) || 2;
  const PER_PAGE  = (window.MyAjax && MyAjax.perPage) || 8;

  // Delay for live typing (5 seconds)
  const LIVE_WAIT_MS = 5000;

  let currentQuery = '';
  let page = 1;
  let isLoading = false;

  // Debounce
  let t = null;
  const debounce = (fn, delay = 300) => (...args) => {
    clearTimeout(t);
    t = setTimeout(() => fn(...args), delay);
  };

  function setLoading(state) {
    isLoading = state;
    if (state && page === 1) {
      results.innerHTML = `
        <div class="flex items-center gap-2 text-sm opacity-80">
          <span class="inline-block animate-spin border border-current border-t-transparent rounded-full w-4 h-4"></span>
          <span>Searching…</span>
        </div>`;
    }
    if (loadMoreBtn) {
      loadMoreBtn.disabled = state;
      loadMoreBtn.textContent = state ? 'Loading…' : 'Load more';
    }
  }

  function renderAppend(html) {
    if (page === 1) {
      results.innerHTML = html;
    } else {
      const temp = document.createElement('div');
      temp.innerHTML = html;
      while (temp.firstChild) results.appendChild(temp.firstChild);
    }
  }

  async function performSearch(q, nextPage = 1) {
    if (isLoading) return;
    if (!q || q.length < MINLEN) {
      results.innerHTML = `<p class="text-sm opacity-70">Type at least ${MINLEN} characters…</p>`;
      if (loadMoreBtn) loadMoreBtn.classList.add('hidden');
      return;
    }

    setLoading(true);

    try {
      const body = new URLSearchParams();
      body.append('action', 'my_ajax_search');
      body.append('query', q);
      body.append('page', String(nextPage));
      body.append('perPage', String(PER_PAGE));
      body.append('nonce', NONCE || '');

      const res = await fetch(AJAX_URL, {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body
      });

      const json = await res.json();
      if (!json.success) throw new Error(json.data?.message || 'Search failed.');

      const { html, has_more } = json.data;

      page = nextPage;
      renderAppend(html);

      if (loadMoreBtn) {
        if (has_more) {
          loadMoreBtn.classList.remove('hidden');
        } else {
          loadMoreBtn.classList.add('hidden');
        }
      }

    } catch (err) {
      console.error(err);
      results.innerHTML = `<p class="text-red-600">Sorry, something went wrong.</p>`;
      if (loadMoreBtn) loadMoreBtn.classList.add('hidden');
    } finally {
      setLoading(false);
    }
  }

  // Handlers
  const startSearch = (q, p = 1) => {
    currentQuery = q.trim();
    page = p;
    performSearch(currentQuery, page);
  };

  // Button click (instant)
  if (button) {
    button.addEventListener('click', () => startSearch(input.value, 1));
  }

  // Enter key (instant)
  input.addEventListener('keydown', (e) => {
    if (e.key === 'Enter') {
      e.preventDefault();
      startSearch(input.value, 1);
    }
  });

  // Live search (debounced for 5 seconds)
  input.addEventListener('input', debounce(() => startSearch(input.value, 1), LIVE_WAIT_MS));

  // Load more
  if (loadMoreBtn) {
    loadMoreBtn.addEventListener('click', () => {
      if (!isLoading) startSearch(currentQuery, page + 1);
    });
  }
})();
