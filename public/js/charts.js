/**
 * Polling system for real-time fragrance updates.
 * Checks for changes every 10 seconds and refreshes the display.
 */

const FragrancePoller = (() => {
  let config = null;
  let pollingInterval = null;
  let previousFragranceIds = new Set();

  /**
   * Initialize the poller with config from the page.
   */
  function init() {
    const configScript = document.getElementById('charts-config');
    if (!configScript) {
      console.error('Config script not found');
      return;
    }

    try {
      config = JSON.parse(configScript.textContent);
    } catch (e) {
      console.error('Failed to parse config:', e);
      return;
    }

    // Initialize with current cards
    syncCurrentCardIds();

    // Wire page controls that were previously inline in the view.
    bindSortControls();
    bindRowsPerPageControls();

    // Start polling every 10 seconds
    startPolling();
  }

  /**
   * Apply sorting from the dropdown/button by navigating with query params.
   */
  function bindSortControls() {
    const sortSelect = document.getElementById('sort');
    const sortBtn = document.getElementById('sort-btn');

    if (!sortSelect || !sortBtn) {
      return;
    }

    sortSelect.value = config.order || 'default';

    const applySort = () => {
      const nextUrl = new URL(window.location.href);
      nextUrl.searchParams.set('order', sortSelect.value || 'default');
      nextUrl.searchParams.set('page-number', '1');
      nextUrl.searchParams.set('rows-per-page', String(config.rowsPerPage));
      window.location.href = nextUrl.toString();
    };

    sortBtn.addEventListener('click', applySort);

    sortSelect.addEventListener('keydown', (event) => {
      if (event.key === 'Enter') {
        event.preventDefault();
        applySort();
      }
    });
  }

  /**
   * Apply rows-per-page changes while preserving current order.
   */
  function bindRowsPerPageControls() {
    const rowsInputs = document.querySelectorAll('input[name="rows"]');
    if (!rowsInputs.length) {
      return;
    }

    rowsInputs.forEach((input) => {
      input.addEventListener('change', (event) => {
        const nextUrl = new URL(window.location.href);
        nextUrl.searchParams.set('page-number', '1');
        nextUrl.searchParams.set('rows-per-page', event.target.value);
        nextUrl.searchParams.set('order', config.order || 'default');
        window.location.href = nextUrl.toString();
      });
    });
  }

  /**
   * Store the IDs of currently displayed fragrances.
   */
  function syncCurrentCardIds() {
    previousFragranceIds.clear();
    document.querySelectorAll('#fragrances-sec .card').forEach((card) => {
      const editLink = card.querySelector('.edit-pill');
      if (editLink && editLink.href) {
        const id = extractFragranceId(editLink.href);
        if (id) {
          previousFragranceIds.add(id);
        }
      }
    });
  }

  /**
   * Extract fragrance ID from the edit link URL.
   * Example: "../../index.php?action=fragrance&id=5" -> "5"
   */
  function extractFragranceId(url) {
    const match = url.match(/[?&]id=(\d+)/);
    return match ? match[1] : null;
  }

  /**
   * Start the polling interval.
   */
  function startPolling() {
    // Clear any existing interval
    if (pollingInterval) {
      clearInterval(pollingInterval);
    }

    // Poll every 10 seconds
    pollingInterval = setInterval(poll, 10000);
  }

  /**
   * Stop the polling interval.
   */
  function stopPolling() {
    if (pollingInterval) {
      clearInterval(pollingInterval);
      pollingInterval = null;
    }
  }

  /**
   * Main polling function: fetch fresh data and detect changes.
   */
  async function poll() {
    try {
      // Build API URL with current page, limit, and order
      const apiUrl = buildApiUrl();

      // Fetch fresh fragrance data from the API
      const response = await fetch(apiUrl);
      if (!response.ok) {
        console.error(`API request failed: ${response.status}`);
        return;
      }

      const apiData = await response.json();
      if (apiData.status !== 'success' || !Array.isArray(apiData.data)) {
        console.error('Invalid API response:', apiData);
        return;
      }

      // Extract IDs from the fetched data
      const currentFragranceIds = new Set(
        apiData.data.map((fragrance) => String(fragrance.id))
      );

      // Check if there are any changes
      if (hasChanges(currentFragranceIds)) {
        console.log(
          'Fragrance changes detected: refreshing display',
          {
            previous: Array.from(previousFragranceIds),
            current: Array.from(currentFragranceIds),
          }
        );

        // Update the display with fresh HTML from charts-api.php
        await refreshDisplay();

        // Sync the new cards
        syncCurrentCardIds();
      }
    } catch (error) {
      console.error('Polling error:', error);
    }
  }

  /**
   * Build the API URL with current configuration.
   */
  function buildApiUrl() {
    const params = new URLSearchParams({
      page: config.currentPage,
      limit: config.rowsPerPage,
      order: config.order,
    });

    return `${config.apiUrl}?${params.toString()}`;
  }

  /**
   * Check if there are differences between current and previous IDs.
   */
  function hasChanges(currentIds) {
    // If set sizes differ, there are changes
    if (currentIds.size !== previousFragranceIds.size) {
      return true;
    }

    // Check if all current IDs are in previous set
    for (const id of currentIds) {
      if (!previousFragranceIds.has(id)) {
        return true;
      }
    }

    return false;
  }

  /**
   * Refresh the fragrance display by fetching fresh HTML from charts-api.php.
   */
  async function refreshDisplay() {
    try {
      // Build the charts-api.php URL with current parameters
      const chartsApiUrl = buildChartsApiUrl();

      const response = await fetch(chartsApiUrl);
      if (!response.ok) {
        console.error(
          `Charts API request failed: ${response.status}`,
          chartsApiUrl
        );
        return;
      }

      const data = await response.json();
      if (!data.cardsHtml) {
        console.error('Invalid charts API response:', data);
        return;
      }

      // Update the fragrances section with new HTML
      const fragrancesSection = document.getElementById('fragrances-sec');
      if (fragrancesSection) {
        fragrancesSection.innerHTML = data.cardsHtml;

        // Update pagination if provided
        if (data.pagination) {
          updatePagination(data.pagination);
        }
      }
    } catch (error) {
      console.error('Failed to refresh display:', error);
    }
  }

  /**
   * Build the charts-api.php URL with current parameters.
   */
  function buildChartsApiUrl() {
    const params = new URLSearchParams({
      'page-number': config.currentPage,
      'rows-per-page': config.rowsPerPage,
      order: config.order,
    });

    const chartsApiBase = config.chartsApiUrl || '/app/controllers/api/charts-api.php';
    return `${chartsApiBase}?${params.toString()}`;
  }

  /**
   * Update pagination info if needed.
   */
  function updatePagination(pagination) {
    const pageInfo = document.getElementById('page-info');
    if (pageInfo && pagination.currentPage && pagination.totalPages) {
      pageInfo.textContent = `Page ${pagination.currentPage} of ${pagination.totalPages}`;
    }
  }

  /**
   * Public API
   */
  return {
    init,
    stopPolling,
    startPolling,
  };
})();

// Initialize the poller when the DOM is ready
if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', () => {
    FragrancePoller.init();
  });
} else {
  FragrancePoller.init();
}
