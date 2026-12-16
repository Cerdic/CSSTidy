<?php

return [
	'test' => 'CSS4: scope-block',
	// BROKEN baseline: the whole block is currently dropped (parse returns false).
	// Flipped by the phase-1 unknown-at-rule fix — see issue #97.
	'expectedReturnValue' => false,
	'settings' => [
	],
];
