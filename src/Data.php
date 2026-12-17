<?php

/**
 * CSSTidy - CSS Parser and Optimiser
 *
 * CSS Data class
 * Provides the static CSS reference data (property lists, units, shorthands,
 * color names, at-rules and predefined templates).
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
 * @author Nikolay Matsievsky (speed at webo dot name) 2010
 * @author Cedric Morin (cedric at yterium dot com) 2010-2026
 */

namespace Cerdic\CssTidy;

/**
 * Access to the static CSS data used by the parser and the optimiser
 *
 * The data comes from the historical `data.inc.php` file and keeps its
 * `$data['csstidy'][...]` structure.
 *
 * @package csstidy
 * @version 3.1.0
 */
final class Data {

	/**
	 * Cached loaded data
	 * @var array<string,mixed>|null
	 */
	private static $data = null;

	/**
	 * Returns the full CSS data array (loaded once, cached)
	 *
	 * @return array<string,mixed> the legacy `$data` structure, with a top-level 'csstidy' key
	 */
	public static function load() {
		if (self::$data === null) {
			self::$data = self::defaults();
		}
		return self::$data;
	}

	/**
	 * Returns the 'csstidy' branch of the CSS data
	 *
	 * @return array<string,mixed>
	 */
	public static function get() {
		$data = self::load();
		return $data['csstidy'];
	}

