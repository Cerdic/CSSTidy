<?php

namespace Cerdic\CssTidy\Test;

use Cerdic\CssTidy\Parser;

/**
 * Unit tests for the CSS level ladder and the property whitelist
 * introduced in Phase 2 (issue #97): level normalisation, ordering,
 * the living-standard inheritance rule, and the spec-history strictness
 * for levels in the middle of the ladder.
 *
 * @covers \Cerdic\CssTidy\Parser
 */
class CssLevelTest extends TestCase {

	public static function dataNormalizeCssLevel() {
		return [
			'bare major number' => ['CSS1', 'CSS1.0'],
			'full form' => ['CSS2.1', 'CSS2.1'],
			'lower case input' => ['css4.0', 'CSS4.0'],
			'surrounding spaces' => ["  CSS3.0\t", 'CSS3.0'],
			'CSS1 without .0 uppercase' => ['CSS1', 'CSS1.0'],
			'already normalised CSS3' => ['CSS3', 'CSS3.0'],
		];
	}

	/**
	 * @dataProvider dataNormalizeCssLevel
	 */
	public function testNormalizeCssLevel($input, $expected) {
		$parser = new Parser();
		$this->assertSame($expected, $parser->normalize_css_level($input));
	}

	public function testCssLevelRankIsOrdered() {
		$parser = new Parser();
		$this->assertLessThan($parser->css_level_rank('CSS2.0'), $parser->css_level_rank('CSS1.0'));
		$this->assertLessThan($parser->css_level_rank('CSS2.1'), $parser->css_level_rank('CSS2.0'));
		$this->assertLessThan($parser->css_level_rank('CSS3.0'), $parser->css_level_rank('CSS2.1'));
		$this->assertLessThan($parser->css_level_rank('CSS4.0'), $parser->css_level_rank('CSS3.0'));
	}

	public function testCssLevelRankNormalizesAndIsPermissive() {
		$parser = new Parser();
		// the legacy 'CSS1' spelling resolves like CSS1.0
		$this->assertSame($parser->css_level_rank('CSS1.0'), $parser->css_level_rank('CSS1'));
		// an unknown level must never wipe a stylesheet: highest rank
		$this->assertSame($parser->css_level_rank('CSS4.0'), $parser->css_level_rank('CSS9.9'));
	}

	public static function dataPropertyValidity() {
		return [
			// CSS1-era property stays valid all the way up
			'color at CSS1' => ['color', 'CSS1', true],
			'color at CSS4' => ['color', 'CSS4.0', true],
			// CSS2 introduction is not valid at CSS1
			'position at CSS1' => ['position', 'CSS1.0', false],
			'position at CSS2.0' => ['position', 'CSS2.0', true],
			// property absent from the table is always invalid
			'totally-made-up at CSS4' => ['not-a-css-property', 'CSS4.0', false],
			// CSS4-only whitelisted property is gated by the level
			'inset at CSS3.0' => ['inset', 'CSS3.0', false],
			'inset at CSS4.0' => ['inset', 'CSS4.0', true],
			'grid at CSS3.0' => ['grid', 'CSS3.0', false],
			'grid at CSS4.0' => ['grid', 'CSS4.0', true],
			// custom properties are known from CSS3 onward (pre-existing
			// behaviour since v2, kept: at CSS1/2 they only warn / are
			// discarded when discard_invalid_properties is on)
			'custom prop at CSS1' => ['--foo', 'CSS1.0', false],
			'custom prop at CSS2.1' => ['--foo', 'CSS2.1', false],
			'custom prop at CSS3' => ['--foo', 'CSS3.0', true],
			'custom prop at CSS4' => ['--foo', 'CSS4.0', true],
			// vendor prefixed properties are valid by definition since #78
			'webkit prefixed at CSS4' => ['-webkit-foo', 'CSS4.0', true],
			'webkit prefixed at CSS3' => ['-webkit-transition', 'CSS3.0', true],
			'ms prefixed at CSS3' => ['-ms-grid-column', 'CSS3.0', true],
			'unknown prefix at CSS4' => ['-totally-unknown-x-property', 'CSS4.0', false],
		];
	}

	/**
	 * @dataProvider dataPropertyValidity
	 */
	public function testPropertyIsValid($property, $level, $expected) {
		$parser = new Parser();
		$parser->set_cfg('css_level', $level);
		$this->assertSame($expected, $parser->property_is_valid($property));
	}

	public function testDiscardInvalidRespectsCss4Level() {
		$css = '.a { color: red; inset: 0; }';

		$strict = new Parser();
		$strict->set_cfg(['css_level' => 'CSS3.0', 'discard_invalid_properties' => true]);
		$strict->parse($css);
		$this->assertStringNotContainsString('inset', $strict->print->plain());

		$modern = new Parser();
		$modern->set_cfg(['css_level' => 'CSS4.0', 'discard_invalid_properties' => true]);
		$modern->parse($css);
		$this->assertStringContainsString('inset:0', $modern->print->plain());
	}

	public function testPropertyVendorPrefix() {
		$parser = new Parser();
		$this->assertSame('-webkit-', $parser->property_vendor_prefix('-webkit-box-shadow'));
		$this->assertSame('-moz-', $parser->property_vendor_prefix(' -moz-hyphens '));
		// custom properties start with a dash but are not vendor prefixes
		$this->assertFalse($parser->property_vendor_prefix('--ms-var'));
		$this->assertFalse($parser->property_vendor_prefix('-x-something'));
		$this->assertFalse($parser->property_vendor_prefix('color'));
		$this->assertFalse($parser->property_vendor_prefix('*zoom'));
	}

	public function testCss4LevelDoesNotChangeCss3Output() {
		$css = file_get_contents(__DIR__ . '/Fixtures/css4/inset-from-longhands.css');

		$css3 = new Parser();
		$css3->set_cfg('css_level', 'CSS3.0');
		$css3->parse($css);

		$css4 = new Parser();
		$css4->set_cfg('css_level', 'CSS4.0');
		$css4->parse($css);

		// raising the level must not, by itself, alter the minified result
		$this->assertSame($css3->print->plain(), $css4->print->plain());
	}
}
