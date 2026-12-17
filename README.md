# CSSTidy

CSSTidy is a CSS minifier

* src/Parser.php is the parser (`Cerdic\CssTidy\Parser`)
* src/Printer.php is the printer (`Cerdic\CssTidy\Printer`)
* src/Optimiser.php is the optimiser (`Cerdic\CssTidy\Optimiser`)
* bin/pcsstidy is the standalone command line executable

This class represents a CSS parser which reads CSS code and saves it in an array.
In opposite to most other CSS parsers, it does not use regular expressions and
thus has full CSS3 support and a higher reliability. The downside of not using regular expressions
is a lower speed though.
Additional to that it applies some optimisations and fixes to the CSS code.

Since v3.1 the parser also understands the CSS Level 4 features that browsers
ship today — see "CSS4 support" below.

## Usage

```php
require 'vendor/autoload.php';

use Cerdic\CssTidy\Parser;

$csstidy = new Parser();

// Set some options :
$csstidy->set_cfg('optimise_shorthands', 2);
$csstidy->set_cfg('template', 'high');

// Parse the CSS
$csstidy->parse($css_code);

// Get back the optimized CSS Code
$css_code_opt = $csstidy->print->plain();
```

Alternatively the CLI can be used directly:

```sh
bin/pcsstidy --template=highest --css_level=CSS4.0 input.css > input.min.css
```

## CSS4 support

Enable the CSS4 property/validation level explicitly (the default stays `CSS3.0`):

```php
$csstidy->set_cfg('css_level', 'CSS4.0'); // or: bin/pcsstidy --css_level=CSS4.0
```

Minified / understood as CSS4 since v3.1:

* at-rules: `@layer` (statement and block, order preserved — it is cascade
  order), `@scope`, `@starting-style`, `@property`, `@position-try`,
  `@font-palette-values`; any **unknown** at-rule is kept as-is, never dropped
* media/container/supports queries incl. range syntax:
  `@media (40rem <= width < 65rem)`
* shorthands: `top/right/bottom/left` → `inset`, and the two-value pairs
  `gap`, `place-content/items/self`, `margin-block/inline`,
  `padding-block/inline`, `inset-block/inline`, `border-block/inline-*`,
  `overscroll-behavior`
* colors: modern functions kept intact (`oklch()`, `lab()`, `color-mix()`…),
  opaque alpha removed (`rgb(255 0 0 / 1)` → `red`, `#ff0000ff` → `red`),
  `rebeccapurple` → `#639`
* units: `svh/dvh/lvh/…`, container query units (`cqw`…), `cap`, `ic`, `lh`,
  `rlh`, `q`…
* selectors: `:is()`, `:where()`, `:has()` pass through untouched
* vendor-prefixed properties (`-webkit-`, `-moz-`, `-ms-`, `-o-`, `-khtml-`…)
  are accepted: never flagged as invalid, never discarded (see #78)

Kept verbatim (valid output, simply not re-optimised yet):

* **CSS nesting** (`.card { color: red; &:hover { … } }`): nested rules are
  preserved byte-for-byte; declarations before the first nested rule stay
  optimised. Full nesting support (selector flattening, `&` substitution)
  requires an AST re-architecture and is planned (issue #97).

## Backward compatibility (legacy v2 API)

Since v3.0.0 the code lives in the `Cerdic\CssTidy` namespace.
The legacy API remains available (but deprecated) through the compatibility
layer `compat.php`, which is loaded automatically by composer and by the
legacy `class.csstidy.php` / `class.csstidy_print.php` /
`class.csstidy_optimise.php` / `data.inc.php` wrappers:

* the classes `csstidy`, `csstidy_print`, `csstidy_optimise`
  (aliases of `Cerdic\CssTidy\Parser`, `Printer`, `Optimiser`)
* the global constants `AT_START`, `AT_END`, `SEL_START`, `SEL_END`,
  `PROPERTY`, `VALUE`, `COMMENT`, `IMPORTANT_COMMENT`, `DEFAULT_AT`
  (see `Cerdic\CssTidy\Token`)

## Requirements

| PHP | status |
|---|---|
| < 7.4 | not supported since v3.0.0 (use csstidy/css-tidy v2.x) |
| 7.4 | minimum version, CI-tested (PHPUnit 9.6) |
| 8.0 - 8.4 | CI-tested, zero PHP deprecation notices |
| 8.5 | CI-tested, zero PHP deprecation notices |
| 8.6 | CI-tested; reviewed against the PHP 8.6 upgrade notes |

Notes:
* PHP 8.6 adds `\f` (form feed) to the characters trimmed by `trim()`:
  this is an improvement here, as \f is CSS whitespace.
* Nothing in the library uses the 8.5/8.6 deprecated features
  (non-canonical casts, `define()` with a 3rd argument,
  `spl_object_hash()`, `strcoll()`, `__sleep()`/`__wakeup()`, ...).

## Changelog

see [CHANGELOG.md](CHANGELOG.md)

## Licence

>Copyright 2005-2007 Florian Schmitz
>Copyright 2010-2026 Cedric Morin
>
>CSSTidy is free software; you can redistribute it and/or modify
>it under the terms of the GNU Lesser General Public License as published by
>the Free Software Foundation; either version 2.1 of the License, or
>(at your option) any later version.
>
>CSSTidy is distributed in the hope that it will be useful,
>but WITHOUT ANY WARRANTY; without even the implied warranty of
>MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
>GNU Lesser General Public License for more details.
>
>You should have received a copy of the GNU Lesser General Public License
>along with this program.  If not, see <http://www.gnu.org/licenses/>.

## History

Original Tracker : <http://sourceforge.net/tracker/?group_id=148404&atid=771415>