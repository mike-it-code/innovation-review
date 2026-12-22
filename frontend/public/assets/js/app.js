/* Innovation Review — lightweight interactions for the Astro frontend. */
(() => {
  "use strict";

  const $ = (selector, root = document) => root.querySelector(selector);
  const $$ = (selector, root = document) => Array.from(root.querySelectorAll(selector));

  /* Dialogs */
  const mobileMenu = $("#mobileMenu");
  const searchDialog = $("#searchDialog");
  const noticeDialog = $("#noticeDialog");
  let returnFocus = null;
  let searchTimer = null;
  let searchController = null;

  function openDialog(dialog) {
    if (!dialog || dialog.open) return;
    returnFocus = document.activeElement;
    dialog.showModal();
  }

  function closeDialog(dialog) {
    if (!dialog || !dialog.open) return;
    dialog.close();
  }

  [mobileMenu, searchDialog, noticeDialog].filter(Boolean).forEach((dialog) => {
    dialog.addEventListener("close", () => {
      if (returnFocus && document.contains(returnFocus)) returnFocus.focus();
      returnFocus = null;
    });
    dialog.addEventListener("click", (event) => {
      if (event.target === dialog) dialog.close();
    });
  });

  document.addEventListener("click", (event) => {
    const target = event.target instanceof Element ? event.target : null;
    if (!target) return;

    const opener = target.closest("[data-open-menu]");
    if (opener) {
      closeDialog(searchDialog);
      openDialog(mobileMenu);
      return;
    }

    const close = target.closest("[data-close-dialog]");
    if (close) {
      closeDialog(close.closest("dialog"));
      return;
    }

    const searchOpener = target.closest("[data-open-search]");
    if (searchOpener) {
      closeDialog(mobileMenu);
      openDialog(searchDialog);
      setTimeout(() => { const input = $("#siteSearch"); if (input) input.focus(); }, 30);
      return;
    }

    const suggestion = target.closest("[data-search-suggestion]");
    if (suggestion) {
      const input = $("#siteSearch");
      if (input) {
        input.value = suggestion.getAttribute("data-search-suggestion") || "";
        input.focus();
        runSearch(input.value);
      }
      return;
    }

    const noticeLink = target.closest("[data-notice]");
    if (noticeLink) {
      event.preventDefault();
      const title = $("#noticeTitle");
      if (title) title.textContent = noticeLink.getAttribute("data-notice") || "This destination is still being built.";
      openDialog(noticeDialog);
      return;
    }

    const menuLink = target.closest("[data-menu-link]");
    if (menuLink && mobileMenu && mobileMenu.open) closeDialog(mobileMenu);
  });

  document.addEventListener("keydown", (event) => {
    if (event.key === "Escape") {
      [mobileMenu, searchDialog, noticeDialog].forEach((dialog) => { if (dialog && dialog.open) dialog.close(); });
    }
    if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === "k") {
      event.preventDefault();
      closeDialog(mobileMenu);
      openDialog(searchDialog);
      setTimeout(() => { const input = $("#siteSearch"); if (input) input.focus(); }, 30);
    }
  });

  /* Search — uses the Laravel-backed search endpoint through the Astro server */
  const searchForm = $("#searchForm");
  const searchInput = $("#siteSearch");
  const searchStatus = $("#searchStatus");
  const searchResults = $("#searchResults");

  function setSearchStatus(message) {
    if (searchStatus) searchStatus.textContent = message;
  }

  function makeCategory(story) {
    const category = document.createElement("span");
    category.className = `cat cat--${story.category?.color_key || "markets"}`;
    category.textContent = story.category?.name || story.type || "Story";
    return category;
  }

  function renderResults(stories) {
    if (!searchResults) return;
    searchResults.replaceChildren();
    stories.forEach((story) => {
      const item = document.createElement("li");
      item.className = "search-result";
      const link = document.createElement("a");
      link.href = story.url;
      if (story.is_pdf) {
        link.target = "_blank";
        link.rel = "noopener";
      }
      const title = document.createElement("h3");
      title.textContent = story.title;
      if (story.is_pdf) {
        const note = document.createElement("span");
        note.className = "sr-only";
        note.textContent = " (opens in a new tab)";
        title.append(note);
      }
      const dek = document.createElement("p");
      dek.textContent = story.dek || "";
      link.append(makeCategory(story), title, dek);
      item.append(link);
      searchResults.append(item);
    });
  }

  async function runSearch(query) {
    const term = query.trim();
    if (!searchResults || !searchStatus) return;
    if (searchController) searchController.abort();
    if (!term) {
      searchResults.replaceChildren();
      setSearchStatus("Search stories, reports and essays");
      return;
    }
    if (term.length < 2) {
      searchResults.replaceChildren();
      setSearchStatus("Type at least two characters to search.");
      return;
    }
    searchController = new AbortController();
    setSearchStatus(`Searching for “${term}”…`);
    try {
      const response = await fetch(`/api/search?q=${encodeURIComponent(term)}`, { signal: searchController.signal, headers: { Accept: "application/json" } });
      if (!response.ok) throw new Error("Search failed");
      const data = await response.json();
      const results = data.results || [];
      renderResults(results);
      setSearchStatus(results.length ? `${results.length} ${results.length === 1 ? "story" : "stories"} found for “${term}”` : `No stories found for “${term}”. Try “banking”, “insurance” or “leadership”.`);
    } catch (error) {
      if (error.name !== "AbortError") setSearchStatus("Search is unavailable right now. Please try again.");
    }
  }

  if (searchInput) {
    searchInput.addEventListener("input", () => {
      window.clearTimeout(searchTimer);
      searchTimer = window.setTimeout(() => runSearch(searchInput.value), 180);
    });
  }
  if (searchForm) {
    searchForm.addEventListener("submit", (event) => {
      event.preventDefault();
      runSearch(searchInput ? searchInput.value : "");
    });
  }

  /* Desk filter */
  const filterButtons = $$(".filter-btn");
  const storyGrid = $("#storyGrid");
  if (filterButtons.length && storyGrid) {
    const cards = $$(".story-card", storyGrid);
    filterButtons.forEach((button) => {
      button.addEventListener("click", () => {
        const filter = button.getAttribute("data-filter") || "all";
        let visible = 0;
        cards.forEach((card) => {
          const show = filter === "all" || card.getAttribute("data-category") === filter;
          card.hidden = !show;
          if (show) visible += 1;
        });
        filterButtons.forEach((b) => b.setAttribute("aria-pressed", String(b === button)));
        storyGrid.classList.toggle("is-single", visible === 1);
        const status = $("#filterStatus");
        if (status) status.textContent = `Showing ${visible} ${visible === 1 ? "story" : "stories"}${filter === "all" ? "" : ` in ${button.textContent.trim()}`}.`;
      });
    });
  }

  /* Newsletter — forwards to Laravel via an Astro API route */
  $$("[data-newsletter-form]").forEach((form) => {
    const input = $('input[type="email"]', form);
    const status = $(".form-status", form);
    if (!input || !status) return;
    let busy = false;
    form.addEventListener("submit", async (event) => {
      event.preventDefault();
      if (busy) return;
      const value = input.value.trim();
      input.setAttribute("aria-invalid", "false");
      if (!value) {
        input.setAttribute("aria-invalid", "true");
        status.textContent = "Enter your email address.";
        input.focus();
        return;
      }
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
        input.setAttribute("aria-invalid", "true");
        status.textContent = "Enter a valid email address.";
        input.focus();
        return;
      }
      busy = true;
      status.textContent = "Subscribing…";
      try {
        const response = await fetch("/api/newsletter", { method: "POST", headers: { "Content-Type": "application/json", Accept: "application/json" }, body: JSON.stringify({ email: value }) });
        const data = await response.json().catch(() => ({}));
        if (!response.ok) {
          const message = data.errors?.email?.[0] || data.message || "We could not add that email. Please try again.";
          status.textContent = message;
          input.setAttribute("aria-invalid", "true");
          return;
        }
        form.reset();
        input.setAttribute("aria-invalid", "false");
        status.textContent = data.message || "You are on the list. Watch your inbox for the Daily Brief.";
      } catch (error) {
        status.textContent = "We could not reach the server. Please try again.";
      } finally {
        busy = false;
      }
    });
  });

  /* Sticky navigation + active section on the homepage */
  const navLinks = $$(".nav-link[data-nav]");
  const sections = navLinks.map((link) => {
    const id = link.getAttribute("data-nav");
    return { link, section: id && id !== "top" ? document.getElementById(id) : null };
  }).filter((item) => item.section);

  if (sections.length && document.body.classList.contains("home")) {
    const nav = $("#siteNav");
    const updateActive = () => {
      const navHeight = nav ? nav.getBoundingClientRect().height : 60;
      const offset = window.scrollY + navHeight + 80;
      let active = "top";
      let best = -1;
      sections.forEach(({ link, section }) => {
        const top = section.getBoundingClientRect().top + window.scrollY;
        if (top <= offset && top > best) { best = top; active = link.getAttribute("data-nav"); }
      });
      navLinks.forEach((link) => {
        if (link.getAttribute("data-nav") === active) link.setAttribute("aria-current", "location");
        else link.removeAttribute("aria-current");
      });
    };
    let ticking = false;
    window.addEventListener("scroll", () => {
      if (ticking) return;
      ticking = true;
      window.requestAnimationFrame(() => { updateActive(); ticking = false; });
    }, { passive: true });
    window.addEventListener("resize", updateActive, { passive: true });
    updateActive();
  }
})();
