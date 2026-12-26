# Third-party notices

This project is a native-Web-Components rewrite of the EasyUI component catalog and showcase site.
The upstream source is frozen at commit `7c106d4a195f9ce566ffbbc672fc48bed68d30bd`
(`https://github.com/Surajmaurya1/easyui`). Upstream source is read from `.upstream/easyui`, which is a
reference snapshot only and is never imported by product modules.

Per-row upstream source/meta hashes are in `catalog/upstream.json` (`sourceHashes`,
`componentSourceHashes`); the frozen baseline is described in `docs/migration/baseline.md`.

## Upstream project

| Item         | Value                                                                                                                            |
| ------------ | -------------------------------------------------------------------------------------------------------------------------------- |
| Project      | EasyUI (`easyui`)                                                                                                                |
| Author       | Suraj Maurya                                                                                                                     |
| Source       | https://github.com/Surajmaurya1/easyui                                                                                           |
| Commit       | `7c106d4a195f9ce566ffbbc672fc48bed68d30bd`                                                                                       |
| License      | MIT — `Copyright (c) 2026 Suraj Maurya`                                                                                          |
| License file | `LICENSE` (byte-identical copy of upstream `LICENSE`, sha256 `44812848f920dd3a9bbe27918ae4e92d548ac788846955fe88b953e57e716e22`) |

The MIT notice above must remain with any redistributed upstream-derived component source, styles,
documentation text or assets. Attribution is kept per component in `catalog/components.json`
(`upstreamEvidence`) and must be reproduced in generated component documentation.

## Runtime dependencies the upstream baseline relies on

These are the dependencies declared in the frozen upstream `package.json` (versions from upstream
`package-lock.json`) that shape the source being ported. This rewrite must not ship the React-family
runtime (see the approved design); the list documents what the reference code uses and what the native
implementation replaces.

| Dependency                 | Version | License    | Role in upstream                                                     | Native replacement                                            |
| -------------------------- | ------- | ---------- | -------------------------------------------------------------------- | ------------------------------------------------------------- |
| `react`                    | 19.2.8  | MIT        | Component model, hooks, state                                        | Autonomous custom elements extending `HTMLElement`            |
| `react-dom`                | 19.2.8  | MIT        | Portals, client render                                               | Native `<dialog>`/top-layer, DOM insertion                    |
| `framer-motion`            | 13.1.0  | MIT        | Springs, `AnimatePresence`, layout/shared-layout animation           | CSS transitions, Web Animations API, shared rAF spring helper |
| `lucide-react`             | 1.31.0  | ISC        | Icon components (96 distinct icons referenced)                       | Local SVG assets; ISC notice retained                         |
| `@base-ui/react`           | 1.8.0   | MIT        | Accessible primitives (declared; not imported by catalog components) | Native semantics + platform-contract patterns                 |
| `class-variance-authority` | 0.7.1   | Apache-2.0 | Declared; not imported by catalog components                         | Attribute-driven CSS                                          |
| `clsx`                     | 2.1.1   | MIT        | `cn()` class joining                                                 | Scoped CSS, no class merging                                  |
| `tailwind-merge`           | 3.6.0   | MIT        | `cn()` conflict resolution                                           | Scoped CSS                                                    |
| `tailwindcss`              | 4.3.3   | MIT        | Utility styling of every component                                   | Component CSS with theme custom properties                    |
| `@tailwindcss/postcss`     | 4.3.3   | MIT        | Build-time CSS pipeline                                              | Not needed for the native build                               |
| `tw-animate-css`           | 1.4.0   | MIT        | Declared animation utilities                                         | CSS keyframes in component styles                             |
| `shadcn`                   | 4.21.1  | MIT        | Registry CLI used by upstream docs                                   | Not used (delivery is local modules/copy-source)              |
| `cn`                       | 0.4.0   | MIT        | Declared; unused shim                                                | Not used                                                      |
| `tracwell`                 | 0.4.0   | MIT        | Sponsor analytics client                                             | Deliberately excluded as a functioning service                |

## Fonts and assets in the frozen snapshot

