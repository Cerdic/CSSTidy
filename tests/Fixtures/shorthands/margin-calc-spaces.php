<?php

return [
	'test' => 'margin/padding with two space-separated calc() values (issue #106)',
	// Fixed in #106: dissolve_4value_shorthands() no longer splits values
	// with a paren-naive explode(' ') and refuses to dissolve non-TRBL
	// shapes, so both calc() functions are kept intact.
	'settings' => [
		'css_level' => 'CSS4.0',
	],
];
