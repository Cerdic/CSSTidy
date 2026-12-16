<?php

/**
 * CSSTidy - Various CSS Data (legacy entry point)
 *
 * @deprecated since 3.0.0 — the data now lives in \Cerdic\CssTidy\Data.
 * This file restores the historical behaviour: it populates the `$data`
 * variable with the CSS reference data, in the legacy
 * `$data['csstidy'][...]` structure.
 *
 * @package csstidy
 * @version 3.0.0
 * @see \Cerdic\CssTidy\Data
 */
require_once __DIR__ . '/compat.php';

$data = \Cerdic\CssTidy\Data::load();
