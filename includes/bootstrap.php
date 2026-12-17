<?php
/*
 * Loaded at the top of every page. Sets up settings and helpers.
 */
define('SITE_ROOT', dirname(__DIR__));
date_default_timezone_set('Europe/London');

require SITE_ROOT . '/includes/config.php';
require SITE_ROOT . '/includes/functions.php';
