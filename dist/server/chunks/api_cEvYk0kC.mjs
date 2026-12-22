import { _ as InvalidComponentArgs, t as AstroError } from "./errors_BzAfz279.mjs";
import { f as renderTemplate, g as addAttribute, l as renderSlot, m as renderHead, p as maybeRenderHead, r as renderComponent } from "./server_CPMcIV9s.mjs";
import { t as createAstro } from "./compiler_CmW_sOQw.mjs";
import process from "node:process";
// node_modules/@astrojs/runtime/dist/internal/server/astro-component.js
function baseCreateComponent(cb, moduleId, propagation) {
	const name = moduleId?.split("/").pop()?.replace(".astro", "") ?? "";
	const fn = function(result, props, slots) {
		if (arguments.length !== 3 || !result || typeof result !== "object") throw new AstroError({
			...InvalidComponentArgs,
			message: InvalidComponentArgs.message(name)
		});
		return cb(result, props, slots);
	};
	Object.defineProperty(fn, "name", {
		value: name,
		writable: false
	});
	fn.isAstroComponentFactory = true;
	fn.moduleId = moduleId;
	fn.propagation = propagation;
	return fn;
}
function createComponentWithOptions(opts) {
	return baseCreateComponent(opts.factory, opts.moduleId, opts.propagation);
}
function createComponent(arg1, moduleId, propagation) {
	if (typeof arg1 === "function") return baseCreateComponent(arg1, moduleId, propagation);
	else return createComponentWithOptions(arg1);
}
// src/lib/site.ts
function getTrending(home) {
	const candidates = [];
	if (home.hero) candidates.push(home.hero);
	candidates.push(...home.editor_picks, ...home.stories);
	const seen = /* @__PURE__ */ new Set();
	const links = [];
	for (const story of candidates) {
		if (seen.has(story.slug)) continue;
		seen.add(story.slug);
		const short = story.title.length > 38 ? story.title.split(/[.:]/)[0].slice(0, 38) : story.title;
		links.push({
			label: short,
			url: story.url,
			external: story.is_pdf
		});
		if (links.length === 5) break;
	}
	return links;
}
function adminUrl(path = "") {
	return `${"https://admin.innovationreview.co.ke".replace(/\/$/, "")}${path}`;
}
// src/components/SiteHeader.astro
createAstro("https://astro.build");
var $$SiteHeader = createComponent(($$result, $$props, $$slots) => {
	const Astro = $$result.createAstro($$props, $$slots);
	Astro.self = $$SiteHeader;
	const { home } = Astro.props;
	const trending = getTrending(home);
	const today = new Intl.DateTimeFormat("en-GB", {
		weekday: "long",
		day: "numeric",
		month: "long",
		year: "numeric",
		timeZone: "Africa/Nairobi"
	}).format(/* @__PURE__ */ new Date());
	return renderTemplate`${maybeRenderHead($$result)}<a class="skip-link" href="#main">Skip to main content</a><svg class="icon-sprite" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false"><symbol id="icon-search" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"></circle><path d="m20 20-4-4"></path></symbol><symbol id="icon-arrow-right" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"></path></symbol><symbol id="icon-arrow-up-right" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7M8 7h9v9"></path></symbol><symbol id="icon-arrow-up" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 19V5M6 11l6-6 6 6"></path></symbol><symbol id="icon-menu" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 7h16M4 12h16M4 17h16"></path></symbol><symbol id="icon-close" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m6 6 12 12M18 6 6 18"></path></symbol><symbol id="icon-file" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M14 3H6a1 1 0 0 0-1 1v16a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V8z"></path><path d="M14 3v5h5M8.5 13h7M8.5 17h5"></path></symbol><symbol id="icon-checklist" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M9 6h11M9 12h11M9 18h11M4 6l1 1 2-2M4 12l1 1 2-2M4 18l1 1 2-2"></path></symbol><symbol id="icon-route" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6l5-2 8 3 5-2v13l-5 2-8-3-5 2z"></path><path d="M8 4v13M16 7v13"></path></symbol><symbol id="icon-shield" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3 5 6v6c0 4.2 2.8 7.4 7 9 4.2-1.6 7-4.8 7-9V6z"></path><path d="m9 12 2 2 4-4"></path></symbol><symbol id="icon-share" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12v7a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-7M12 16V3M8 7l4-4 4 4"></path></symbol><symbol id="icon-bookmark" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M6 3h12v18l-6-4-6 4z"></path></symbol><symbol id="icon-x" viewBox="0 0 24 24" fill="currentColor"><path d="M18.24 2.25h3.31l-7.23 8.26 8.5 11.24h-6.65l-5.21-6.82-5.97 6.82H1.68l7.73-8.84L1.25 2.25h6.83l4.71 6.23zm-1.16 17.52h1.83L7.08 4.13H5.12z"></path></symbol><symbol id="icon-linkedin" viewBox="0 0 24 24" fill="currentColor"><path d="M4.98 3.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5ZM3 9h4v12H3zM9 9h3.8v1.7h.1c.5-1 1.8-2 3.7-2 4 0 4.7 2.6 4.7 6V21h-4v-5.5c0-1.3 0-3-1.9-3s-2.2 1.4-2.2 2.9V21H9z"></path></symbol><symbol id="icon-instagram" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="5"></rect><circle cx="12" cy="12" r="4"></circle><circle cx="17.5" cy="6.5" r="0.8" fill="currentColor" stroke="none"></circle></symbol><symbol id="icon-youtube" viewBox="0 0 24 24" fill="currentColor"><path fill-rule="evenodd" d="M21.6 7.2a2.8 2.8 0 0 0-2-2C17.8 4.7 12 4.7 12 4.7s-5.8 0-7.6.5a2.8 2.8 0 0 0-2 2A29 29 0 0 0 2 12a29 29 0 0 0 .4 4.8 2.8 2.8 0 0 0 2 2c1.8.5 7.6.5 7.6.5s5.8 0 7.6-.5a2.8 2.8 0 0 0 2-2A29 29 0 0 0 22 12a29 29 0 0 0-.4-4.8ZM10 15.5v-7l6 3.5z"></path></symbol></svg><header class="site-header"><div class="utility"><div class="wrap utility__inner"><div class="utility__meta"><span>Nairobi, Kenya</span><time${addAttribute((/* @__PURE__ */ new Date()).toISOString().slice(0, 10), "datetime")}>${today}</time></div><div class="utility__links"><a href="/#newsletter">Daily Brief</a><a${addAttribute(adminUrl("/admin/login"), "href")}>Sign in</a><a class="utility__subscribe" href="/#newsletter">Subscribe</a></div></div></div><div class="masthead"><div class="wrap masthead__inner"><a class="brand brand--masthead" href="/" aria-label="Innovation Review home"><img src="/assets/images/logo-masthead.png" width="800" height="374" alt=""></a><p class="masthead__note"><span class="masthead__tagline">${home.site.tagline}</span><span class="masthead__sub">${home.site.description}</span></p></div></div></header><nav class="site-nav" id="siteNav" aria-label="Primary navigation"><div class="wrap site-nav__inner"><a class="brand brand--compact site-nav__brand" href="/" aria-label="Innovation Review home"><img src="/assets/images/brand-mark-sm.png" width="144" height="160" alt=""><span class="brand__text" aria-hidden="true"><span>Innovation</span> <span>Review</span></span></a><ul class="nav-list"><li><a class="nav-link" href="/" data-nav="top">Home</a></li><li><a class="nav-link" href="/#magazines" data-nav="magazines">Magazines</a></li><li><a class="nav-link" href="/#reports" data-nav="reports">Reports</a></li><li><a class="nav-link" href="/events" data-nav="events">Events</a></li><li><a class="nav-link" href="/#contracts" data-nav="contracts">Contracts</a></li><li><a class="nav-link" href="/#consultancy" data-nav="consultancy">Consultancy</a></li><li><a class="nav-link" href="/#resources" data-nav="resources">Resources</a></li><li><a class="nav-link" href="/about" data-nav="about">About Our Work</a></li></ul><div class="nav-actions"><button class="nav-search" type="button" data-open-search aria-haspopup="dialog" aria-controls="searchDialog" aria-label="Search Innovation Review"><svg class="icon" aria-hidden="true"><use href="#icon-search"></use></svg><span class="nav-search__label">Search</span></button><button class="menu-toggle" type="button" data-open-menu aria-haspopup="dialog" aria-controls="mobileMenu"><svg class="icon" aria-hidden="true"><use href="#icon-menu"></use></svg><span>Menu</span></button></div></div></nav><aside class="trending" aria-label="Trending stories"><div class="wrap trending__inner"><span class="trending__label">Trending</span><ul class="trending__list">${trending.map((link) => renderTemplate`<li><a${addAttribute(link.url, "href")}${addAttribute(link.external ? "_blank" : void 0, "target")}${addAttribute(link.external ? "noopener" : void 0, "rel")}>${link.label}</a></li>`)}</ul></div></aside>`;
}, "/src/components/SiteHeader.astro", void 0);
// src/components/SiteFooter.astro
createAstro("https://astro.build");
var $$SiteFooter = createComponent(($$result, $$props, $$slots) => {
	const Astro = $$result.createAstro($$props, $$slots);
	Astro.self = $$SiteFooter;
	const { home } = Astro.props;
	return renderTemplate`${maybeRenderHead($$result)}<footer class="footer"><div class="wrap"><div class="footer__top"><div class="footer__brand"><a class="brand brand--footer" href="/" aria-label="Innovation Review home"><img src="/assets/images/logo-footer.png" width="800" height="374" alt=""></a><p>Business news, insight and ideas for Africa’s decision-makers, showcasing the continent’s novelty.</p><div class="footer__social"><a href="#" data-notice="Innovation Review on X" aria-label="Innovation Review on X"><svg class="icon" aria-hidden="true"><use href="#icon-x"></use></svg></a><a href="#" data-notice="Innovation Review on LinkedIn" aria-label="Innovation Review on LinkedIn"><svg class="icon" aria-hidden="true"><use href="#icon-linkedin"></use></svg></a><a href="#" data-notice="Innovation Review on Instagram" aria-label="Innovation Review on Instagram"><svg class="icon" aria-hidden="true"><use href="#icon-instagram"></use></svg></a><a href="#" data-notice="Innovation Review on YouTube" aria-label="Innovation Review on YouTube"><svg class="icon" aria-hidden="true"><use href="#icon-youtube"></use></svg></a></div></div><div class="footer__cols"><div class="footer__col"><h2>Sections</h2><ul><li><a href="/">Home</a></li><li><a href="/#magazines">Magazines</a></li><li><a href="/#reports">Reports</a></li><li><a href="/events">Events</a></li><li><a href="/#contracts">Contracts</a></li><li><a href="/#consultancy">Consultancy</a></li><li><a href="/#resources">Resources</a></li><li><a href="/about">About Our Work</a></li></ul></div><div class="footer__col"><h2>Work with us</h2><ul><li><a href="/#consultancy">Innovation Review Advisory</a></li><li><a href="/#contracts">Contracts board</a></li><li><a href="#" data-notice="Advertising and partnerships">Advertise with us</a></li><li><a href="#" data-notice="Partnerships">Partner with us</a></li><li><a href="#" data-notice="Pitch a story">Pitch a story</a></li></ul></div><div class="footer__col"><h2>Contact</h2><address>${home.site.email && renderTemplate`<a${addAttribute(`mailto:${home.site.email}`, "href")}>${home.site.email}</a>`}<br>${home.site.phone && renderTemplate`<span>${home.site.phone}</span>`}<span>Nairobi, Kenya</span></address></div></div></div><div class="footer__bottom"><div><p>© ${(/* @__PURE__ */ new Date()).getFullYear()} Innovation Review. All rights reserved.</p><p>Business news, analysis and ideas from across Africa.</p></div><nav class="footer__legal" aria-label="Legal and accessibility"><a href="#" data-notice="Privacy policy">Privacy</a><a href="#" data-notice="Terms of use">Terms</a><a href="#" data-notice="Accessibility statement">Accessibility</a><a class="back-to-top" href="#top">Back to top<svg class="icon icon--sm" aria-hidden="true"><use href="#icon-arrow-up"></use></svg></a></nav></div></div></footer>`;
}, "/src/components/SiteFooter.astro", void 0);
// src/components/Dialogs.astro
var $$Dialogs = createComponent(($$result, $$props, $$slots) => {
	return renderTemplate`${maybeRenderHead($$result)}<dialog class="mobile-menu" id="mobileMenu" aria-label="Site menu"><div class="mobile-menu__top"><a class="brand brand--compact" href="/" aria-label="Innovation Review home" data-menu-link><img src="/assets/images/brand-mark-sm.png" width="144" height="160" alt=""><span class="brand__text" aria-hidden="true"><span>Innovation</span> <span>Review</span></span></a><button class="dialog-close" type="button" data-close-dialog aria-label="Close menu"><svg class="icon" aria-hidden="true"><use href="#icon-close"></use></svg></button></div><div class="mobile-menu__body"><nav aria-label="Mobile primary navigation"><ol class="mobile-menu__list"><li><a href="/" data-menu-link><span>01</span>Home<svg class="icon" aria-hidden="true"><use href="#icon-arrow-right"></use></svg></a></li><li><a href="/#magazines" data-menu-link><span>02</span>Magazines<svg class="icon" aria-hidden="true"><use href="#icon-arrow-right"></use></svg></a></li><li><a href="/#reports" data-menu-link><span>03</span>Reports<svg class="icon" aria-hidden="true"><use href="#icon-arrow-right"></use></svg></a></li><li><a href="/events" data-menu-link><span>04</span>Events<svg class="icon" aria-hidden="true"><use href="#icon-arrow-right"></use></svg></a></li><li><a href="/#contracts" data-menu-link><span>05</span>Contracts<svg class="icon" aria-hidden="true"><use href="#icon-arrow-right"></use></svg></a></li><li><a href="/#consultancy" data-menu-link><span>06</span>Consultancy<svg class="icon" aria-hidden="true"><use href="#icon-arrow-right"></use></svg></a></li><li><a href="/#resources" data-menu-link><span>07</span>Resources<svg class="icon" aria-hidden="true"><use href="#icon-arrow-right"></use></svg></a></li><li><a href="/about" data-menu-link><span>08</span>About Our Work<svg class="icon" aria-hidden="true"><use href="#icon-arrow-right"></use></svg></a></li></ol></nav><div class="mobile-menu__extra"><a class="btn btn--primary btn--block" href="/#newsletter" data-menu-link>Subscribe to the Daily Brief<svg class="icon icon--sm" aria-hidden="true"><use href="#icon-arrow-right"></use></svg></a><button class="btn btn--ghost btn--block" type="button" data-open-search><svg class="icon" aria-hidden="true"><use href="#icon-search"></use></svg>Search stories</button><p>Nairobi, Kenya</p></div></div></dialog><dialog class="search-dialog" id="searchDialog" aria-labelledby="searchTitle"><div class="search-dialog__head"><h2 id="searchTitle">Search Innovation Review</h2><button class="dialog-close" type="button" data-close-dialog aria-label="Close search"><svg class="icon" aria-hidden="true"><use href="#icon-close"></use></svg></button></div><div class="search-dialog__body"><form class="search-form" id="searchForm" role="search"><div class="search-form__field"><svg class="icon" aria-hidden="true"><use href="#icon-search"></use></svg><label class="sr-only" for="siteSearch">Search stories</label><input id="siteSearch" name="q" type="search" placeholder="Try “banking”, “insurance” or “leadership”" autocomplete="off"></div><button class="btn btn--primary" type="submit">Search</button></form><div class="search-suggestions" role="group" aria-label="Suggested searches"><span>Try</span><button type="button" data-search-suggestion="banking">Banking</button><button type="button" data-search-suggestion="insurance">Insurance</button><button type="button" data-search-suggestion="leadership">Leadership</button><button type="button" data-search-suggestion="ABC Bank">ABC Bank</button></div><p class="search-status" id="searchStatus" role="status" aria-live="polite">Search stories, reports and essays</p><ul class="search-results" id="searchResults"></ul></div></dialog><dialog class="notice-dialog" id="noticeDialog" aria-labelledby="noticeTitle"><div class="dialog-head"><span class="meta-label">Coming soon</span><button class="dialog-close" type="button" data-close-dialog aria-label="Close note"><svg class="icon" aria-hidden="true"><use href="#icon-close"></use></svg></button></div><h2 id="noticeTitle">This destination is still being built.</h2><p id="noticeBody">This destination is not live just yet. Please check back soon.</p><div class="dialog-actions"><button class="btn btn--primary" type="button" data-close-dialog>Back to the site</button></div></dialog>`;
}, "/src/components/Dialogs.astro", void 0);
// src/layouts/BaseLayout.astro
createAstro("https://astro.build");
var $$BaseLayout = createComponent(($$result, $$props, $$slots) => {
	const Astro = $$result.createAstro($$props, $$slots);
	Astro.self = $$BaseLayout;
	const { title, description = "", home, bodyClass = "", canonicalPath = Astro.url.pathname } = Astro.props;
	const pageTitle = title.includes("Innovation Review") ? title : `${title} | Innovation Review`;
	const desc = description || home.site.description;
	const canonical = new URL(canonicalPath, Astro.site ?? Astro.url.origin).toString();
	return renderTemplate`<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>${pageTitle}</title><meta name="description"${addAttribute(desc, "content")}><link rel="canonical"${addAttribute(canonical, "href")}><meta property="og:title"${addAttribute(pageTitle, "content")}><meta property="og:description"${addAttribute(desc, "content")}><meta property="og:type" content="website"><meta property="og:url"${addAttribute(canonical, "content")}><meta name="twitter:card" content="summary_large_image"><meta name="theme-color" content="#063b23"><link rel="icon" type="image/png" href="/assets/favicon.png"><link rel="stylesheet" href="/assets/css/fonts-embedded.css"><link rel="stylesheet" href="/assets/css/styles.css">${renderHead($$result)}</head><body id="top"${addAttribute(bodyClass, "class")}>${renderComponent($$result, "SiteHeader", $$SiteHeader, { "home": home })}<main id="main">${renderSlot($$result, $$slots["default"])}</main>${renderComponent($$result, "SiteFooter", $$SiteFooter, { "home": home })}${renderComponent($$result, "Dialogs", $$Dialogs, {})}<script src="/assets/js/app.js" defer><\/script></body></html>`;
}, "/src/layouts/BaseLayout.astro", void 0);
// src/lib/api.ts
var base = (process.env.CMS_API_URL || "http://127.0.0.1:8000/api").replace(/\/$/, "");
async function api(path) {
	const response = await fetch(`${base}${path}`, { headers: { Accept: "application/json" } });
	if (!response.ok) throw new Error(`CMS request failed (${response.status}) for ${path}`);
	return await response.json();
}
var getHome = () => api("/home");
var getArticle = (slug) => api(`/articles/${encodeURIComponent(slug)}`);
var getPage = async (slug) => (await api(`/pages/${encodeURIComponent(slug)}`)).page;
var getEvents = async () => (await api("/events")).events;
var getEvent = async (slug) => (await api(`/events/${encodeURIComponent(slug)}`)).event;
function categoryClass(colorKey) {
	return `cat cat--${colorKey || "markets"}`;
}
function initClass(colorKey) {
	return `filter-btn filter-btn--${colorKey || "markets"}`;
}
export { getHome as a, $$BaseLayout as c, getEvents as i, createComponent as l, getArticle as n, getPage as o, getEvent as r, initClass as s, categoryClass as t };
