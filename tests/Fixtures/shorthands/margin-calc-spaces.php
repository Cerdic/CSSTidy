<?php

return [
	'test' => 'margin/padding with two space-separated calc() values (issue #106)',
	// BROKEN baseline: dissolve_4value_shorthands() splits the value with a
	// naive explode(' ') (paren-insensitive), 6 parts fall into the
	// "single value" else-branch, all 4 sides = the first truncated chunk,
	// and postparse re-merge emits `padding:calc(var(--x)` — data loss.
	// Present since <= v2.2.0. The fix commit for
	// https://github.com/Cerdic/CSSTidy/issues/106 flips this file to the
	// correct output (both calc values preserved intact).
	'settings' => [
		'css_level' => 'CSS4.0',
	],
];
