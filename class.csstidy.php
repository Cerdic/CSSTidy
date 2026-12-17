<?php

/**
 * CSSTidy - CSS Parser class (legacy entry point)
 *
 * @deprecated since 3.0.0 — the class now lives in \Cerdic\CssTidy\Parser.
 * This file only loads the backward-compatibility layer, so that code doing
 * `require 'class.csstidy.php'` keeps working.
 *
 * @package csstidy
 * @version 3.1.0
 * @see compat.php
 */
require_once __DIR__ . '/compat.php';