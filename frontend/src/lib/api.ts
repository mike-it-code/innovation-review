export interface Media {
  id: number;
  url: string;
  alt: string;
  width: number | null;
  height: number | null;
  kind: string;
  original_name: string;
}

export interface Category {
  name: string;
  slug: string;
  color_key: string;
}

export interface Story {
  id: number;
  slug: string;
  title: string;
  dek: string | null;
  type: string;
  layout: string;
  category: Category | null;
  image: Media | null;
  author: string | null;
  read_time: number | null;
  published_at: string | null;
  date_short: string | null;
  date_long: string | null;
  is_pdf: boolean;
  pdf_url: string | null;
  url: string;
  path: string;
  is_main: boolean;
}

export interface TocItem { id: string; label: string }
export interface ArticleDetail extends Story { body_html: string; toc: TocItem[] }
export interface Magazine {
  id: number; slug: string; title: string; volume: string | null; issue_number: string | null;
  publication_year: number | null; summary: string | null; cover_lines: { number: string; title: string }[];
  cover_url: string | null; pdf_url: string | null;
}
export interface EventDetail {
  id: number; slug: string; title: string; summary: string | null; format: string | null; venue: string | null;
  city: string | null; starts_at: string | null; ends_at: string | null; start_day: string | null; start_month: string | null;
  registration_url: string | null; is_featured: boolean; image: Media | null; url: string;
}
export interface EventFull extends EventDetail { body_html: string }
export interface HomeData {
  site: { name: string; tagline: string; description: string; email: string; phone: string };
  settings: Record<string, string | null>;
  hero: (Story & { toc: TocItem[] }) | null;
  briefing: Story[];
  stories: Story[];
  filters: Category[];
  editor_picks: Story[];
  archive_pick: Story | null;
  report_list: Story[];
  resources_featured: Story[];
  resources_more: Story[];
  magazine: Magazine | null;
  events: EventDetail[];
  about: { title: string; slug: string; excerpt: string | null } | null;
}
export interface PageDetail {
  title: string; slug: string; excerpt: string | null; body_html: string; meta_title: string | null;
  meta_description: string | null; hero_image: Media | null;
}
export interface ArticleResponse { article: ArticleDetail; related: Story[] }

const runtimeEnv = (globalThis as unknown as { process?: { env?: Record<string, string | undefined> } }).process?.env ?? {};
const base = (runtimeEnv.CMS_API_URL || 'http://127.0.0.1:8000/api').replace(/\/$/, '');

async function api<T>(path: string): Promise<T> {
  const response = await fetch(`${base}${path}`, { headers: { Accept: 'application/json' } });
  if (!response.ok) {
    throw new Error(`CMS request failed (${response.status}) for ${path}`);
  }
  return (await response.json()) as T;
}

export const getHome = () => api<HomeData>('/home');
export const getArticle = (slug: string) => api<ArticleResponse>(`/articles/${encodeURIComponent(slug)}`);
export const getPage = async (slug: string) => (await api<{ page: PageDetail }>(`/pages/${encodeURIComponent(slug)}`)).page;
export const getEvents = async () => (await api<{ events: EventDetail[] }>('/events')).events;
export const getEvent = async (slug: string) => (await api<{ event: EventFull }>(`/events/${encodeURIComponent(slug)}`)).event;

export function mediaUrl(url: string | null | undefined): string {
  return url || '';
}

export function categoryClass(colorKey: string | undefined): string {
  return `cat cat--${colorKey || 'markets'}`;
}

export function initClass(colorKey: string | undefined): string {
  return `filter-btn filter-btn--${colorKey || 'markets'}`;
}
