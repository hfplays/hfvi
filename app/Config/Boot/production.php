<?php

error_reporting(E_ALL & ~E_DEPRECATED);
ini_set('display_errors', '0');

if (! defined('CI_DEBUG')) {
    define('CI_DEBUG', false);
}
