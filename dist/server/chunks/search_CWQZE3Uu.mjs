import { a as __exportAll } from "./server_DZIJLx4N.mjs";
import process from "node:process";
// src/pages/api/search.ts
var search_exports = /* @__PURE__ */ __exportAll({ GET: () => GET });
var GET = async ({ url }) => {
	const q = url.searchParams.get("q") || "";
	const base = (process.env.CMS_API_URL || "http://127.0.0.1:8000/api").replace(/\/$/, "");
	try {
		const response = await fetch(`${base}/search?q=${encodeURIComponent(q)}`, { headers: { Accept: "application/json" } });
		return new Response(await response.text(), {
			status: response.status,
			headers: { "Content-Type": "application/json" }
		});
	} catch {
		return new Response(JSON.stringify({ message: "Search is unavailable right now." }), {
			status: 502,
			headers: { "Content-Type": "application/json" }
		});
	}
};
// \0virtual:astro:page:src/pages/api/search@_@ts
var page = () => search_exports;
export { page };
