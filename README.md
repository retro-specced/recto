# Recto

A WordPress block theme for people who write and build things. Essays, projects and client work are kept as numbered entries on ruled sheets, like pages in a working manual.

*Recto* is the right-hand page of an open book.

![The Recto home page](screenshot.png)

- **Native blocks only.** No plugins, page builder or build step. You edit everything in the standard WordPress editor.
- **Numbered entries.** Essays, projects and client work each keep their own count. Numbers are set when you publish, and you can change them.
- **Contact page that works as a link-in-bio page**, with links you edit by clicking on them.
- **Essay tools:** numbered headings, a contents list, footnotes, reading time and numbered figures.
- **No outside requests.** Fonts are served from your own site, and the theme sets no cookies and adds no tracking.

Needs WordPress 7.0 and PHP 8.1 or newer.

## Set up

1. **Appearance > Themes > Add New > Upload Theme**, choose `recto.zip`, then Activate. The zip must contain a single folder named `recto`. This adds three categories (Writing, Projects, Client work), three project statuses and a menu called "Main menu". It doesn't change anything you already have.
2. **Settings > Permalinks**: choose "Post name".
3. Add six pages under **Pages > Add New**. WordPress shows a list of layouts. Pick one, type the matching title and publish.

   | Layout | Title | Address |
   | --- | --- | --- |
   | Home | Home | `/home/` |
   | Writing | Writing | `/writing/` |
   | Projects | Projects | `/projects/` |
   | Client work | Client work | `/client-work/` |
   | About | About | `/about/` |
   | Contact and links | Contact | `/contact/` |

   Keep these addresses, because the menu and buttons link to them. Home is the exception: it can have any address once it's set as the homepage.
4. **Settings > Reading**: "Your homepage displays" > A static page > Home. You can leave "Posts page" empty or set it to Writing. The page looks the same either way.
5. Add your links on the Contact page (see below).
6. Replace everything in [square brackets] on every page. That wording is for you to fill in. The photo on About is optional. If you leave it empty, it doesn't show.

## Contact page and links

Edit it under **Pages > Contact**, like any other page. It also works as the link in your social media profiles.

- **Change a link:** click its text to rename it. Click the link icon in the toolbar to set the address. For email, type `mailto:` followed by your address.
- **Add a link:** put the cursor at the end of a link and press Enter.
- **Reorder or remove:** use the arrows in the toolbar, or the ⋮ menu > Delete. The first link is always the filled-in one.
- **Photo:** click the grey box at the top. If you leave it empty, it doesn't show.
- Replace or delete everything in [square brackets] before you share the page.

Home, About and Client work end with a **Contact section** that has a button to this page. It's part of the page, so click it and type. To add it to another page, use + > Patterns > "Contact section".

## Menu

**Appearance > Editor > Navigation > Main menu**. Drag items to reorder them, or use + to add one. The same menu fills the band on wide screens and the slide-out menu on phones.

- Items number themselves in order. Contact has no number: links ending in `/contact/` or containing `#` are left out of the count.
- The large number at the top of each page (1, 2, 3, 4) is ordinary text. If you reorder the menu, change those to match.

## Publish something

Everything is a Post. The category decides where it goes.

| | Essay | Project | Client work |
| --- | --- | --- | --- |
| Layout to pick | Essay | Project or client work | Project or client work |
| Category | Writing | Projects | Client work |
| Excerpt | Standfirst, and the line in the list | Description | "What I did" |
| Featured image | Not used | Screenshot | Not used |
| Project status | | Live, In progress or Archived | Optional |
| Tags | Optional | Optional | One tag, shown as "Type" |

- **Entry numbers** are set the first time you publish, counting up within the category. To change one, use "Entry number" in the post sidebar.
- **Posts you already had** get a number the next time you update them in one of the three categories. Update the oldest first so the numbers follow the dates.
- **No category, no listing.** A post only appears on Home, Writing, Projects or Client work if it's in that category. To make new posts go to Writing by default, set **Settings > Writing > Default Post Category**.
- If you don't write an excerpt, none is shown.
- In an essay, H2 headings number themselves and fill the contents list. Images with the "Plate" style number themselves too (Fig. 1). Don't type these numbers.
- For footnotes, use the Footnote option in the paragraph toolbar.

## Blocks and styles

Insert with +, under Patterns > "Recto: parts": Note (yellow, one per page at most), Aside, Spec table, Contact section, Latest writing, Latest projects, Latest client work.

Useful styles, in the block sidebar under Styles: paragraph (Label, Section number, Arrow link), columns and group (Sheet, Ruled row), table (Spec table), buttons (Link list), image (Plate), query loop (Register, Client register).

## Files

- `theme.json`, `styles/blocks/`: colours, type, spacing and block styles.
- `assets/theme.css`: what theme.json can't express, such as numbering, registers and the phone menu.
- `functions.php`: entry numbers, project status, the contents list and first-time setup.
- `patterns/`, `parts/`, `templates/`: layouts.

If you switch themes, your posts and pages stay. Entry numbers and project statuses stay in the database, but only this theme shows them.

The theme's internal names start with `gc`. Keep that prefix if you change the code, because saved pages and entry numbers use it.

## Licence

Recto is copyright 2026 Gerald Castillo and licensed under the [GNU General Public License](LICENSE), version 2 or later.

The fonts are Atkinson Hyperlegible Next, Atkinson Hyperlegible Mono and Recto Serif, all under the SIL Open Font License 1.1. All are cut down to the Latin characters. Recto Serif is Charis SIL with only that change, renamed because its licence reserves the original name for unmodified copies. The licences are in `assets/fonts/`.
