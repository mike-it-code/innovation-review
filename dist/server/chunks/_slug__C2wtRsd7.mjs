import { a as __exportAll } from "./server_DZIJLx4N.mjs";
import { f as renderTemplate, g as addAttribute, i as Fragment, p as maybeRenderHead, r as renderComponent, v as unescapeHTML } from "./server_CPMcIV9s.mjs";
import { t as createAstro } from "./compiler_CmW_sOQw.mjs";
import { a as getHome, c as $$BaseLayout, l as createComponent, n as getArticle, t as categoryClass } from "./api_cEvYk0kC.mjs";
// src/pages/articles/[slug].astro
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
	let data;
	let home;
	try {
		[data, home] = await Promise.all([getArticle(slug ?? ""), getHome()]);
	} catch {
		return new Response("Article not found", {
			status: 404,
			headers: { "Content-Type": "text/plain; charset=utf-8" }
		});
	}
	const article = data.article;
	if (article.is_pdf && article.pdf_url) return Astro.redirect(article.pdf_url, 302);
	const related = data.related;
	const toc = [...article.layout === "special_report" && article.body_html.includes("id=\"key-figures\"") ? [{
		id: "key-figures",
		label: "The numbers behind the story"
	}] : [], ...article.toc];
	return renderTemplate`${renderComponent($$result, "BaseLayout", $$BaseLayout, {
		"title": article.title,
		"description": article.dek ?? "",
		"home": home,
		"bodyClass": "article-page"
	}, { "default": ($$result) => renderTemplate`${maybeRenderHead($$result)}<article class="article"><header class="article-hero"><div class="wrap"><nav aria-label="Breadcrumb"><ol class="breadcrumbs"><li><a href="/">Home</a></li>${article.category && renderTemplate`<li><span>${article.category.name}</span></li>`}<li aria-current="page">${article.type}</li></ol></nav><div class="article-header"><div class="meta-row">${article.category && renderTemplate`<span${addAttribute(categoryClass(article.category.color_key), "class")}>${article.category.name}</span>`}<span class="meta-label">${article.type}</span></div><h1>${article.title}</h1>${article.dek && renderTemplate`<p class="article-header__dek">${article.dek}</p>`}<div class="article-header__byline"><span>By <strong>${article.author}</strong></span>${article.date_long && renderTemplate`<span><time${addAttribute(article.published_at ?? void 0, "datetime")}>${article.date_long}</time></span>`}${article.read_time && renderTemplate`<span>${article.read_time} min read</span>`}<div class="article-header__tools"><button class="article-tool" type="button" data-notice="Share this story"><svg class="icon icon--sm" aria-hidden="true"><use href="#icon-share"></use></svg>Share</button><button class="article-tool" type="button" data-notice="Save this story"><svg class="icon icon--sm" aria-hidden="true"><use href="#icon-bookmark"></use></svg>Save</button></div></div></div></div>${article.image && renderTemplate`<div class="wrap"><div class="article-hero__media"><img${addAttribute(article.image.url, "src")}${addAttribute(article.image.width ?? 1400, "width")}${addAttribute(article.image.height ?? 900, "height")}${addAttribute(article.image.alt, "alt")} fetchpriority="high" decoding="async"></div></div>`}</header><div class="article-body-wrap"><div class="wrap article-grid"><div class="article-body">${renderComponent($$result, "Fragment", Fragment, {}, { "default": async ($$result) => renderTemplate`${unescapeHTML(article.body_html)}` })}<div class="article-end"><p>${article.author}${article.date_long ? ` · ${article.date_long}` : ""}</p><a class="link-arrow" href="/#latest">Back to latest stories<svg class="icon icon--sm" aria-hidden="true"><use href="#icon-arrow-right"></use></svg></a></div></div><aside class="article-aside" aria-label="Article tools and related reading">${toc.length > 0 && renderTemplate`<section class="article-aside__block" aria-labelledby="toc-title"><h2 id="toc-title">In this story</h2><ul class="article-toc">${toc.map((item) => renderTemplate`<li><a${addAttribute(`#${item.id}`, "href")}>${item.label}</a></li>`)}</ul></section>`}<div class="article-brief-card"><h2>The Daily Brief</h2><p>The stories that matter, in your inbox before the market opens.</p><a class="link-arrow link-arrow--light" href="/#newsletter">Join the list<svg class="icon icon--sm" aria-hidden="true"><use href="#icon-arrow-right"></use></svg></a></div>${related.length > 0 && renderTemplate`<section class="article-aside__block" aria-labelledby="more-title"><h2 id="more-title">More from the desk</h2><div class="article-aside__related">${related.map((story) => renderTemplate`<a${addAttribute(story.url, "href")}${addAttribute(story.is_pdf ? "_blank" : void 0, "target")}${addAttribute(story.is_pdf ? "noopener" : void 0, "rel")}>${story.title}${story.is_pdf && renderTemplate`<span class="sr-only"> (opens in a new tab)</span>`}</a>`)}</div></section>`}</aside></div></div></article>` })}`;
}, "/src/pages/articles/[slug].astro", void 0);
var $$file = "D:/Documents/innovationreview/frontend/src/pages/articles/[slug].astro";
var $$url = "/articles/[slug]";
// \0virtual:astro:page:src/pages/articles/[slug]@_@astro
var page = () => _slug__exports;
export { page };
