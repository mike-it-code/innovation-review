# Editorial admin guide

Sign in at the admin URL with the editorial account. The dashboard shows published/draft counts, recently edited articles and upcoming events.

## Roles and accounts

There are two roles:

- **Super admin** — all content tools plus **Users**, where they can add editorial accounts, change roles, reset passwords and remove accounts.
- **Admin** — all content tools (articles, categories, media, pages, events, magazines, site text and subscribers) but not account management.

Super admins can open **Users → Add an editorial account**, enter a name, email and a temporary password of at least 12 characters. The new person can sign in immediately. A super admin cannot delete their own account, demote themselves, or remove the last remaining super admin. Any signed-in user can change their own name, email and password via their email address in the dark top bar → **My account**; the current password is required to save those changes.

## Publish a new article

1. **Articles → + New article**.
2. Add a headline, choose a **Desk / category**, a **Display type** and a byline. Leave the slug blank to generate it from the headline.
3. Write the standfirst (used on cards and under the headline), then the body with the toolbar: headings, bold/italic, lists, quote, link, image.
4. Choose an existing lead image or upload a new one. Choose an attached PDF if the article should open as a document instead of an HTML page.
5. In **Where it appears**, tick each homepage location and set its order (lower numbers appear first):
   - **Main story** — hero at the top of the homepage (only one).
   - **The Briefing** — right-hand briefing rail.
   - **Stories & insights** — filterable grid of latest stories.
   - **Editor’s selection** — reading list in the stories rail.
   - **From the archive** — archive feature (only one).
   - **Research & reports** — list beside the special-report feature.
   - **Resources** — resources library; tick *Feature as a Resources card* to show it in the four-card grid.
6. Set **Status** to Published. The date defaults to the moment of first publication; set a date/time for scheduling.
7. **Create article** / **Save changes**.

## Special reports

The ABC Bank report uses the **Special report** layout, which opens its body as HTML source. This is deliberate: the key figures, data tables, charts and pull quotes are rich HTML structures that the visual editor would simplify. Keep `<h2 id="…">` on section headings — they become the “In this story” contents. Images should be uploaded via Media library and referenced by their media URL.

For an ordinary article choose **Standard article** to use the visual editor.

## Categories

**Categories** controls the desk name, slug, description, colour key and order. Deleting a category with articles is blocked; move its articles first. A category appears in the homepage filter only when at least one published Stories & insights article uses it.

## Media

**Media library** accepts images (JPG, PNG, WebP, AVIF) and PDFs, up to 12 files at once and 20 MB per file. Edit a file to add alt text or a title. A file cannot be deleted while an article, page, event or magazine uses it. Inline article images are uploaded from the image button in the editor toolbar.

## Pages and events

- **Pages**: the About page is seeded and linked from the homepage and main navigation. Edit its title, excerpt, content, hero image and optional SEO fields. Other pages can be created, but only About has a public route in this build.
- **Events**: tick *Feature in the homepage events block* for the large event card; other published events appear in the rail and on `/events`. Set the registration link to show a Register button on the event page.

## Magazines

Create an issue with volume, issue number/year, summary and cover lines (one per line). Upload or select the cover image and PDF. Tick **Current issue** to show it on the homepage; only one issue can be current.

## Site text and subscribers

**Site text** edits the tagline, homepage section headings, About teaser, newsletter copy and contact details shown in the footer. **Subscribers** lists Daily Brief signups and lets you remove them.

## Newsletter

The public form now sends signups to the Laravel API and stores them in `newsletter_subscribers`. Double opt-in and email delivery are not configured; connect a mail provider before launching an outbound newsletter.
