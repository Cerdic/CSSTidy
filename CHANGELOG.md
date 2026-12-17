# Changelog

All notable changes to this project will be documented in this file.

## 3.1.1

* fix data loss when a shorthand value (`margin`, `padding`,
  `border-*`, `inset`) contains several space-separated functions:
  `padding: calc(var(--a) * .5) calc(var(--b) * .5)` was truncated to
  `padding:calc(var(--a)` — `dissolve_4value_shorthands()` now splits
  values with the parenthesis-aware `explode_ws()`, which itself tracks
  parenthesis depth correctly, and refuses to dissolve values that are
  not 1..4 part TRBL shapes (https://github.com/Cerdic/CSSTidy/issues/106)
* `shorthand()` collapses real parts only (paren-aware), so
  `margin: calc(var(--x) * 2) calc(var(--x) * 2)` correctly becomes
  `margin:calc(var(--x) * 2)`
* RTL reversing (`reverse_left_and_right`) keeps complex un-splittable
  shorthand values intact
* note for consumers: `Data::load()` / `$parser->data['csstidy']` gained
  the `vendor_prefixes` key with the #78 fix (additive change; the
  legacy `data.inc.php` `$data` structure is otherwise unchanged)

## 3.1.0

CSS Level 4 support (https://github.com/Cerdic/CSSTidy/issues/97):

* new `css_level` value `'CSS4.0'`: levels are now an ordered ladder
  (`CSS1.0 < CSS2.0 < CSS2.1 < CSS3.0 < CSS4.0`), `'CSS1'`/`'CSS2'`
  spellings keep working; the default remains `CSS3.0`
* **no more data loss**: range media queries
  (`@media (width >= 600px)`) keep their operators — previously the
  `>=`, `<=`, `<`, `=` characters were silently eaten; unknown at-rules
  (`@whatever { … }`) and their content are kept instead of dropped
* registered CSS4 at-rules: `@layer` (statement + block), `@scope`,
  `@starting-style`, `@property`, `@position-try`,
  `@font-palette-values`
* ~110 shipped CSS4 properties whitelisted (grid, logical properties,
  `inset`, `rotate/scale/translate`, `mask`, `accent-color`, …) and
  CSS4 units (`dvh/svh/lh`, container query units, `q`, `cap`, `ic`…)
* new shorthands optimisations: `top/right/bottom/left` → `inset`,
  two-value shorthands (`gap`, `place-content/items/self`,
  `margin-block/inline`, `padding-block/inline`, `inset-block/inline`,
  `border-block/inline-*`, `overscroll-behavior`)
* colors: opaque alpha dropped (`rgb(255 0 0 / 1)` → `red`,
  `#ff0000ff` → `red`), `rebeccapurple` → `#639`
* vendor-prefixed properties (`-webkit-`, `-moz-`, `-ms-`, `-o-`,
  `-khtml-`, `-epub-`, `-wap-`, `-atsc-`, `-xv-`) are no longer reported
  "Invalid property" nor discarded with `discard_invalid_properties`
  (fixes #78)
* CSS nesting is **not corrupted anymore**: rules containing nested
  rules are preserved verbatim (minification of nested rules is
  planned for a future version)
* 210 unit tests, PHP 7.4 → 8.6

## 3.0.0

* structural refactoring: the code now lives in `src/` under the
  PSR-4 namespace `Cerdic\CssTidy` (`Parser`, `Printer`, `Optimiser`,
  `Token`, `Data`)
* PHP 7.4 is now the minimal version; tested up to PHP 8.6
* the legacy classes/constants remain usable through a compatibility
  layer (deprecated, see above)
* the web interface (css_optimiser.php) has been removed,
  bin/pcsstidy remains the standalone tool

## 2.2.2

fixed licence issue https://github.com/Cerdic/CSSTidy/issues/74 (LGPL everywhere)
Updated documentation on http://cerdic.github.io/CSSTidy/

## 2.2.1

fix: support of `@container` directive https://github.com/Cerdic/CSSTidy/issues/89

## 2.2.0

test suite switch to phpunit

## 2.1.0

fix issues with css4 colors

## 2.0.0

PHP 7.1 is the minimal version. Compatible PHP 8.0 and 8.1

## 1.7.3

fix bug and notice on reverse_left_and_right option

## 1.7.1

fix deprecated with PHP 7.4

## 1.7.0

* provide bin/pcsstidy for command line usage
* support nested @media and @supports rules

## 1.6.5 :

fix warnings with PHP 7.3

## 1.6.4

preserve important comments (starting with !) in the minification `/*! Credits/Licence */`

## 1.6.3

border-radius shorthands optimisation, reverse_left_and_right option

## 1.5.7

PHP 7 compatibility, composer update, Travis CI integration

## 1.5.6
  
fixes minor bugs, mainly on CSS3 properties/units

## 1.5.2

This version is PHP 5.4+ compliant, removes use of GLOBALS, fixes some bugs, integrates CSS3 units
and now available on <https://packagist.org/packages/cerdic/css-tidy>

## 1.4.x

Is the new version coming from master branch (corresponds to the initial trunk of svn repository) after beeing stabilized

## 1.3.1 

this branch corresponds to the last stable relase published by the initial author.
  * It integrates some bugfixes and a 1.3.1 version has been taged
  * Since the original project (<http://csstidy.sourceforge.net/index.php>) has been suspended
here is the import of <https://csstidy.svn.sourceforge.net/svnroot/csstidy> on 2010-11-14

Only PHP version is here maintained