<?php

/**
 * CSSTidy - CSS Parser and Optimiser
 *
 * Backward-compatibility layer for the legacy (v2) API
 *
 * Since v3.0.0 the library lives in the `Cerdic\CssTidy` namespace
 * (see src/). This file restores the old entry points so that code written
 * against v2 keeps working:
 *
 * - the global token constants: AT_START, AT_END, SEL_START, SEL_END,
 *   PROPERTY, VALUE, COMMENT, IMPORTANT_COMMENT, DEFAULT_AT
 * - the legacy class names: csstidy, csstidy_print, csstidy_optimise
 *
 * All of them are DEPRECATED and will be removed in a future major version.
 * Prefer the namespaced classes and constants.
 *
 * This file is loaded by composer (autoload.files) and by the legacy
 * `class.csstidy*.php` wrappers, so it also works when the library is
 * included directly without composer.
 *
 * Copyright 2005, 2006, 2007 Florian Schmitz
 *
 * This file is part of CSSTidy.
 *
 *   CSSTidy is free software; you can redistribute it and/or modify
 *   it under the terms of the GNU Lesser General Public License as published by
 *   the Free Software Foundation; either version 2.1 of the License, or
 *   (at your option) any later version.
 *
 *   CSSTidy is distributed in the hope that it will be useful,
 *   but WITHOUT ANY WARRANTY; without even the implied warranty of
 *   MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 *   GNU Lesser General Public License for more details.
 *
 *   You should have received a copy of the GNU Lesser General Public License
 *   along with this program.  If not, see <http://www.gnu.org/licenses/>.
 *
 * @license http://opensource.org/licenses/lgpl-license.php GNU Lesser General Public License
 * @package csstidy
 * @author Cedric Morin (cedric at yterium dot com) 2026
 * @version 3.0.0
 */

if (version_compare(PHP_VERSION, '5.4', '<')) {
	die('Requires PHP 5.4 or above');
}

require_once __DIR__ . '/src/Token.php';
require_once __DIR__ . '/src/Data.php';
require_once __DIR__ . '/src/Optimiser.php';
require_once __DIR__ . '/src/Printer.php';
require_once __DIR__ . '/src/Parser.php';

/**
 * Legacy global token constants
 * @deprecated since 3.0.0, use \Cerdic\CssTidy\Token::* instead
 */
if (!defined('AT_START')) {
	define('AT_START',         \Cerdic\CssTidy\Token::AT_START);
	define('AT_END',           \Cerdic\CssTidy\Token::AT_END);
	define('SEL_START',        \Cerdic\CssTidy\Token::SEL_START);
	define('SEL_END',          \Cerdic\CssTidy\Token::SEL_END);
	define('PROPERTY',         \Cerdic\CssTidy\Token::PROPERTY);
	define('VALUE',            \Cerdic\CssTidy\Token::VALUE);
	define('COMMENT',          \Cerdic\CssTidy\Token::COMMENT);
	define('IMPORTANT_COMMENT', \Cerdic\CssTidy\Token::IMPORTANT_COMMENT);
	define('DEFAULT_AT',       \Cerdic\CssTidy\Token::DEFAULT_AT);
}

/**
 * Legacy class names
 * @deprecated since 3.0.0, use \Cerdic\CssTidy\Parser,
 *             \Cerdic\CssTidy\Printer and \Cerdic\CssTidy\Optimiser instead
 */
if (!class_exists('csstidy', false)) {
	class_alias('Cerdic\\CssTidy\\Parser', 'csstidy');
}
if (!class_exists('csstidy_print', false)) {
	class_alias('Cerdic\\CssTidy\\Printer', 'csstidy_print');
}
if (!class_exists('csstidy_optimise', false)) {
	class_alias('Cerdic\\CssTidy\\Optimiser', 'csstidy_optimise');
}
