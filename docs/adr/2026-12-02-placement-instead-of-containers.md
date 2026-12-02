# Sections and columns without containers, until the core has them

Date: 2026-12-02 Status: accepted; replaces the layout part of
`2026-09-30-typo3-content-model.md`

## Context

For the core (epic #111554) the theme may need no third-party extension, but
Section and Columns were containers of `b13/container`. The core has no
container mechanism of its own; Camino splits pages by backend layouts only. Two
placement fields on every element (section, column) worked and rendered
pixel-identical, but are hard to read in the page module.

## Decision

- **Sections**: the field **Continue the section above** on every element. A
  Header element that starts a section is its heading. `kumano-sections` groups
  an area, `kumano-placement` makes grouped elements render bare; the page
  module marks joined elements.
- **Content and sidebar**: the page layout **Sidebar** (Content beside the
  sidebar, Sidebar, then Content below), as Camino's `CaminoContentpageSidebar`.
- **Page top with a panel**: the layout **Landing** has the areas Page top and
  Beside the page top; with an element beside, both stand side by side.
- **Free columns**: none. The former Columns become:

    | Page                                                               | Was                                                            | Becomes                                                           |
    | ------------------------------------------------------------------ | -------------------------------------------------------------- | ----------------------------------------------------------------- |
    | Days 1–4, practical pages, login, travel papers, contact, register | content-sidebar                                                | layout Sidebar                                                    |
    | The route                                                          | hero: page top beside the list of routes                       | Landing, Page top and Beside the page top                         |
    | Places (3)                                                         | content-sidebar, sidebar empty                                 | one section in full width                                         |
    | At a glance                                                        | wide-narrow and narrow-wide: three place cards, two photos     | one Cards element with three places, the photos as a figure below |
    | At a glance                                                        | text-media: text, figure                                       | one section, the figure below the text                            |
    | Practical                                                          | heading-content in the accent colour box                       | Questions with its own heading, no colour box                     |
    | Ways to walk it                                                    | even: list of routes, ryokan card                              | one below the other                                               |
    | Showcase                                                           | one row per arrangement (7), form and login in content-sidebar | rows removed, form and login full width                           |

- Section and Columns as containers stay available in the set
  `kumano-kodo/theme-extras-containers` of `kumano-kodo/theme-extras`, with the
  arrangement fields; the theme keeps their labels and `kk:split`.

## Back to containers

When the core gets container areas (TYPO3 v15, as proposed to Benni Mack), the
former model is the reference:

- Commit `c018b63` holds the last state with containers:
  `typo3/Build/Demo/content.json`, `scripts/export-demo.mjs` (`section()`,
  `columns()`), the templates `KumanoSection` and `KumanoColumns`, and the
  arrangements of `kk:split` (`even`, `content-sidebar`, `text-media`,
  `heading-content`, `wide-narrow`, `narrow-wide`, `hero`), which the theme
  keeps.
- The table above lists every row to restore; the set
  `kumano-kodo/theme-extras-containers` is the bridge until then.

## Consequences

- The theme requires no `b13/container`; demo and starter are built without
  containers.
- Chapters are numbered per page column, no longer per container.
