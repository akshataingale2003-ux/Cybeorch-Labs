<?php
/**
 * CLI bootstrap check for the blockchain module (dev only).
 * Usage: php scripts/blockchain-bootstrap-verify.php
 */
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/config.php';
require_once dirname(__DIR__) . '/includes/db.php';
require_once dirname(__DIR__) . '/includes/helpers.php';
require_once dirname(__DIR__) . '/includes/blockchain-services.php';
require_once dirname(__DIR__) . '/includes/blockchain-enquiries.php';

$checks = [
    'db_function'        => function_exists('db'),
    'page_content_fn'    => function_exists('getBlockchainPageContent'),
    'service_cards_fn'   => function_exists('publicFetchBlockchainServiceCards'),
    'enquiry_insert_fn'  => function_exists('insertBlockchainProjectEnquiry'),
    'project_types_fn'   => function_exists('publicBlockchainProjectTypeOptions'),
];

foreach ($checks as $name => $ok) {
    echo $name . '=' . ($ok ? 'ok' : 'missing') . PHP_EOL;
}

try {
    $page = getBlockchainPageContent();
    $services = publicFetchBlockchainServiceCards();
    $types = publicBlockchainProjectTypeOptions();
    echo 'db_query_page=' . (is_array($page) ? 'ok' : 'fail') . PHP_EOL;
    echo 'db_query_services=' . count($services) . PHP_EOL;
    echo 'db_query_types=' . count($types) . PHP_EOL;
    echo 'bootstrap=pass' . PHP_EOL;
} catch (Throwable $e) {
    echo 'bootstrap=fail' . PHP_EOL;
    echo 'error=' . $e->getMessage() . PHP_EOL;
    exit(1);
}
