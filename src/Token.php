<?php

/**
 * CSSTidy - CSS Parser and Optimiser
 *
 * CSS Token class
 * Types of the tokens emitted by the parser and stored in the token stream.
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
 * @author Florian Schmitz (floele at gmail dot com) 2005-2007
 * @author Cedric Morin (cedric at yterium dot com) 2010-2026
 */

namespace Cerdic\CssTidy;

/**
 * CSS token types
 *
 * The parser emits a flat list of `[type, data]` tokens (see Parser::$tokens)
 * where `type` is one of the constants declared here.
 *
 * These replace the former global constants (AT_START, SEL_END, ...) which
 * remain defined for backward compatibility by compat.php.
 *
 * @package csstidy
 * @version 3.1.0
 */
final class Token
{
	/**
	 * Opening of an @-block, e.g. `@media print {`
	 */
	const AT_START = 1;
	/**
	 * Closing of an @-block
	 */
	const AT_END = 2;
	/**
	 * Opening of a selector, e.g. `a:hover {`
	 */
	const SEL_START = 3;
	/**
	 * Closing of a selector block
	 */
	const SEL_END = 4;
	/**
	 * A property name (only in the token stream of a `preserve_css` parse)
	 */
	const PROPERTY = 5;
	/**
	 * A property value
	 */
	const VALUE = 6;
	/**
	 * A standard comment, removed when minifying
	 */
	const COMMENT = 7;
	/**
	 * An important comment (starting with "!") preserved when minifying
	 */
	const IMPORTANT_COMMENT = 8;
	/**
	 * Pseudo-property key holding the raw (un-minified) text of a nested
	 * CSS rule inside a declaration block (issue #97, phase 4).
	 * A control byte never collides with real property names and sorts
	 * after every of them when selector declarations are ksort()ed.
	 */
	const RAW = "\xffraw";
	/**
	 * Key used for the root (non-@-rule) media section in Parser::$css
	 */
	const DEFAULT_AT = 41;

	/**
	 * This class is not instantiable
	 */
	private function __construct()
	{
	}
}
