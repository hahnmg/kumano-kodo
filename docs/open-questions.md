# Open questions

Nothing is open without an owner. Decisions are added below with their date;
earlier ones stay.

## Waiting

| Topic                                                                                                                              | Waiting for                                                         | Until then                                                  |
| ---------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------- | ----------------------------------------------------------- |
| Themes that differ more (colour, type, header, vertical rhythm, type on large images)                                              | Annett's direction                                                  | Nothing is built                                            |
| Japanese texts checked by a native speaker                                                                                         | Labels through Crowdin; the demo pages need a reviewer of their own | Known problem in the manual                                 |
| A real YouTube clip for Atoms › Video › External                                                                                   | Alexander                                                           | The story keeps a placeholder id                            |
| Core content elements without fluid_styled_content                                                                                 | What TYPO3 v15's core does                                          | Kumano renders its own elements only                        |
| npm audit (braces, source-map-js, development only)                                                                                | Dependabot                                                          | No manual upgrade                                           |
| Containers in the core (v15): restore Section and Columns                                                                          | Alexander with Benni Mack                                           | Sections and page layouts; see adr 2026-12-02               |
| Package type `typo3-cms-framework` now that no container is required                                                               | Alexander                                                           | `typo3-cms-extension`                                       |
| Japanese web font: bundle Noto Sans JP or use system fonts                                                                         | Alexander                                                           | Runtime download stays                                      |
| Contrast of text on photos (hero figures): axe measures it against the page behind the photo                                       | Accepted: checked by eye                                            | Known problem in the manual                                 |
| Visual Editor 1.11.1 fails on rich-text fields with the RTE preset `minimal` (no `editor.externalPlugins`, TextViewHelper.php:342) | Visual editing moving into the core (#111576)                       | No workaround in the theme; rich text not editable in place |

## Decided, to do

- Crowdin: Alexander registers the project with the localization team; the
  German and Japanese XLIFF files leave the repository once they are there.

## Decisions

### 2026-12-02

- **Core first**: what keeps the theme out of the core can be revised; the goal
  is a mergeable patch.
- **TYPO3 v15**: development runs against the core main on PHP 8.5. news,
  b13/container and the Visual Editor do not support v15 yet, so
  `kumano-kodo/theme-extras` rests and is not installed.
- **Core form**: PHP files carry the core's license header, the English XLIFF
  files `original` and `date` as the core's check wants them, the theme is of
  type `typo3-cms-framework` with Camino's description pattern.
- **Photos**: GPL-2.0-or-later instead of CC BY 4.0, as the code.
- **Noto Sans JP**: in `kumano-kodo/theme-extras` as the set
  `kumano-kodo/theme-extras-japanese`; the theme uses the system's Japanese
  font.
- **composer.json**: the theme's follows Camino's; `version` and
  `providesPackages` stay until the core lists the theme as a framework package.
- **Smaller fixes**: TrimComponentOutput trims the components again (prefix
  since the rename); layout previews for Sidebar and Default; functional test
  instances are no longer synced by Mutagen.
- **Journal**: the route map, the chapters, their tables and the page layout
  Journal move from the theme to the demo package, as only the demo uses them;
  tables and fields become `tx_themekumanokododemo_*`.
- **Starter**: a distribution of its own, `typo3/theme-kumano-kodo-starter`,
  without the backend module and the command. See
  `adr/2026-12-02-starter-distribution.md`.
- **Demo**: stays as it is, three languages and all photos. Whether it is a
  package of its own or part of the theme, and whether the core takes the
  starter, Alexander settles with Benni Mack. The installer offers a choice only
  in classic mode; with Composer it imports every installed distribution.
- **Containers**: no container elements in the theme until the core has them.
  Sections by the field Continue the section above; content and sidebar by the
  layout Sidebar; the route's page top and its list by two areas of Landing; no
  free columns. Section and Columns as containers stay in
  `kumano-kodo/theme-extras-containers`. Every former row and how to go back:
  `adr/2026-12-02-placement-instead-of-containers.md`.

### 2026-11-26

- **Core readiness** (epic #111554): the extension is `typo3/theme-kumano-kodo`,
  key `theme_kumano_kodo`, as Camino; CTypes `kumano_*` and settings
  `kumanoKodo.*` stay. Type stays `typo3-cms-extension` until the containers are
  gone.
- **News**: the set moved to `kumano-kodo/theme-extras`; the demo's trail
  reports are pages built from elements, at `/reports` and `/reports/<slug>`.
- **EXT:form**: not required; without it only the demo cannot be created.
- **Visual Editor**: texts render through `f:render.text`; component text
  arguments take `string|UnsafeHTML`; components whose text sat in a `<p>` take
  blocks. `friendsoftypo3/visual-editor` is a development dependency only.
- **Demo**: a package of its own, `typo3/theme-kumano-kodo-demo`, imported on
  setup; `kumano:demo:build` in the development-only `kumano-kodo/build`. See
  `docs/adr/2026-11-26-demo-package.md`.

### 2026-10-15

- **One extension, done**: Kumano Kodo is the extension `kumano-kodo/theme` with
  the sets theme, news, journal and demo; the demo and the starter are created
  by command or backend module. See `docs/adr/2026-10-15-one-extension.md`.

### 2026-10-14

- **Content showcase, done**: Practical › Content showcase shows every element
  in each of its variants, plugins included, with the element's name above each
  block. Hero, slides, opener and the page-top columns stay on their own pages,
  since each sets the h1. Its table of contents is the new list variant Links in
  columns, which groups the entries by their label.

- **Hero slider, done**: the photo hero takes up to four further slides, each
  with photo, eyebrow, title, text and button; it moves on every seven seconds
  until paused, sideways, and starts paused for reduced motion.

- **Base theme, done**: Route map and Chapter moved into the demo package with
  the set `kumano-kodo/demo` and the components `kkd:`; see
  `docs/adr/2026-10-14-base-theme.md`.

- **Theme effects (question 13), done**: the gradients, glow and triple rule it
  listed left with v3; the code keeps only Violet's capitals and +0.09em on the
  display face. Figma has them as the text styles `Violet/…`, used by Kumano
  Home · Violet.

- **Place Card `Ruled` (question 10), done**: one `Default` card with the switch
  Rule and the image axis Tall, in Figma and code (`rule`, `tall`); the editors'
  choice Ruled stays and sets both.

- **Hero gradient (question 6), done**: its three stops are the variables
  `scrim/top`, `scrim/middle` and `scrim/bottom` in Figma and code.

- **Mobile (question 4)**: the coded responsive steps are the reference; no
  390px frames in Figma.
- **v3 leftovers (question 7)**: removed in bf46c28; history stays in git.
- **Section headings (question 8)**: every heading uses Section Heading, as
  built.
- **Quote position (question 12)**: centred in the page, as built.
- **Direction**: Kumano is a base theme, not a travel-journal distribution.
- **Figma**: stays at its current state; no further site pages, no DE or JA
  frames.
- **Duplicate assets**: the demo package keeps its own copies in
  `data.xml.files`, so it imports on its own.
- **Formatting**: TYPO3 core's `.editorconfig` applies as it is; PHP is checked
  with typo3/coding-standards; Markdown and RST wrap at 80 columns.
- **TypeScript**: no type check is added; the README no longer claims the build
  runs one.