| Asset                                                                                                                                                                                                    | Origin                                                                           | License                                                                                         | Notes                                                                                                                                                                                                                                                                                                                                                               |
| -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `public/fonts/*-normal.woff2` (Geist 400–800, Inter 400–700, JetBrains Mono 400–600)                                                                                                                     | Downloaded from the Google Fonts CSS API by upstream `scripts/download-fonts.ts` | Geist: OFL-1.1 (Vercel). Inter: OFL-1.1 (Rasmus Andersson). JetBrains Mono: OFL-1.1 (JetBrains) | Inter's OFL-1.1 is corroborated by `@fontsource-variable/inter` 5.3.0 metadata in the upstream lockfile. Geist and JetBrains Mono licences are stated from their Google Fonts family metadata and must be re-verified before redistributing the binary font files. Inter is required by the design's theme tokens; the site shell may re-host or drop the binaries. |
| `public/logo.png`, `public/favicon.{ico,svg}`, `public/icons.svg`, `public/easyui-snail.svg`, `public/og-image.*`, `public/easyui-og-concept-v3.*`, `public/icon-192x192.png`, `public/icon-512x512.png` | EasyUI project assets                                                            | Covered by the upstream MIT licence unless a source file states otherwise                       | Site-chrome assets; per-component assets are listed below.                                                                                                                                                                                                                                                                                                          |
| `public/tracwell-icon-dark.svg`                                                                                                                                                                          | Tracwell sponsor branding                                                        | Sponsor trademark                                                                               | Excluded from the ported site.                                                                                                                                                                                                                                                                                                                                      |
| `src/assets/react.svg`, `src/assets/vite.svg`                                                                                                                                                            | React / Vite branding                                                            | MIT / MIT                                                                                       | Upstream starter assets; not ported.                                                                                                                                                                                                                                                                                                                                |
| `src/assets/hero.png`                                                                                                                                                                                    | EasyUI project asset                                                             | Covered by upstream MIT licence                                                                 | Homepage hero artwork; port decision is Phase 1 site work.                                                                                                                                                                                                                                                                                                          |

No upstream component ships third-party image, audio or font asset files; components that need
graphics draw them with CSS/SVG/Canvas, and `typewriter-button` synthesises its click sound with the Web
Audio API (no audio file is redistributed).

## Icons

Upstream imports 96 distinct icons from `lucide-react` (ISC, Lucide Contributors). The full list is
recorded in `catalog/upstream.json` (`lucideIcons`); per-row usage is in each
`catalog/components.json` row's `npmImports`. The native catalog must ship local SVG copies (or redraw
equivalents) with the ISC notice retained, and must not depend on `lucide-react` at runtime.

## Development-only tooling referenced by upstream

`vite` 8.2.1 (MIT), `@vitejs/plugin-react` 6.0.5 (MIT), `typescript` 6.0.3 (Apache-2.0),
`vitest` 4.1.11 (MIT), `jsdom` 29.1.1 (MIT), `oxlint` 1.78.0 (MIT), `sharp` 0.35.5 (Apache-2.0),
`tsx` 4.23.12 (MIT), `postcss` 8.5.26 (MIT), `autoprefixer` 10.5.4 (MIT).
This project selects its own toolchain in Phase 1; these versions are reference only and nothing here
asserts that they are installed.

## Markdown rendering dependencies

AI Response bundles `marked` 18.1.2 (MIT, Christopher Jeffrey) and `dompurify` 3.4.17
(MPL-2.0 OR Apache-2.0, Cure53 and contributors) as direct runtime dependencies. Their
license texts are distributed in the corresponding npm package metadata; no React or
syntax-highlighting dependency is included.

## What this rewrite does not carry over

Per the approved design, the following are intentionally excluded and are not covered by any notice
claim above beyond their upstream MIT status: the `tracwell` sponsor analytics client and its config
(`src/lib/tracwell-*.ts*`, `public/tracwell-icon-dark.svg`), Google site-verification metadata, the
shadcn registry publication workflow, and the upstream registry/SEO generation scripts.

## Documentation site fonts

`site/fonts/ibm-plex-sans.woff2` and `site/fonts/ibm-plex-mono-400.woff2` are IBM Plex
(Sans and Mono), Copyright © 2017 IBM Corp., licensed under the SIL Open Font License
1.1. The license text is redistributed at `site/fonts/OFL.txt`. The component library
only names the font families; these binaries are loaded by the documentation site
alone and are not part of the component artifacts.

## Maintenance rule

Any new dependency, copied asset or generated icon set added in later phases must be appended here with
its license and notice obligation, and the affected `catalog/components.json` row updated. A component
row without a recorded upstream source hash and licence attribution is not complete.
