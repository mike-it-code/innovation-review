import type { HomeData, Story } from './api';

export interface TrendingLink { label: string; url: string; external: boolean }

export function getTrending(home: HomeData): TrendingLink[] {
  const candidates: Story[] = [];
  if (home.hero) candidates.push(home.hero);
  candidates.push(...home.editor_picks, ...home.stories);
  const seen = new Set<string>();
  const links: TrendingLink[] = [];
  for (const story of candidates) {
    if (seen.has(story.slug)) continue;
    seen.add(story.slug);
    const short = story.title.length > 38 ? story.title.split(/[.:]/)[0].slice(0, 38) : story.title;
    links.push({ label: short, url: story.url, external: story.is_pdf });
    if (links.length === 5) break;
  }
  return links;
}

export function adminUrl(path = ''): string {
  const base = import.meta.env.PUBLIC_ADMIN_URL || 'http://127.0.0.1:8000';
  return `${base.replace(/\/$/, '')}${path}`;
}

export function htmlLang() {
  return 'en';
}
