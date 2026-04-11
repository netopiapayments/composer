<?php

declare(strict_types=1);

/**
 * NETOPIA Payments addon initialization.
 *
 * @package NetopiaPayments
 * @author  NETOPIA Payments
 */

if (!defined('BOOTSTRAP')) {
    die('Access denied');
}

// Register the stand-alone PSR-4 autoloader so the addon works in a stock
// CS-Cart installation without requiring Composer. Safe to co-exist with
// Composer's autoloader — whichever resolves the class first wins.
require_once __DIR__ . '/autoload.php';

fn_register_hooks(
    'update_payment_post'
);