	/**
	 * Builds the raw CSS data (formerly data.inc.php)
	 *
	 * The 'csstidy' branch keys evolve with the library; added along the
	 * 3.x line: css_levels (3.1), shorthands_2 (3.1), vendor_prefixes (3.1.1).
	 *
	 * @return array<string,mixed>
	 */
	private static function defaults() {
		$data = [];

		/**
		 * All whitespace allowed in CSS
		 *
		 * @global array $data['csstidy']['whitespace']
		 * @version 1.0
		 */
		$data['csstidy']['whitespace'] = [' ',"\n","\t","\r","\x0B"];

		/**
		 * All CSS tokens used by csstidy
		 *
		 * @global string $data['csstidy']['tokens']
		 * @version 1.0
		 */
		$data['csstidy']['tokens'] = '/@}{;:=\'"(,\\!$%&)*+.<>?[]^`|~';

		/**
		 * All CSS units (CSS 3 units included)
		 *
		 * @see compress_numbers()
		 * @global array $data['csstidy']['units']
		 * @version 1.0
		 */
		$data['csstidy']['units'] = ['in','cm','mm','pt','pc','px','rem','em','%','ex','gd','vw','vh','vm','deg','grad','rad','turn','ms','s','khz','hz','ch','vmin','vmax','dpi','dpcm','dppx',
													// CSS4 viewport units (css-viewport-1), container query units
													// (css-contain-3), and font-relative units (css-sizing-4/css-values-4)
													// (AnalyseCssNumber matches the longest unit first, so order
													// here doesn't matter — 'vh' never wins over 'svh'/'cqh'…;
													// 'fr' is deliberately NOT a number unit: stripping a
													// track's `0fr` to `0` would corrupt grid-template-*)
													'q','vi','vb',
													'svw','svh','svi','svb','svmin','svmax',
													'lvw','lvh','lvi','lvb','lvmin','lvmax',
													'dvw','dvh','dvi','dvb','dvmin','dvmax',
													'cqw','cqh','cqi','cqb','cqmin','cqmax',
													'cap','ic','lh','rlh','rex','ric','rcap'];

		/**
		 * Available at-rules
		 *
		 * @global array $data['csstidy']['at_rules']
		 * @version 1.1
		 */
		$data['csstidy']['at_rules'] = ['page' => 'is','font-face' => 'atis','charset' => 'iv', 'import' => 'iv','namespace' => 'iv','media' => 'at', 'supports' => 'at', 'keyframes' => 'at','-moz-keyframes' => 'at','-o-keyframes' => 'at','-webkit-keyframes' => 'at','-ms-keyframes' => 'at','container' => 'at','layer' => 'at','scope' => 'at','starting-style' => 'at','property' => 'is','position-try' => 'is','font-palette-values' => 'is'];

		 /**
		 * Properties that need a value with unit
		 *
		 * @todo CSS3 properties
		 * @see compress_numbers();
		 * @global array $data['csstidy']['unit_values']
		 * @version 1.2
		 */
		$data['csstidy']['unit_values'] = ['background', 'background-position', 'background-size', 'border', 'border-top', 'border-right', 'border-bottom', 'border-left', 'border-width',
													'border-top-width', 'border-right-width', 'border-left-width', 'border-bottom-width', 'bottom', 'border-spacing', 'column-gap', 'column-width',
													'font-size', 'height', 'left', 'margin', 'margin-top', 'margin-right', 'margin-bottom', 'margin-left', 'max-height',
													'max-width', 'min-height', 'min-width', 'outline', 'outline-width', 'padding', 'padding-top', 'padding-right',
													'padding-bottom', 'padding-left', 'perspective', 'right', 'top', 'text-indent', 'letter-spacing', 'word-spacing', 'width',
													// CSS4 (issue #97): logical & gap properties take lengths too
													'block-size', 'inline-size', 'min-block-size', 'min-inline-size', 'max-block-size', 'max-inline-size',
													'gap', 'row-gap',
													'inset', 'inset-block', 'inset-block-start', 'inset-block-end', 'inset-inline', 'inset-inline-start', 'inset-inline-end',
													'margin-block', 'margin-block-start', 'margin-block-end', 'margin-inline', 'margin-inline-start', 'margin-inline-end',
													'padding-block', 'padding-block-start', 'padding-block-end', 'padding-inline', 'padding-inline-start', 'padding-inline-end',
													'border-block', 'border-block-start', 'border-block-end', 'border-block-width', 'border-inline', 'border-inline-start', 'border-inline-end', 'border-inline-width',
													'border-block-start-width', 'border-block-end-width', 'border-inline-start-width', 'border-inline-end-width',
													'scroll-margin', 'scroll-padding',
													'contain-intrinsic-size', 'contain-intrinsic-width', 'contain-intrinsic-height'];

		/**
		 * Properties that allow <color> as value
		 *
		 * @todo CSS3 properties
		 * @see compress_numbers();
		 * @global array $data['csstidy']['color_values']
		 * @version 1.0
		 */
		$data['csstidy']['color_values'] = [];
		$data['csstidy']['color_values'][] = 'background-color';
		$data['csstidy']['color_values'][] = 'border-color';
		$data['csstidy']['color_values'][] = 'border-top-color';
		$data['csstidy']['color_values'][] = 'border-right-color';
		$data['csstidy']['color_values'][] = 'border-bottom-color';
		$data['csstidy']['color_values'][] = 'border-left-color';
		$data['csstidy']['color_values'][] = 'color';
		$data['csstidy']['color_values'][] = 'outline-color';
		$data['csstidy']['color_values'][] = 'column-rule-color';
		// CSS4 (issue #97)
		$data['csstidy']['color_values'][] = 'accent-color';
		$data['csstidy']['color_values'][] = 'caret-color';
		$data['csstidy']['color_values'][] = 'scrollbar-color';

		/**
		 * Default values for the background properties
		 *
		 * @todo Possibly property names will change during CSS3 development
		 * @global array $data['csstidy']['background_prop_default']
		 * @see dissolve_short_bg()
		 * @see merge_bg()
		 * @version 1.0
		 */
		$data['csstidy']['background_prop_default'] = [];
		$data['csstidy']['background_prop_default']['background-image'] = 'none';
		$data['csstidy']['background_prop_default']['background-size'] = 'auto';
		$data['csstidy']['background_prop_default']['background-repeat'] = 'repeat';
		$data['csstidy']['background_prop_default']['background-position'] = '0 0';
		$data['csstidy']['background_prop_default']['background-attachment'] = 'scroll';
		$data['csstidy']['background_prop_default']['background-clip'] = 'border';
		$data['csstidy']['background_prop_default']['background-origin'] = 'padding';
		$data['csstidy']['background_prop_default']['background-color'] = 'transparent';

		/**
		 * Default values for the font properties
		 *
		 * @global array $data['csstidy']['font_prop_default']
		 * @see merge_fonts()
		 * @version 1.3
		 */
		$data['csstidy']['font_prop_default'] = [];
		$data['csstidy']['font_prop_default']['font-style'] = 'normal';
		$data['csstidy']['font_prop_default']['font-variant'] = 'normal';
		$data['csstidy']['font_prop_default']['font-weight'] = 'normal';
		$data['csstidy']['font_prop_default']['font-size'] = '';
		$data['csstidy']['font_prop_default']['line-height'] = '';
		$data['csstidy']['font_prop_default']['font-family'] = '';

		/**
		 * A list of non-W3C color names which get replaced by their hex-codes
		 *
		 * @global array $data['csstidy']['replace_colors']
		 * @see cut_color()
		 * @version 1.0
		 */
		$data['csstidy']['replace_colors'] = [];
		$data['csstidy']['replace_colors']['aliceblue'] = '#f0f8ff';
		$data['csstidy']['replace_colors']['antiquewhite'] = '#faebd7';
		$data['csstidy']['replace_colors']['aquamarine'] = '#7fffd4';
		$data['csstidy']['replace_colors']['azure'] = '#f0ffff';
		$data['csstidy']['replace_colors']['beige'] = '#f5f5dc';
		$data['csstidy']['replace_colors']['bisque'] = '#ffe4c4';
		$data['csstidy']['replace_colors']['blanchedalmond'] = '#ffebcd';
		$data['csstidy']['replace_colors']['blueviolet'] = '#8a2be2';
		$data['csstidy']['replace_colors']['brown'] = '#a52a2a';
		$data['csstidy']['replace_colors']['burlywood'] = '#deb887';
		$data['csstidy']['replace_colors']['cadetblue'] = '#5f9ea0';
		$data['csstidy']['replace_colors']['chartreuse'] = '#7fff00';
		$data['csstidy']['replace_colors']['chocolate'] = '#d2691e';
		$data['csstidy']['replace_colors']['coral'] = '#ff7f50';
		$data['csstidy']['replace_colors']['cornflowerblue'] = '#6495ed';
		$data['csstidy']['replace_colors']['cornsilk'] = '#fff8dc';
		$data['csstidy']['replace_colors']['crimson'] = '#dc143c';
		$data['csstidy']['replace_colors']['cyan'] = '#00ffff';
		$data['csstidy']['replace_colors']['darkblue'] = '#00008b';
		$data['csstidy']['replace_colors']['darkcyan'] = '#008b8b';
		$data['csstidy']['replace_colors']['darkgoldenrod'] = '#b8860b';
		$data['csstidy']['replace_colors']['darkgray'] = '#a9a9a9';
		$data['csstidy']['replace_colors']['darkgreen'] = '#006400';
		$data['csstidy']['replace_colors']['darkkhaki'] = '#bdb76b';
		$data['csstidy']['replace_colors']['darkmagenta'] = '#8b008b';
		$data['csstidy']['replace_colors']['darkolivegreen'] = '#556b2f';
		$data['csstidy']['replace_colors']['darkorange'] = '#ff8c00';
		$data['csstidy']['replace_colors']['darkorchid'] = '#9932cc';
		$data['csstidy']['replace_colors']['darkred'] = '#8b0000';
		$data['csstidy']['replace_colors']['darksalmon'] = '#e9967a';
		$data['csstidy']['replace_colors']['darkseagreen'] = '#8fbc8f';
		$data['csstidy']['replace_colors']['darkslateblue'] = '#483d8b';
		$data['csstidy']['replace_colors']['darkslategray'] = '#2f4f4f';
		$data['csstidy']['replace_colors']['darkturquoise'] = '#00ced1';
		$data['csstidy']['replace_colors']['darkviolet'] = '#9400d3';
		$data['csstidy']['replace_colors']['deeppink'] = '#ff1493';
		$data['csstidy']['replace_colors']['deepskyblue'] = '#00bfff';
		$data['csstidy']['replace_colors']['dimgray'] = '#696969';
		$data['csstidy']['replace_colors']['dodgerblue'] = '#1e90ff';
		$data['csstidy']['replace_colors']['feldspar'] = '#d19275';
		$data['csstidy']['replace_colors']['firebrick'] = '#b22222';
		$data['csstidy']['replace_colors']['floralwhite'] = '#fffaf0';
		$data['csstidy']['replace_colors']['forestgreen'] = '#228b22';
		$data['csstidy']['replace_colors']['gainsboro'] = '#dcdcdc';
		$data['csstidy']['replace_colors']['ghostwhite'] = '#f8f8ff';
		$data['csstidy']['replace_colors']['gold'] = '#ffd700';
		$data['csstidy']['replace_colors']['goldenrod'] = '#daa520';
		$data['csstidy']['replace_colors']['greenyellow'] = '#adff2f';
		$data['csstidy']['replace_colors']['honeydew'] = '#f0fff0';
		$data['csstidy']['replace_colors']['hotpink'] = '#ff69b4';
		$data['csstidy']['replace_colors']['indianred'] = '#cd5c5c';
		$data['csstidy']['replace_colors']['indigo'] = '#4b0082';
		$data['csstidy']['replace_colors']['ivory'] = '#fffff0';
		$data['csstidy']['replace_colors']['khaki'] = '#f0e68c';
		$data['csstidy']['replace_colors']['lavender'] = '#e6e6fa';
		$data['csstidy']['replace_colors']['lavenderblush'] = '#fff0f5';
		$data['csstidy']['replace_colors']['lawngreen'] = '#7cfc00';
		$data['csstidy']['replace_colors']['lemonchiffon'] = '#fffacd';
		$data['csstidy']['replace_colors']['lightblue'] = '#add8e6';
		$data['csstidy']['replace_colors']['lightcoral'] = '#f08080';
		$data['csstidy']['replace_colors']['lightcyan'] = '#e0ffff';
		$data['csstidy']['replace_colors']['lightgoldenrodyellow'] = '#fafad2';
		$data['csstidy']['replace_colors']['lightgrey'] = '#d3d3d3';
		$data['csstidy']['replace_colors']['lightgreen'] = '#90ee90';
		$data['csstidy']['replace_colors']['lightpink'] = '#ffb6c1';
		$data['csstidy']['replace_colors']['lightsalmon'] = '#ffa07a';
		$data['csstidy']['replace_colors']['lightseagreen'] = '#20b2aa';
		$data['csstidy']['replace_colors']['lightskyblue'] = '#87cefa';
		$data['csstidy']['replace_colors']['lightslateblue'] = '#8470ff';
		$data['csstidy']['replace_colors']['lightslategray'] = '#778899';
		$data['csstidy']['replace_colors']['lightsteelblue'] = '#b0c4de';
		$data['csstidy']['replace_colors']['lightyellow'] = '#ffffe0';
		$data['csstidy']['replace_colors']['limegreen'] = '#32cd32';
		$data['csstidy']['replace_colors']['linen'] = '#faf0e6';
		$data['csstidy']['replace_colors']['magenta'] = '#ff00ff';
		$data['csstidy']['replace_colors']['mediumaquamarine'] = '#66cdaa';
		$data['csstidy']['replace_colors']['mediumblue'] = '#0000cd';
		$data['csstidy']['replace_colors']['mediumorchid'] = '#ba55d3';
		$data['csstidy']['replace_colors']['mediumpurple'] = '#9370d8';
		$data['csstidy']['replace_colors']['mediumseagreen'] = '#3cb371';
		$data['csstidy']['replace_colors']['mediumslateblue'] = '#7b68ee';
		$data['csstidy']['replace_colors']['mediumspringgreen'] = '#00fa9a';
		$data['csstidy']['replace_colors']['mediumturquoise'] = '#48d1cc';
		$data['csstidy']['replace_colors']['mediumvioletred'] = '#c71585';
		$data['csstidy']['replace_colors']['midnightblue'] = '#191970';
		$data['csstidy']['replace_colors']['mintcream'] = '#f5fffa';
		$data['csstidy']['replace_colors']['mistyrose'] = '#ffe4e1';
		$data['csstidy']['replace_colors']['moccasin'] = '#ffe4b5';
		$data['csstidy']['replace_colors']['navajowhite'] = '#ffdead';
		$data['csstidy']['replace_colors']['oldlace'] = '#fdf5e6';
		$data['csstidy']['replace_colors']['olivedrab'] = '#6b8e23';
		$data['csstidy']['replace_colors']['orangered'] = '#ff4500';
		$data['csstidy']['replace_colors']['orchid'] = '#da70d6';
		$data['csstidy']['replace_colors']['palegoldenrod'] = '#eee8aa';
		$data['csstidy']['replace_colors']['palegreen'] = '#98fb98';
		$data['csstidy']['replace_colors']['paleturquoise'] = '#afeeee';
		$data['csstidy']['replace_colors']['palevioletred'] = '#d87093';
		$data['csstidy']['replace_colors']['papayawhip'] = '#ffefd5';
		$data['csstidy']['replace_colors']['peachpuff'] = '#ffdab9';
		$data['csstidy']['replace_colors']['peru'] = '#cd853f';
		$data['csstidy']['replace_colors']['pink'] = '#ffc0cb';
		$data['csstidy']['replace_colors']['plum'] = '#dda0dd';
		$data['csstidy']['replace_colors']['powderblue'] = '#b0e0e6';
		$data['csstidy']['replace_colors']['rosybrown'] = '#bc8f8f';
		$data['csstidy']['replace_colors']['royalblue'] = '#4169e1';
		$data['csstidy']['replace_colors']['saddlebrown'] = '#8b4513';
		$data['csstidy']['replace_colors']['salmon'] = '#fa8072';
		$data['csstidy']['replace_colors']['sandybrown'] = '#f4a460';
		$data['csstidy']['replace_colors']['seagreen'] = '#2e8b57';
		$data['csstidy']['replace_colors']['seashell'] = '#fff5ee';
		$data['csstidy']['replace_colors']['sienna'] = '#a0522d';
		$data['csstidy']['replace_colors']['skyblue'] = '#87ceeb';
		$data['csstidy']['replace_colors']['slateblue'] = '#6a5acd';
		$data['csstidy']['replace_colors']['slategray'] = '#708090';
		$data['csstidy']['replace_colors']['snow'] = '#fffafa';
		$data['csstidy']['replace_colors']['springgreen'] = '#00ff7f';
		$data['csstidy']['replace_colors']['steelblue'] = '#4682b4';
		$data['csstidy']['replace_colors']['tan'] = '#d2b48c';
		$data['csstidy']['replace_colors']['thistle'] = '#d8bfd8';
		$data['csstidy']['replace_colors']['tomato'] = '#ff6347';
		$data['csstidy']['replace_colors']['turquoise'] = '#40e0d0';
		$data['csstidy']['replace_colors']['violet'] = '#ee82ee';
		$data['csstidy']['replace_colors']['violetred'] = '#d02090';
		$data['csstidy']['replace_colors']['wheat'] = '#f5deb3';
		$data['csstidy']['replace_colors']['whitesmoke'] = '#f5f5f5';
		$data['csstidy']['replace_colors']['yellowgreen'] = '#9acd32';
		// CSS4 named color (css-color-4), compressible to its 3-digit hex form
		$data['csstidy']['replace_colors']['rebeccapurple'] = '#663399';

		/**
		 * A list of all shorthand properties that are devided into four properties and/or have four subvalues
		 *
		 * @global array $data['csstidy']['shorthands']
		 * @todo Are there new ones in CSS3?
		 * @see dissolve_4value_shorthands()
		 * @see merge_4value_shorthands()
		 * @version 1.0
		 */
		$data['csstidy']['shorthands'] = [];
		$data['csstidy']['shorthands']['border-color'] = ['border-top-color','border-right-color','border-bottom-color','border-left-color'];
		$data['csstidy']['shorthands']['border-style'] = ['border-top-style','border-right-style','border-bottom-style','border-left-style'];
		$data['csstidy']['shorthands']['border-width'] = ['border-top-width','border-right-width','border-bottom-width','border-left-width'];
		$data['csstidy']['shorthands']['margin'] = ['margin-top','margin-right','margin-bottom','margin-left'];
		$data['csstidy']['shorthands']['padding'] = ['padding-top','padding-right','padding-bottom','padding-left'];
		// css-inset-3: same top/right/bottom/left order as margin/padding
		$data['csstidy']['shorthands']['inset'] = ['top','right','bottom','left'];

		/**
		 * CSS4 two-value shorthands: <a> <b> where one value means both
		 * (gap, place-*, logical property pairs and overscroll-behavior).
		 * Kept in a separate table from the 4-value shorthands because the
		 * collapse/expand rules differ (never 3 or 4 values).
		 * @global array $data['csstidy']['shorthands_2']
		 * @see Optimiser::dissolve_2value_shorthands()
		 * @see Optimiser::merge_2value_shorthands()
		 */
		$data['csstidy']['shorthands_2'] = [
			'gap' => ['row-gap', 'column-gap'],
			'margin-block' => ['margin-block-start', 'margin-block-end'],
			'margin-inline' => ['margin-inline-start', 'margin-inline-end'],
			'padding-block' => ['padding-block-start', 'padding-block-end'],
			'padding-inline' => ['padding-inline-start', 'padding-inline-end'],
			'inset-block' => ['inset-block-start', 'inset-block-end'],
			'inset-inline' => ['inset-inline-start', 'inset-inline-end'],
			'border-block-width' => ['border-block-start-width', 'border-block-end-width'],
			'border-block-style' => ['border-block-start-style', 'border-block-end-style'],
			'border-block-color' => ['border-block-start-color', 'border-block-end-color'],
			'border-inline-width' => ['border-inline-start-width', 'border-inline-end-width'],
			'border-inline-style' => ['border-inline-start-style', 'border-inline-end-style'],
			'border-inline-color' => ['border-inline-start-color', 'border-inline-end-color'],
			'overscroll-behavior' => ['overscroll-behavior-x', 'overscroll-behavior-y'],
			'place-content' => ['align-content', 'justify-content'],
			'place-items' => ['align-items', 'justify-items'],
			'place-self' => ['align-self', 'justify-self'],
		];

		$data['csstidy']['radius_shorthands']['border-radius'] = ['border-top-left-radius','border-top-right-radius','border-bottom-right-radius','border-bottom-left-radius'];
		$data['csstidy']['radius_shorthands']['-webkit-border-radius'] = ['-webkit-border-top-left-radius','-webkit-border-top-right-radius','-webkit-border-bottom-right-radius','-webkit-border-bottom-left-radius'];
		$data['csstidy']['radius_shorthands']['-moz-border-radius'] = ['-moz-border-radius-topleft','-moz-border-radius-topright','-moz-border-radius-bottomright','-moz-border-radius-bottomleft'];

		/**
		 * CSS levels known to csstidy, ordered by rank (living standard:
		 * a property introduced in an earlier level stays valid in later ones).
		 * Used by csstidy::property_is_valid() and the @-nesting behaviour.
		 *
		 * @global array $data['csstidy']['css_levels']
		 * @version 3.1
		 * @see Cerdic\CssTidy\Parser::property_is_valid()
		 */
		$data['csstidy']['css_levels'] = ['CSS1.0' => 1, 'CSS2.0' => 2, 'CSS2.1' => 3, 'CSS3.0' => 4, 'CSS4.0' => 5];

		/**
		 * All CSS Properties. Needed for csstidy::property_is_next()
		 *
		 * @global array $data['csstidy']['all_properties']
		 * @version 1.1
		 * @see csstidy::property_is_next()
		 */
		$data['csstidy']['all_properties']['alignment-adjust'] = 'CSS3.0';
		$data['csstidy']['all_properties']['alignment-baseline'] = 'CSS3.0';
		$data['csstidy']['all_properties']['animation'] = 'CSS3.0';
		$data['csstidy']['all_properties']['animation-delay'] = 'CSS3.0';
		$data['csstidy']['all_properties']['animation-direction'] = 'CSS3.0';
		$data['csstidy']['all_properties']['animation-duration'] = 'CSS3.0';
		$data['csstidy']['all_properties']['animation-iteration-count'] = 'CSS3.0';
		$data['csstidy']['all_properties']['animation-name'] = 'CSS3.0';
		$data['csstidy']['all_properties']['animation-play-state'] = 'CSS3.0';
		$data['csstidy']['all_properties']['animation-timing-function'] = 'CSS3.0';
		$data['csstidy']['all_properties']['appearance'] = 'CSS3.0';
		$data['csstidy']['all_properties']['azimuth'] = 'CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['backface-visibility'] = 'CSS3.0';
		$data['csstidy']['all_properties']['background'] = 'CSS1.0,CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['background-attachment'] = 'CSS1.0,CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['background-clip'] = 'CSS3.0';
		$data['csstidy']['all_properties']['background-color'] = 'CSS1.0,CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['background-image'] = 'CSS1.0,CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['background-origin'] = 'CSS3.0';
		$data['csstidy']['all_properties']['background-position'] = 'CSS1.0,CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['background-repeat'] = 'CSS1.0,CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['background-size'] = 'CSS3.0';
		$data['csstidy']['all_properties']['baseline-shift'] = 'CSS3.0';
		$data['csstidy']['all_properties']['binding'] = 'CSS3.0';
		$data['csstidy']['all_properties']['bleed'] = 'CSS3.0';
		$data['csstidy']['all_properties']['bookmark-label'] = 'CSS3.0';
		$data['csstidy']['all_properties']['bookmark-level'] = 'CSS3.0';
		$data['csstidy']['all_properties']['bookmark-state'] = 'CSS3.0';
		$data['csstidy']['all_properties']['bookmark-target'] = 'CSS3.0';
		$data['csstidy']['all_properties']['border'] = 'CSS1.0,CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['border-bottom'] = 'CSS1.0,CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['border-bottom-color'] = 'CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['border-bottom-left-radius'] = 'CSS3.0';
		$data['csstidy']['all_properties']['border-bottom-right-radius'] = 'CSS3.0';
		$data['csstidy']['all_properties']['border-bottom-style'] = 'CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['border-bottom-width'] = 'CSS1.0,CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['border-collapse'] = 'CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['border-color'] = 'CSS1.0,CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['border-image'] = 'CSS3.0';
		$data['csstidy']['all_properties']['border-image-outset'] = 'CSS3.0';
		$data['csstidy']['all_properties']['border-image-repeat'] = 'CSS3.0';
		$data['csstidy']['all_properties']['border-image-slice'] = 'CSS3.0';
		$data['csstidy']['all_properties']['border-image-source'] = 'CSS3.0';
		$data['csstidy']['all_properties']['border-image-width'] = 'CSS3.0';
		$data['csstidy']['all_properties']['border-left'] = 'CSS1.0,CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['border-left-color'] = 'CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['border-left-style'] = 'CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['border-left-width'] = 'CSS1.0,CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['border-radius'] = 'CSS3.0';
		$data['csstidy']['all_properties']['border-right'] = 'CSS1.0,CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['border-right-color'] = 'CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['border-right-style'] = 'CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['border-right-width'] = 'CSS1.0,CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['border-spacing'] = 'CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['border-style'] = 'CSS1.0,CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['border-top'] = 'CSS1.0,CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['border-top-color'] = 'CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['border-top-left-radius'] = 'CSS3.0';
		$data['csstidy']['all_properties']['border-top-right-radius'] = 'CSS3.0';
		$data['csstidy']['all_properties']['border-top-style'] = 'CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['border-top-width'] = 'CSS1.0,CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['border-width'] = 'CSS1.0,CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['bottom'] = 'CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['box-decoration-break'] = 'CSS3.0';
		$data['csstidy']['all_properties']['box-shadow'] = 'CSS3.0';
		$data['csstidy']['all_properties']['box-sizing'] = 'CSS3.0';
		$data['csstidy']['all_properties']['break-after'] = 'CSS3.0';
		$data['csstidy']['all_properties']['break-before'] = 'CSS3.0';
		$data['csstidy']['all_properties']['break-inside'] = 'CSS3.0';
		$data['csstidy']['all_properties']['caption-side'] = 'CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['clear'] = 'CSS1.0,CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['clip'] = 'CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['color'] = 'CSS1.0,CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['color-profile'] = 'CSS3.0';
		$data['csstidy']['all_properties']['column-count'] = 'CSS3.0';
		$data['csstidy']['all_properties']['column-fill'] = 'CSS3.0';
		$data['csstidy']['all_properties']['column-gap'] = 'CSS3.0';
		$data['csstidy']['all_properties']['column-rule'] = 'CSS3.0';
		$data['csstidy']['all_properties']['column-rule-color'] = 'CSS3.0';
		$data['csstidy']['all_properties']['column-rule-style'] = 'CSS3.0';
		$data['csstidy']['all_properties']['column-rule-width'] = 'CSS3.0';
		$data['csstidy']['all_properties']['column-span'] = 'CSS3.0';
		$data['csstidy']['all_properties']['column-width'] = 'CSS3.0';
		$data['csstidy']['all_properties']['columns'] = 'CSS3.0';
		$data['csstidy']['all_properties']['content'] = 'CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['counter-increment'] = 'CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['counter-reset'] = 'CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['crop'] = 'CSS3.0';
		$data['csstidy']['all_properties']['cue'] = 'CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['cue-after'] = 'CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['cue-before'] = 'CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['cursor'] = 'CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['direction'] = 'CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['display'] = 'CSS1.0,CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['dominant-baseline'] = 'CSS3.0';
		$data['csstidy']['all_properties']['drop-initial-after-adjust'] = 'CSS3.0';
		$data['csstidy']['all_properties']['drop-initial-after-align'] = 'CSS3.0';
		$data['csstidy']['all_properties']['drop-initial-before-adjust'] = 'CSS3.0';
		$data['csstidy']['all_properties']['drop-initial-before-align'] = 'CSS3.0';
		$data['csstidy']['all_properties']['drop-initial-size'] = 'CSS3.0';
		$data['csstidy']['all_properties']['drop-initial-value'] = 'CSS3.0';
		$data['csstidy']['all_properties']['elevation'] = 'CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['empty-cells'] = 'CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['fit'] = 'CSS3.0';
		$data['csstidy']['all_properties']['fit-position'] = 'CSS3.0';
		$data['csstidy']['all_properties']['flex-align'] = 'CSS3.0';
		$data['csstidy']['all_properties']['flex-flow'] = 'CSS3.0';
		$data['csstidy']['all_properties']['flex-line-pack'] = 'CSS3.0';
		$data['csstidy']['all_properties']['flex-order'] = 'CSS3.0';
		$data['csstidy']['all_properties']['flex-pack'] = 'CSS3.0';
		$data['csstidy']['all_properties']['float'] = 'CSS1.0,CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['float-offset'] = 'CSS3.0';
		$data['csstidy']['all_properties']['font'] = 'CSS1.0,CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['font-family'] = 'CSS1.0,CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['font-size'] = 'CSS1.0,CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['font-size-adjust'] = 'CSS2.0,CSS3.0';
		$data['csstidy']['all_properties']['font-stretch'] = 'CSS2.0,CSS3.0';
		$data['csstidy']['all_properties']['font-style'] = 'CSS1.0,CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['font-variant'] = 'CSS1.0,CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['font-weight'] = 'CSS1.0,CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['grid-columns'] = 'CSS3.0';
		$data['csstidy']['all_properties']['grid-rows'] = 'CSS3.0';
		$data['csstidy']['all_properties']['hanging-punctuation'] = 'CSS3.0';
		$data['csstidy']['all_properties']['height'] = 'CSS1.0,CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['hyphenate-after'] = 'CSS3.0';
		$data['csstidy']['all_properties']['hyphenate-before'] = 'CSS3.0';
		$data['csstidy']['all_properties']['hyphenate-character'] = 'CSS3.0';
		$data['csstidy']['all_properties']['hyphenate-lines'] = 'CSS3.0';
		$data['csstidy']['all_properties']['hyphenate-resource'] = 'CSS3.0';
		$data['csstidy']['all_properties']['hyphens'] = 'CSS3.0';
		$data['csstidy']['all_properties']['icon'] = 'CSS3.0';
		$data['csstidy']['all_properties']['image-orientation'] = 'CSS3.0';
		$data['csstidy']['all_properties']['image-rendering'] = 'CSS3.0';
		$data['csstidy']['all_properties']['image-resolution'] = 'CSS3.0';
		$data['csstidy']['all_properties']['inline-box-align'] = 'CSS3.0';
		$data['csstidy']['all_properties']['left'] = 'CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['letter-spacing'] = 'CSS1.0,CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['line-break'] = 'CSS3.0';
		$data['csstidy']['all_properties']['line-height'] = 'CSS1.0,CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['line-stacking'] = 'CSS3.0';
		$data['csstidy']['all_properties']['line-stacking-ruby'] = 'CSS3.0';
		$data['csstidy']['all_properties']['line-stacking-shift'] = 'CSS3.0';
		$data['csstidy']['all_properties']['line-stacking-strategy'] = 'CSS3.0';
		$data['csstidy']['all_properties']['list-style'] = 'CSS1.0,CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['list-style-image'] = 'CSS1.0,CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['list-style-position'] = 'CSS1.0,CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['list-style-type'] = 'CSS1.0,CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['margin'] = 'CSS1.0,CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['margin-bottom'] = 'CSS1.0,CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['margin-left'] = 'CSS1.0,CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['margin-right'] = 'CSS1.0,CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['margin-top'] = 'CSS1.0,CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['marker-offset'] = 'CSS2.0,CSS3.0';
		$data['csstidy']['all_properties']['marks'] = 'CSS2.0,CSS3.0';
		$data['csstidy']['all_properties']['marquee-direction'] = 'CSS3.0';
		$data['csstidy']['all_properties']['marquee-loop'] = 'CSS3.0';
		$data['csstidy']['all_properties']['marquee-play-count'] = 'CSS3.0';
		$data['csstidy']['all_properties']['marquee-speed'] = 'CSS3.0';
		$data['csstidy']['all_properties']['marquee-style'] = 'CSS3.0';
		$data['csstidy']['all_properties']['max-height'] = 'CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['max-width'] = 'CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['min-height'] = 'CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['min-width'] = 'CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['move-to'] = 'CSS3.0';
		$data['csstidy']['all_properties']['nav-down'] = 'CSS3.0';
		$data['csstidy']['all_properties']['nav-index'] = 'CSS3.0';
		$data['csstidy']['all_properties']['nav-left'] = 'CSS3.0';
		$data['csstidy']['all_properties']['nav-right'] = 'CSS3.0';
		$data['csstidy']['all_properties']['nav-up'] = 'CSS3.0';
		$data['csstidy']['all_properties']['opacity'] = 'CSS3.0';
		$data['csstidy']['all_properties']['orphans'] = 'CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['outline'] = 'CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['outline-color'] = 'CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['outline-offset'] = 'CSS3.0';
		$data['csstidy']['all_properties']['outline-style'] = 'CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['outline-width'] = 'CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['overflow'] = 'CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['overflow-style'] = 'CSS3.0';
		$data['csstidy']['all_properties']['overflow-wrap'] = 'CSS3.0';
		$data['csstidy']['all_properties']['overflow-x'] = 'CSS3.0';
		$data['csstidy']['all_properties']['overflow-y'] = 'CSS3.0';
		$data['csstidy']['all_properties']['padding'] = 'CSS1.0,CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['padding-bottom'] = 'CSS1.0,CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['padding-left'] = 'CSS1.0,CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['padding-right'] = 'CSS1.0,CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['padding-top'] = 'CSS1.0,CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['page'] = 'CSS2.0,CSS3.0';
		$data['csstidy']['all_properties']['page-break-after'] = 'CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['page-break-before'] = 'CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['page-break-inside'] = 'CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['page-policy'] = 'CSS3.0';
		$data['csstidy']['all_properties']['pause'] = 'CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['pause-after'] = 'CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['pause-before'] = 'CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['perspective'] = 'CSS3.0';
		$data['csstidy']['all_properties']['perspective-origin'] = 'CSS3.0';
		$data['csstidy']['all_properties']['phonemes'] = 'CSS3.0';
		$data['csstidy']['all_properties']['pitch'] = 'CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['pitch-range'] = 'CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['play-during'] = 'CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['position'] = 'CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['presentation-level'] = 'CSS3.0';
		$data['csstidy']['all_properties']['punctuation-trim'] = 'CSS3.0';
		$data['csstidy']['all_properties']['quotes'] = 'CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['rendering-intent'] = 'CSS3.0';
		$data['csstidy']['all_properties']['resize'] = 'CSS3.0';
		$data['csstidy']['all_properties']['rest'] = 'CSS3.0';
		$data['csstidy']['all_properties']['rest-after'] = 'CSS3.0';
		$data['csstidy']['all_properties']['rest-before'] = 'CSS3.0';
		$data['csstidy']['all_properties']['richness'] = 'CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['right'] = 'CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['rotation'] = 'CSS3.0';
		$data['csstidy']['all_properties']['rotation-point'] = 'CSS3.0';
		$data['csstidy']['all_properties']['ruby-align'] = 'CSS3.0';
		$data['csstidy']['all_properties']['ruby-overhang'] = 'CSS3.0';
		$data['csstidy']['all_properties']['ruby-position'] = 'CSS3.0';
		$data['csstidy']['all_properties']['ruby-span'] = 'CSS3.0';
		$data['csstidy']['all_properties']['size'] = 'CSS2.0,CSS3.0';
		$data['csstidy']['all_properties']['speak'] = 'CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['speak-header'] = 'CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['speak-numeral'] = 'CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['speak-punctuation'] = 'CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['speech-rate'] = 'CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['src'] = 'CSS3.0';
		$data['csstidy']['all_properties']['stress'] = 'CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['string-set'] = 'CSS3.0';
		$data['csstidy']['all_properties']['tab-size'] = 'CSS3.0';
		$data['csstidy']['all_properties']['table-layout'] = 'CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['target'] = 'CSS3.0';
		$data['csstidy']['all_properties']['target-name'] = 'CSS3.0';
		$data['csstidy']['all_properties']['target-new'] = 'CSS3.0';
		$data['csstidy']['all_properties']['target-position'] = 'CSS3.0';
		$data['csstidy']['all_properties']['text-align'] = 'CSS1.0,CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['text-align-last'] = 'CSS3.0';
		$data['csstidy']['all_properties']['text-decoration'] = 'CSS1.0,CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['text-decoration-color'] = 'CSS3.0';
		$data['csstidy']['all_properties']['text-decoration-line'] = 'CSS3.0';
		$data['csstidy']['all_properties']['text-decoration-skip'] = 'CSS3.0';
		$data['csstidy']['all_properties']['text-decoration-style'] = 'CSS3.0';
		$data['csstidy']['all_properties']['text-emphasis'] = 'CSS3.0';
		$data['csstidy']['all_properties']['text-emphasis-color'] = 'CSS3.0';
		$data['csstidy']['all_properties']['text-emphasis-position'] = 'CSS3.0';
		$data['csstidy']['all_properties']['text-emphasis-style'] = 'CSS3.0';
		$data['csstidy']['all_properties']['text-height'] = 'CSS3.0';
		$data['csstidy']['all_properties']['text-indent'] = 'CSS1.0,CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['text-justify'] = 'CSS3.0';
		$data['csstidy']['all_properties']['text-outline'] = 'CSS3.0';
		$data['csstidy']['all_properties']['text-shadow'] = 'CSS2.0,CSS3.0';
		$data['csstidy']['all_properties']['text-space-collapse'] = 'CSS3.0';
		$data['csstidy']['all_properties']['text-transform'] = 'CSS1.0,CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['text-underline-position'] = 'CSS3.0';
		$data['csstidy']['all_properties']['text-wrap'] = 'CSS3.0';
		$data['csstidy']['all_properties']['top'] = 'CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['transform'] = 'CSS3.0';
		$data['csstidy']['all_properties']['transform-origin'] = 'CSS3.0';
		$data['csstidy']['all_properties']['transform-style'] = 'CSS3.0';
		$data['csstidy']['all_properties']['transition'] = 'CSS3.0';
		$data['csstidy']['all_properties']['transition-delay'] = 'CSS3.0';
		$data['csstidy']['all_properties']['transition-duration'] = 'CSS3.0';
		$data['csstidy']['all_properties']['transition-property'] = 'CSS3.0';
		$data['csstidy']['all_properties']['transition-timing-function'] = 'CSS3.0';
		$data['csstidy']['all_properties']['unicode-bidi'] = 'CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['vertical-align'] = 'CSS1.0,CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['visibility'] = 'CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['voice-balance'] = 'CSS3.0';
		$data['csstidy']['all_properties']['voice-duration'] = 'CSS3.0';
		$data['csstidy']['all_properties']['voice-family'] = 'CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['voice-pitch'] = 'CSS3.0';
		$data['csstidy']['all_properties']['voice-pitch-range'] = 'CSS3.0';
		$data['csstidy']['all_properties']['voice-rate'] = 'CSS3.0';
		$data['csstidy']['all_properties']['voice-stress'] = 'CSS3.0';
		$data['csstidy']['all_properties']['voice-volume'] = 'CSS3.0';
		$data['csstidy']['all_properties']['volume'] = 'CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['white-space'] = 'CSS1.0,CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['widows'] = 'CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['width'] = 'CSS1.0,CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['word-break'] = 'CSS3.0';
		$data['csstidy']['all_properties']['word-spacing'] = 'CSS1.0,CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['word-wrap'] = 'CSS3.0';
		$data['csstidy']['all_properties']['z-index'] = 'CSS2.0,CSS2.1,CSS3.0';
		$data['csstidy']['all_properties']['--custom'] = 'CSS3.0';

		/**
		 * CSS4 properties (curated: features actually shipped by browsers
		 * and defined by the css-* Level 4 specs, see issue #97).
		 * Tagged CSS4.0, so they only count as valid when css_level is CSS4.0;
		 * at lower levels they are simply "unknown" (kept unless
		 * discard_invalid_properties is on, but no shorthands applied).
		 * @see Cerdic\CssTidy\Parser::property_is_valid()
		 */
		// css-layout-3/4: grid, subgrid, logical sizing
		$data['csstidy']['all_properties']['grid'] = 'CSS4.0';
		$data['csstidy']['all_properties']['grid-area'] = 'CSS4.0';
		$data['csstidy']['all_properties']['grid-auto-columns'] = 'CSS4.0';
		$data['csstidy']['all_properties']['grid-auto-flow'] = 'CSS4.0';
		$data['csstidy']['all_properties']['grid-auto-rows'] = 'CSS4.0';
		$data['csstidy']['all_properties']['grid-column'] = 'CSS4.0';
		$data['csstidy']['all_properties']['grid-column-end'] = 'CSS4.0';
		$data['csstidy']['all_properties']['grid-column-start'] = 'CSS4.0';
		$data['csstidy']['all_properties']['grid-row'] = 'CSS4.0';
		$data['csstidy']['all_properties']['grid-row-end'] = 'CSS4.0';
		$data['csstidy']['all_properties']['grid-row-start'] = 'CSS4.0';
		$data['csstidy']['all_properties']['grid-template'] = 'CSS4.0';
		$data['csstidy']['all_properties']['grid-template-areas'] = 'CSS4.0';
		$data['csstidy']['all_properties']['grid-template-columns'] = 'CSS4.0';
		$data['csstidy']['all_properties']['grid-template-rows'] = 'CSS4.0';
		$data['csstidy']['all_properties']['gap'] = 'CSS4.0';
		$data['csstidy']['all_properties']['row-gap'] = 'CSS4.0';
		$data['csstidy']['all_properties']['aspect-ratio'] = 'CSS4.0';
		$data['csstidy']['all_properties']['place-content'] = 'CSS4.0';
		$data['csstidy']['all_properties']['place-items'] = 'CSS4.0';
		$data['csstidy']['all_properties']['place-self'] = 'CSS4.0';
		// css-logical: logical sizing, insets, margins, padding, borders
		$data['csstidy']['all_properties']['block-size'] = 'CSS4.0';
		$data['csstidy']['all_properties']['inline-size'] = 'CSS4.0';
		$data['csstidy']['all_properties']['min-block-size'] = 'CSS4.0';
		$data['csstidy']['all_properties']['min-inline-size'] = 'CSS4.0';
		$data['csstidy']['all_properties']['max-block-size'] = 'CSS4.0';
		$data['csstidy']['all_properties']['max-inline-size'] = 'CSS4.0';
		$data['csstidy']['all_properties']['inset'] = 'CSS4.0';
		$data['csstidy']['all_properties']['inset-block'] = 'CSS4.0';
		$data['csstidy']['all_properties']['inset-block-start'] = 'CSS4.0';
		$data['csstidy']['all_properties']['inset-block-end'] = 'CSS4.0';
		$data['csstidy']['all_properties']['inset-inline'] = 'CSS4.0';
		$data['csstidy']['all_properties']['inset-inline-start'] = 'CSS4.0';
		$data['csstidy']['all_properties']['inset-inline-end'] = 'CSS4.0';
		$data['csstidy']['all_properties']['margin-block'] = 'CSS4.0';
		$data['csstidy']['all_properties']['margin-block-start'] = 'CSS4.0';
		$data['csstidy']['all_properties']['margin-block-end'] = 'CSS4.0';
		$data['csstidy']['all_properties']['margin-inline'] = 'CSS4.0';
		$data['csstidy']['all_properties']['margin-inline-start'] = 'CSS4.0';
		$data['csstidy']['all_properties']['margin-inline-end'] = 'CSS4.0';
		$data['csstidy']['all_properties']['padding-block'] = 'CSS4.0';
		$data['csstidy']['all_properties']['padding-block-start'] = 'CSS4.0';
		$data['csstidy']['all_properties']['padding-block-end'] = 'CSS4.0';
		$data['csstidy']['all_properties']['padding-inline'] = 'CSS4.0';
		$data['csstidy']['all_properties']['padding-inline-start'] = 'CSS4.0';
		$data['csstidy']['all_properties']['padding-inline-end'] = 'CSS4.0';
		$data['csstidy']['all_properties']['border-block'] = 'CSS4.0';
		$data['csstidy']['all_properties']['border-block-start'] = 'CSS4.0';
		$data['csstidy']['all_properties']['border-block-end'] = 'CSS4.0';
		$data['csstidy']['all_properties']['border-block-width'] = 'CSS4.0';
		$data['csstidy']['all_properties']['border-block-style'] = 'CSS4.0';
		$data['csstidy']['all_properties']['border-block-color'] = 'CSS4.0';
		$data['csstidy']['all_properties']['border-inline'] = 'CSS4.0';
		$data['csstidy']['all_properties']['border-inline-start'] = 'CSS4.0';
		$data['csstidy']['all_properties']['border-inline-end'] = 'CSS4.0';
		$data['csstidy']['all_properties']['border-inline-width'] = 'CSS4.0';
		$data['csstidy']['all_properties']['border-inline-style'] = 'CSS4.0';
		$data['csstidy']['all_properties']['border-inline-color'] = 'CSS4.0';
		$data['csstidy']['all_properties']['scroll-margin'] = 'CSS4.0';
		$data['csstidy']['all_properties']['scroll-padding'] = 'CSS4.0';
		// css-overscroll / scroll-snap
		$data['csstidy']['all_properties']['overscroll-behavior'] = 'CSS4.0';
		$data['csstidy']['all_properties']['overscroll-behavior-x'] = 'CSS4.0';
		$data['csstidy']['all_properties']['overscroll-behavior-y'] = 'CSS4.0';
		// css-transforms-2: independent transform properties
		$data['csstidy']['all_properties']['rotate'] = 'CSS4.0';
		$data['csstidy']['all_properties']['scale'] = 'CSS4.0';
		$data['csstidy']['all_properties']['translate'] = 'CSS4.0';
		// css-contain-2 / content-visibility
		$data['csstidy']['all_properties']['contain-intrinsic-size'] = 'CSS4.0';
		$data['csstidy']['all_properties']['contain-intrinsic-width'] = 'CSS4.0';
		$data['csstidy']['all_properties']['contain-intrinsic-height'] = 'CSS4.0';
		$data['csstidy']['all_properties']['content-visibility'] = 'CSS4.0';
		// css-masking-1 (modern mask, mask shorthand already existed as a value)
		$data['csstidy']['all_properties']['mask'] = 'CSS4.0';
		$data['csstidy']['all_properties']['mask-image'] = 'CSS4.0';
		$data['csstidy']['all_properties']['mask-position'] = 'CSS4.0';
		$data['csstidy']['all_properties']['mask-size'] = 'CSS4.0';
		$data['csstidy']['all_properties']['mask-repeat'] = 'CSS4.0';
		$data['csstidy']['all_properties']['mask-origin'] = 'CSS4.0';
		$data['csstidy']['all_properties']['mask-clip'] = 'CSS4.0';
		$data['csstidy']['all_properties']['mask-composite'] = 'CSS4.0';
		$data['csstidy']['all_properties']['mask-mode'] = 'CSS4.0';
		// css-filter-2
		$data['csstidy']['all_properties']['backdrop-filter'] = 'CSS4.0';
		// css-ui-4
		$data['csstidy']['all_properties']['accent-color'] = 'CSS4.0';
		$data['csstidy']['all_properties']['caret-color'] = 'CSS4.0';
		$data['csstidy']['all_properties']['color-scheme'] = 'CSS4.0';
		$data['csstidy']['all_properties']['caret'] = 'CSS4.0';
		// css-scrollbars / gutter
		$data['csstidy']['all_properties']['scrollbar-gutter'] = 'CSS4.0';
		$data['csstidy']['all_properties']['scrollbar-width'] = 'CSS4.0';
		$data['csstidy']['all_properties']['scrollbar-color'] = 'CSS4.0';
		// css-color-5 / text / writing modes
		// (text-wrap, text-decoration-line/style, text-emphasis,
		//  text-underline-position already tagged CSS3.0 above — under the
		//  living-standard rule they stay valid at CSS4.0 with no re-tag)
		$data['csstidy']['all_properties']['color-adjust'] = 'CSS4.0';
		$data['csstidy']['all_properties']['print-color-adjust'] = 'CSS4.0';
		$data['csstidy']['all_properties']['text-orientation'] = 'CSS4.0';
		$data['csstidy']['all_properties']['text-wrap-style'] = 'CSS4.0';
		$data['csstidy']['all_properties']['text-wrap-mode'] = 'CSS4.0';
		$data['csstidy']['all_properties']['text-decoration-thickness'] = 'CSS4.0';
		$data['csstidy']['all_properties']['text-decoration-skip-ink'] = 'CSS4.0';
		$data['csstidy']['all_properties']['text-underline-offset'] = 'CSS4.0';
		$data['csstidy']['all_properties']['writing-mode'] = 'CSS4.0';
		$data['csstidy']['all_properties']['user-select'] = 'CSS4.0';
		// fonts
		$data['csstidy']['all_properties']['font-optical-sizing'] = 'CSS4.0';
		$data['csstidy']['all_properties']['font-palette'] = 'CSS4.0';
		$data['csstidy']['all_properties']['font-variation-settings'] = 'CSS4.0';
		$data['csstidy']['all_properties']['font-variant-emoji'] = 'CSS4.0';
		// @position-try descriptors (also used as position-try-fallbacks values)
		$data['csstidy']['all_properties']['position-try-fallbacks'] = 'CSS4.0';
		$data['csstidy']['all_properties']['position-try-order'] = 'CSS4.0';
		$data['csstidy']['all_properties']['position-visibility'] = 'CSS4.0';
		$data['csstidy']['all_properties']['position-anchor'] = 'CSS4.0';
		$data['csstidy']['all_properties']['position-area'] = 'CSS4.0';
		// css-anchors (anchor positioning)
		$data['csstidy']['all_properties']['anchor-name'] = 'CSS4.0';
		$data['csstidy']['all_properties']['anchor-scope'] = 'CSS4.0';
		// misc shipped
		$data['csstidy']['all_properties']['view-transition-name'] = 'CSS4.0';
		$data['csstidy']['all_properties']['transition-behavior'] = 'CSS4.0';
		$data['csstidy']['all_properties']['interactivity'] = 'CSS4.0';
		$data['csstidy']['all_properties']['field-sizing'] = 'CSS4.0';
		// longhands of the CSS4 two-value shorthands (issue #97 phase 3):
		// they must be known too, else discard_invalid_properties would eat
		// them before merge_2value_shorthands() can re-merge them.
		// (the old CSS3-era table missed the whole align/justify family;
		//  row-gap/column-gap already exist above)
		$data['csstidy']['all_properties']['align-content'] = 'CSS4.0';
		$data['csstidy']['all_properties']['align-items'] = 'CSS4.0';
		$data['csstidy']['all_properties']['align-self'] = 'CSS4.0';
		$data['csstidy']['all_properties']['justify-content'] = 'CSS4.0';
		$data['csstidy']['all_properties']['justify-items'] = 'CSS4.0';
		$data['csstidy']['all_properties']['justify-self'] = 'CSS4.0';
		$data['csstidy']['all_properties']['border-block-start-width'] = 'CSS4.0';
		$data['csstidy']['all_properties']['border-block-end-width'] = 'CSS4.0';
		$data['csstidy']['all_properties']['border-block-start-style'] = 'CSS4.0';
		$data['csstidy']['all_properties']['border-block-end-style'] = 'CSS4.0';
		$data['csstidy']['all_properties']['border-block-start-color'] = 'CSS4.0';
		$data['csstidy']['all_properties']['border-block-end-color'] = 'CSS4.0';
		$data['csstidy']['all_properties']['border-inline-start-width'] = 'CSS4.0';
		$data['csstidy']['all_properties']['border-inline-end-width'] = 'CSS4.0';
		$data['csstidy']['all_properties']['border-inline-start-style'] = 'CSS4.0';
		$data['csstidy']['all_properties']['border-inline-end-style'] = 'CSS4.0';
		$data['csstidy']['all_properties']['border-inline-start-color'] = 'CSS4.0';
		$data['csstidy']['all_properties']['border-inline-end-color'] = 'CSS4.0';


		/**
		 * An array containing all properties that can accept a quoted string as a value.
		 *
		 * @global array $data['csstidy']['quoted_string_properties']
		 */
		$data['csstidy']['quoted_string_properties'] = ['content', 'font-family', 'quotes', 'syntax'];

		/**
		 * Vendor prefixes accepted in property names (issue #78).
		 *
		 * A property starting with one of these prefixes is always
		 * considered valid: prefixed properties target vendor engines,
		 * often implementing (or extending) features far beyond the
		 * configured css_level (-ms-grid-column under CSS3.0), and
		 * some have no standardized core at all (-webkit-touch-callout).
		 * Deleting them as "invalid" breaks real CSS; a typo behind a
		 * real prefix is the accepted trade-off.
		 *
		 * @global array $data['csstidy']['vendor_prefixes']
		 * @see Cerdic\CssTidy\Parser::property_is_valid()
		 */
		$data['csstidy']['vendor_prefixes'] = ['-webkit-', '-moz-', '-ms-', '-o-', '-khtml-', '-epub-', '-wap-', '-atsc-', '-xv-'];

		/**
		 * An array containing all properties that can be defined multiple times without being overwritten.
		 *
		 * @global array $data['csstidy']['quoted_string_properties']
		 */
		$data['csstidy']['multiple_properties'] = ['background', 'background-image'];

		/**
		 * An array containing all predefined templates.
		 *
		 * @global array $data['csstidy']['predefined_templates']
		 * @version 1.0
		 * @see csstidy::load_template()
		 */
		$data['csstidy']['predefined_templates']['default'][0]  = '<span class="at">'; //string before @rule
		$data['csstidy']['predefined_templates']['default'][1]  = '</span> <span class="format">{</span>'."\n"; //bracket after @-rule
		$data['csstidy']['predefined_templates']['default'][2]  = '<span class="selector">'; //string before selector
		$data['csstidy']['predefined_templates']['default'][3]  = '</span> <span class="format">{</span>'."\n"; //bracket after selector
		$data['csstidy']['predefined_templates']['default'][4]  = '<span class="property">'; //string before property
		$data['csstidy']['predefined_templates']['default'][5]  = '</span><span class="value">'; //string after property+before value
		$data['csstidy']['predefined_templates']['default'][6]  = '</span><span class="format">;</span>'."\n"; //string after value
		$data['csstidy']['predefined_templates']['default'][7]  = '<span class="format">}</span>'; //closing bracket - selector
		$data['csstidy']['predefined_templates']['default'][8]  = "\n\n"; //space between blocks {...}
		$data['csstidy']['predefined_templates']['default'][9]  = "\n".'<span class="format">}</span>'. "\n\n"; //closing bracket @-rule
		$data['csstidy']['predefined_templates']['default'][10] = ''; //indent in @-rule
		$data['csstidy']['predefined_templates']['default'][11] = '<span class="comment">'; // before comment
		$data['csstidy']['predefined_templates']['default'][12] = '</span>'."\n"; // after comment
		$data['csstidy']['predefined_templates']['default'][13] = "\n"; // after each line @-rule

		$data['csstidy']['predefined_templates']['high_compression'][] = '<span class="at">';
		$data['csstidy']['predefined_templates']['high_compression'][] = '</span> <span class="format">{</span>'."\n";
		$data['csstidy']['predefined_templates']['high_compression'][] = '<span class="selector">';
		$data['csstidy']['predefined_templates']['high_compression'][] = '</span><span class="format">{</span>';
		$data['csstidy']['predefined_templates']['high_compression'][] = '<span class="property">';
		$data['csstidy']['predefined_templates']['high_compression'][] = '</span><span class="value">';
		$data['csstidy']['predefined_templates']['high_compression'][] = '</span><span class="format">;</span>';
		$data['csstidy']['predefined_templates']['high_compression'][] = '<span class="format">}</span>';
		$data['csstidy']['predefined_templates']['high_compression'][] = "\n";
		$data['csstidy']['predefined_templates']['high_compression'][] = "\n". '<span class="format">}'."\n".'</span>';
		$data['csstidy']['predefined_templates']['high_compression'][] = '';
		$data['csstidy']['predefined_templates']['high_compression'][] = '<span class="comment">'; // before comment
		$data['csstidy']['predefined_templates']['high_compression'][] = '</span>'."\n"; // after comment
		$data['csstidy']['predefined_templates']['high_compression'][] = "\n";

		$data['csstidy']['predefined_templates']['highest_compression'][] = '<span class="at">';
		$data['csstidy']['predefined_templates']['highest_compression'][] = '</span><span class="format">{</span>';
		$data['csstidy']['predefined_templates']['highest_compression'][] = '<span class="selector">';
		$data['csstidy']['predefined_templates']['highest_compression'][] = '</span><span class="format">{</span>';
		$data['csstidy']['predefined_templates']['highest_compression'][] = '<span class="property">';
		$data['csstidy']['predefined_templates']['highest_compression'][] = '</span><span class="value">';
		$data['csstidy']['predefined_templates']['highest_compression'][] = '</span><span class="format">;</span>';
		$data['csstidy']['predefined_templates']['highest_compression'][] = '<span class="format">}</span>';
		$data['csstidy']['predefined_templates']['highest_compression'][] = '';
		$data['csstidy']['predefined_templates']['highest_compression'][] = '<span class="format">}</span>';
		$data['csstidy']['predefined_templates']['highest_compression'][] = '';
		$data['csstidy']['predefined_templates']['highest_compression'][] = '<span class="comment">'; // before comment
		$data['csstidy']['predefined_templates']['highest_compression'][] = '</span>'; // after comment
		$data['csstidy']['predefined_templates']['highest_compression'][] = '';

		$data['csstidy']['predefined_templates']['low_compression'][] = '<span class="at">';
		$data['csstidy']['predefined_templates']['low_compression'][] = '</span> <span class="format">{</span>'."\n";
		$data['csstidy']['predefined_templates']['low_compression'][] = '<span class="selector">';
		$data['csstidy']['predefined_templates']['low_compression'][] = '</span>'."\n".'<span class="format">{</span>'."\n";
		$data['csstidy']['predefined_templates']['low_compression'][] = '	<span class="property">';
		$data['csstidy']['predefined_templates']['low_compression'][] = '</span><span class="value">';
		$data['csstidy']['predefined_templates']['low_compression'][] = '</span><span class="format">;</span>'."\n";
		$data['csstidy']['predefined_templates']['low_compression'][] = '<span class="format">}</span>';
		$data['csstidy']['predefined_templates']['low_compression'][] = "\n\n";
		$data['csstidy']['predefined_templates']['low_compression'][] = "\n".'<span class="format">}</span>'."\n\n";
		$data['csstidy']['predefined_templates']['low_compression'][] = '	';
		$data['csstidy']['predefined_templates']['low_compression'][] = '<span class="comment">'; // before comment
		$data['csstidy']['predefined_templates']['low_compression'][] = '</span>'."\n"; // after comment
		$data['csstidy']['predefined_templates']['low_compression'][] = "\n";

		return $data;
	}

	/**
	 * This class is not instantiable
	 */
	private function __construct() {
	}
}
