import type { APIRoute } from 'astro';

export const POST: APIRoute = async ({ request }) => {
  const runtimeEnv = (globalThis as unknown as { process?: { env?: Record<string, string | undefined> } }).process?.env ?? {};
  const base = (runtimeEnv.CMS_API_URL || 'http://127.0.0.1:8000/api').replace(/\/$/, '');
  try {
    const payload = await request.text();
    const response = await fetch(`${base}/newsletter`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
      body: payload,
    });
    return new Response(await response.text(), { status: response.status, headers: { 'Content-Type': 'application/json' } });
  } catch {
    return new Response(JSON.stringify({ message: 'Newsletter signup is unavailable right now.' }), { status: 502, headers: { 'Content-Type': 'application/json' } });
  }
};
