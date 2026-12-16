<?php

namespace Cerdic\CssTidy\Test;

use Cerdic\CssTidy\Data;
use Cerdic\CssTidy\Optimiser;
use Cerdic\CssTidy\Parser;
use Cerdic\CssTidy\Printer;
use Cerdic\CssTidy\Token;

/**
 * Backward compatibility of the legacy (v2) API:
 * global constants, legacy class names and direct (non-composer) includes
 *
 * @covers \Cerdic\CssTidy\Parser
 * @covers \Cerdic\CssTidy\Printer
 * @covers \Cerdic\CssTidy\Optimiser
 * @covers \Cerdic\CssTidy\Token
 * @covers \Cerdic\CssTidy\Data
 */
class CompatTest extends TestCase {

	public static function dataLegacyConstants() {
		return [
			'AT_START' => ['AT_START', Token::AT_START],
			'AT_END' => ['AT_END', Token::AT_END],
			'SEL_START' => ['SEL_START', Token::SEL_START],
			'SEL_END' => ['SEL_END', Token::SEL_END],
			'PROPERTY' => ['PROPERTY', Token::PROPERTY],
			'VALUE' => ['VALUE', Token::VALUE],
			'COMMENT' => ['COMMENT', Token::COMMENT],
			'IMPORTANT_COMMENT' => ['IMPORTANT_COMMENT', Token::IMPORTANT_COMMENT],
			'DEFAULT_AT' => ['DEFAULT_AT', Token::DEFAULT_AT],
		];
	}

	/**
	 * @dataProvider dataLegacyConstants
	 */
	public function testLegacyConstants($name, $value) {
		$this->assertTrue(defined($name));
		$this->assertSame($value, constant($name));
	}

	public function testLegacyClassNamesAreAliases() {
		$this->assertInstanceOf(Parser::class, new \csstidy());
		$parser = new \csstidy();
		$this->assertInstanceOf(Printer::class, new \csstidy_print($parser));
		$this->assertInstanceOf(Optimiser::class, new \csstidy_optimise($parser));
		$this->assertSame('Cerdic\CssTidy\Parser', (new \ReflectionClass('csstidy'))->getName());
		$this->assertSame('Cerdic\CssTidy\Printer', (new \ReflectionClass('csstidy_print'))->getName());
		$this->assertSame('Cerdic\CssTidy\Optimiser', (new \ReflectionClass('csstidy_optimise'))->getName());
	}

	public function testLegacyWorkflow() {
		$csstidy = new \csstidy();
		$csstidy->set_cfg('optimise_shorthands', 2);
		$csstidy->parse('a{color:#ff0000;margin:1px 1px 1px 1px}');

		$this->assertStringContainsString('color:red', $csstidy->print->plain());
		$this->assertStringContainsString('margin:1px', $csstidy->print->plain());
		$this->assertArrayHasKey(41, $csstidy->css);
	}

	public function testLegacyDataIncPopulatesGlobalData() {
		$data = array();
		include dirname(__DIR__) . '/data.inc.php';

		$this->assertArrayHasKey('csstidy', $data);
		$this->assertSame(Data::load(), $data);
	}

	/**
	 * The legacy wrappers must work without composer autoloading,
	 * as done by consumers that just `require 'class.csstidy.php'`
	 */
	public function testDirectIncludeWithoutComposer() {
		$root = dirname(__DIR__);
		$code = 'require ' . var_export($root . '/class.csstidy.php', true) . ';'
			. '$p = new csstidy();'
			. '$p->parse("a{color:red}");'
			. 'echo $p->print->plain(),' . "'|', AT_START, '|', DEFAULT_AT;";

		$output = shell_exec(escapeshellarg(PHP_BINARY) . ' -r ' . escapeshellarg($code));

		$this->assertStringContainsString('a {', (string)$output);
		$this->assertStringEndsWith('|1|41', trim((string)$output));
	}
}
