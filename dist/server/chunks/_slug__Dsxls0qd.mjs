import { a as __exportAll } from "./server_C62qR64S.mjs";
import { f as renderTemplate, g as addAttribute, i as Fragment, p as maybeRenderHead, r as renderComponent, v as unescapeHTML } from "./server_CPMcIV9s.mjs";
import { t as createAstro } from "./compiler_CmW_sOQw.mjs";
import { a as getHome, c as $$BaseLayout, l as createComponent, r as getEvent } from "./api_CBFAobj7.mjs";
// src/pages/events/[slug].astro
var _slug__exports = /* @__PURE__ */ __exportAll({
	default: () => $$Slug,
	file: () => $$file,
	url: () => $$url
});
createAstro("https://astro.build");
var $$Slug = createComponent(async ($$result, $$props, $$slots) => {
	const Astro = $$result.createAstro($$props, $$slots);
	Astro.self = $$Slug;
	const { slug } = Astro.params;
	let event;
	let home;
	try {
		[event, home] = await Promise.all([getEvent(slug ?? ""), getHome()]);
	} catch {
		return new Response("Event not found", {
			status: 404,
			headers: { "Content-Type": "text/plain; charset=utf-8" }
		});
	}
	const dateLong = event.starts_at ? new Intl.DateTimeFormat("en-GB", {
		weekday: "long",
		day: "numeric",
		month: "long",
		year: "numeric",
		hour: "2-digit",
		minute: "2-digit",
		timeZone: "Africa/Nairobi"
	}).format(new Date(event.starts_at)) : "";
	const endDate = event.ends_at ? new Intl.DateTimeFormat("en-GB", {
		hour: "2-digit",
		minute: "2-digit",
		timeZone: "Africa/Nairobi"
	}).format(new Date(event.ends_at)) : "";
	return renderTemplate`${renderComponent($$result, "BaseLayout", $$BaseLayout, {
		"title": event.title,
		"description": event.summary ?? "",
		"home": home,
		"bodyClass": "event-page"
	}, { "default": ($$result) => renderTemplate`${maybeRenderHead($$result)}<article class="article"><header class="article-hero"><div class="wrap"><nav aria-label="Breadcrumb"><ol class="breadcrumbs"><li><a href="/">Home</a></li><li><a href="/events">Events</a></li><li aria-current="page">${event.format || "Event"}</li></ol></nav><div class="article-header"><div class="meta-row"><span class="cat cat--enterprise">${event.format || "Event"}</span><span class="meta-label">${event.city}</span></div><h1>${event.title}</h1>${event.summary && renderTemplate`<p class="article-header__dek">${event.summary}</p>`}<div class="article-header__byline"><span><strong>${dateLong}</strong>${endDate ? ` – ${endDate}` : ""}</span></div>${event.registration_url && renderTemplate`<div class="about__actions"><a class="btn btn--primary"${addAttribute(event.registration_url, "href")} target="_blank" rel="noopener">Register interest<svg class="icon icon--sm" aria-hidden="true"><use href="#icon-arrow-right"></use></svg></a></div>`}</div></div>${event.image && renderTemplate`<div class="wrap"><div class="article-hero__media"><img${addAttribute(event.image.url, "src")}${addAttribute(event.image.width ?? 1200, "width")}${addAttribute(event.image.height ?? 800, "height")}${addAttribute(event.image.alt, "alt")} fetchpriority="high" decoding="async"></div></div>`}</header><div class="article-body-wrap"><div class="wrap article-grid"><div class="article-body">${event.body_html && renderTemplate`${renderComponent($$result, "Fragment", Fragment, {}, { "default": async ($$result) => renderTemplate`${unescapeHTML(event.body_html)}` })}`}<p><a class="link-arrow" href="/events">Back to all events<svg class="icon icon--sm" aria-hidden="true"><use href="#icon-arrow-right"></use></svg></a></p></div><aside class="article-aside" aria-label="Event details"><section class="article-aside__block"><h2>Event details</h2><dl class="event-details"><dt>Date</dt><dd>${dateLong}</dd>${event.ends_at && renderTemplate`${renderComponent($$result, "Fragment", Fragment, {}, { "default": ($$result) => renderTemplate`<dt>Ends</dt><dd>${endDate}</dd>` })}`}${event.city && renderTemplate`${renderComponent($$result, "Fragment", Fragment, {}, { "default": ($$result) => renderTemplate`<dt>Location</dt><dd>${event.city}</dd>` })}`}${event.venue && renderTemplate`${renderComponent($$result, "Fragment", Fragment, {}, { "default": ($$result) => renderTemplate`<dt>Venue</dt><dd>${event.venue}</dd>` })}`}${event.format && renderTemplate`${renderComponent($$result, "Fragment", Fragment, {}, { "default": ($$result) => renderTemplate`<dt>Format</dt><dd>${event.format}</dd>` })}`}</dl></section><div class="article-brief-card"><h2>The Daily Brief</h2><p>The stories that matter, in your inbox before the market opens.</p><a class="link-arrow link-arrow--light" href="/#newsletter">Join the list<svg class="icon icon--sm" aria-hidden="true"><use href="#icon-arrow-right"></use></svg></a></div></aside></div></div></article>` })}`;
}, "/src/pages/events/[slug].astro", void 0);
var $$file = "D:/Documents/innovationreview/frontend/src/pages/events/[slug].astro";
var $$url = "/events/[slug]";
// \0virtual:astro:page:src/pages/events/[slug]@_@astro
var page = () => _slug__exports;
export { page };
