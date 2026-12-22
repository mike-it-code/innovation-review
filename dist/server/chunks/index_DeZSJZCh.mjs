import { a as __exportAll } from "./server_DZIJLx4N.mjs";
import { f as renderTemplate, g as addAttribute, p as maybeRenderHead, r as renderComponent } from "./server_CPMcIV9s.mjs";
import "./compiler_CmW_sOQw.mjs";
import { a as getHome, c as $$BaseLayout, i as getEvents, l as createComponent } from "./api_cEvYk0kC.mjs";
// src/pages/events/index.astro
var events_exports = /* @__PURE__ */ __exportAll({
	default: () => $$Index,
	file: () => $$file,
	url: () => $$url
});
var $$Index = createComponent(async ($$result, $$props, $$slots) => {
	const [home, events] = await Promise.all([getHome(), getEvents()]);
	return renderTemplate`${renderComponent($$result, "BaseLayout", $$BaseLayout, {
		"title": "Events & convenings",
		"description": "Where the people making decisions meet the people making things happen.",
		"home": home,
		"bodyClass": "events-page"
	}, { "default": ($$result) => renderTemplate`${maybeRenderHead($$result)}<section class="events" aria-labelledby="events-title"><div class="wrap"><div class="section-head"><div><p class="meta-label">What’s on</p><h1 id="events-title" class="section-title">Events &amp; convenings</h1><p>Where the people making decisions meet the people making things happen.</p></div><a class="link-arrow section-head__link" href="/#newsletter">Get the Daily Brief<svg class="icon icon--sm" aria-hidden="true"><use href="#icon-arrow-right"></use></svg></a></div>${events.length === 0 && renderTemplate`<p class="events-empty">There are no upcoming events right now. Check back soon.</p>`}<div class="events-list events-list--archive">${events.map((event) => renderTemplate`<article class="event-row"><time class="event-row__date"${addAttribute(event.starts_at?.slice(0, 10), "datetime")}><strong>${event.start_day}</strong><span>${event.start_month}</span></time><div><div class="meta-row"><span class="cat cat--enterprise">${event.format || "Event"}</span></div><h2><a${addAttribute(event.url, "href")}>${event.title}</a></h2><p>${event.city}${event.venue ? ` · ${event.venue}` : ""}${event.summary ? ` — ${event.summary}` : ""}</p></div><a class="event-row__arrow"${addAttribute(event.url, "href")}${addAttribute(`View event: ${event.title}`, "aria-label")}><svg class="icon" aria-hidden="true"><use href="#icon-arrow-up-right"></use></svg></a></article>`)}</div></div></section>` })}`;
}, "/src/pages/events/index.astro", void 0);
var $$file = "D:/Documents/innovationreview/frontend/src/pages/events/index.astro";
var $$url = "/events";
// \0virtual:astro:page:src/pages/events/index@_@astro
var page = () => events_exports;
export { page };
