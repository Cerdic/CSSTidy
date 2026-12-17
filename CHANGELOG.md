# Changelog

All notable changes to this project will be documented in this file.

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