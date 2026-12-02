# The starter is a distribution of its own

Date: 2026-12-02 Status: accepted; replaces the starter part of
`2026-11-26-demo-package.md`

## Context

The theme created the starter with a backend module (Sites › Kumano Kodo) and
the command `kumano:starter:create`. Camino has no PHP code of its own, and the
installer should offer empty, starter and demo side by side.

## Decision

- `typo3/theme-kumano-kodo-starter` (`theme_kumano_kodo_starter`) holds the
  starter in `Initialisation/` (pages and the site `kumano-kodo-starter`), as
  the demo package holds the demo. The core imports it on setup.
- The backend module, the command, `StarterInstaller` and its test are gone. The
  source is `typo3/Build/Demo/starter.json`, written by
  `npm run export:starter`.
- Whether the core takes the starter and the demo as packages of their own is
  open with Benni Mack.

## Consequences

- Demo and starter both take `/`; a site installs one of them. In DDEV the
  starter answers on `/starter/`.
- The installer offers a choice between them only in classic mode, and there it
  does not activate the theme they depend on.
