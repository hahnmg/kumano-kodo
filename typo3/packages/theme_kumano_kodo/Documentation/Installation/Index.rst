..  _installation:

============
Installation
============

..  code-block:: bash

    composer require typo3/theme-kumano-kodo

Installing the extension adds no pages. Add its sets to your site, or install
the demo or the starter package, each a site of its own (below).

Every page needs one of the theme's page layouts (Default, Sidebar, Landing,
Overview). Set one on the root page and as layout for the subpages; a page
without layout falls back to Default.

Sets
====

Each feature is a set to switch on in the site's settings; each builds on the
theme. Sets for third-party extensions such as news come with the package
`kumano-kodo/theme-extras` (:ref:`extensions`).

`typo3/theme-kumano-kodo` · Kumano Kodo
    The theme. It loads fluid_styled_content, form and the sitemap of seo before
    itself where they are installed; none of them is required.

`typo3/theme-kumano-kodo-search` · Kumano Kodo · Search
    The search results of indexed_search in the theme's markup.

`typo3/theme-kumano-kodo-login` · Kumano Kodo · Login
    The login form of felogin in the theme's markup.

The demo
========

The full trail journal comes as a package of its own:

..  code-block:: bash

    composer require typo3/theme-kumano-kodo-demo

TYPO3 imports it once when the package is set up, as the installer does with any
distribution: the site `kumano-kodo` on `/` with four days, places, practical
pages, photos, a search page, a contact form and a log-in with a published
account (user `pilgrim`, password `Kumano-Kodo-2024`) that leads to a page only
logged-in visitors see. Unknown addresses answer with its page "Page not found".
The package brings the set Kumano Kodo · Demo (`typo3/theme-kumano-kodo-demo`)
with the search and login sets, the journal's own page layout Journal and its
elements Route map and Chapter, and needs impexp and form.

The starter
===========

Five pages with placeholder texts to replace (home, about us, contact, imprint,
privacy), the footer and the theme's contact form, in the reduced theme Mono, as
a package of its own:

..  code-block:: bash

    composer require typo3/theme-kumano-kodo-starter

TYPO3 imports it once when the package is set up, as the site
`kumano-kodo-starter` on `/`. Demo and starter both take `/`; install one of
them. The package needs impexp and form.
