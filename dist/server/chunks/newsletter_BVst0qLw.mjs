import { a as __exportAll } from "./server_DZIJLx4N.mjs";
import process from "node:process";
// src/pages/api/newsletter.ts
var newsletter_exports = /* @__PURE__ */ __exportAll({ POST: () => POST });
var POST = async ({ request }) => {
	const base = (process.env.CMS_API_URL || "http://127.0.0.1:8000/api").replace(/\/$/, "");
	try {
		const payload = await request.text();
		const response = await fetch(`${base}/newsletter`, {
			method: "POST",
			headers: {
				"Content-Type": "application/json",
				Accept: "application/json"
			},
			body: payload
		});
		return new Response(await response.text(), {
			status: response.status,
			headers: { "Content-Type": "application/json" }
		});
	} catch {
		return new Response(JSON.stringify({ message: "Newsletter signup is unavailable right now." }), {
			status: 502,
			headers: { "Content-Type": "application/json" }
		});
	}
};
// \0virtual:astro:page:src/pages/api/newsletter@_@ts
var page = () => newsletter_exports;
export { page };
