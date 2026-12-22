import { a as __exportAll } from "./server_DZIJLx4N.mjs";
import { f as renderTemplate, g as addAttribute, i as Fragment, p as maybeRenderHead, r as renderComponent, v as unescapeHTML } from "./server_CPMcIV9s.mjs";
import "./compiler_CmW_sOQw.mjs";
import { a as getHome, c as $$BaseLayout, l as createComponent, o as getPage } from "./api_cEvYk0kC.mjs";
// src/pages/about.astro
var about_exports = /* @__PURE__ */ __exportAll({
	default: () => $$About,
	file: () => $$file,
	url: () => $$url
});
var $$About = createComponent(async ($$result, $$props, $$slots) => {
	const [home, page] = await Promise.all([getHome(), getPage("about")]);
	const heroImage = page.hero_image;
	return renderTemplate`${renderComponent($$result, "BaseLayout", $$BaseLayout, {
		"title": page.meta_title || "About our work",
		"description": page.meta_description || page.excerpt || "",
		"home": home,
		"bodyClass": "about-page"
	}, { "default": ($$result) => renderTemplate`${maybeRenderHead($$result)}<article class="article"><header class="article-hero"><div class="wrap"><nav aria-label="Breadcrumb"><ol class="breadcrumbs"><li><a href="/">Home</a></li><li aria-current="page">About our work</li></ol></nav><div class="article-header"><div class="meta-row"><span class="cat cat--ideas">About</span><span class="meta-label">Innovation Review</span></div><h1>${page.title}</h1>${page.excerpt && renderTemplate`<p class="article-header__dek">${page.excerpt}</p>`}</div></div>${heroImage && renderTemplate`<div class="wrap"><div class="article-hero__media"><img${addAttribute(heroImage.url, "src")}${addAttribute(heroImage.width ?? 1400, "width")}${addAttribute(heroImage.height ?? 900, "height")}${addAttribute(heroImage.alt, "alt")} fetchpriority="high" decoding="async"></div></div>`}</header><div class="article-body-wrap"><div class="wrap article-grid"><div class="article-body">${renderComponent($$result, "Fragment", Fragment, {}, { "default": async ($$result) => renderTemplate`${unescapeHTML(page.body_html)}` })}</div><aside class="article-aside" aria-label="More about Innovation Review"><div class="article-brief-card"><h2>The Daily Brief</h2><p>The stories that matter, in your inbox before the market opens.</p><a class="link-arrow link-arrow--light" href="/#newsletter">Join the list<svg class="icon icon--sm" aria-hidden="true"><use href="#icon-arrow-right"></use></svg></a></div><section class="article-aside__block" aria-labelledby="work-title"><h2 id="work-title">Work with us</h2><div class="article-aside__related"><a href="/#consultancy">Innovation Review Advisory</a><a href="/events">Events &amp; convenings</a><a href="/#contracts">Contracts board</a><a${addAttribute(`mailto:${home.site.email}`, "href")}>Pitch a story</a></div></section></aside></div></div></article>` })}`;
}, "/src/pages/about.astro", void 0);
var $$file = "D:/Documents/innovationreview/frontend/src/pages/about.astro";
var $$url = "/about";
// \0virtual:astro:page:src/pages/about@_@astro
var page = () => about_exports;
export { page };
