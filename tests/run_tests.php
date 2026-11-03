<?php
/**
 * Master Automated Test Runner (CLI)
 * COVID-19 Information Portal
 * LP-IV: Software Testing and Quality Assurance (STQA)
 *
 * Usage:
 *   php tests/run_tests.php
 */

define('IN_TEST_RUNNER', true);

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/RegexValidatorTest.php';
require_once __DIR__ . '/SecurityTest.php';
require_once __DIR__ . '/IntegrationTest.php';

$startTime = microtime(true);

echo "============================================================\n";
echo " COVID-19 Information Portal - STQA Automated Test Suite   \n";
echo " Course: LP-IV (Software Testing & Quality Assurance)      \n";
echo " Execution Timestamp: " . date('Y-m-d H:i:s T') . "\n";
echo " PHP Version: " . PHP_VERSION . " (" . PHP_OS . ")\n";
echo "============================================================\n";

$totalAssertions = 0;
$totalPassed = 0;
$totalFailed = 0;
$allFailures = [];

// 1. Run Regex Validator Unit Tests
$regexTester = new RegexValidatorTest();
$regexResults = $regexTester->run();
$totalAssertions += $regexResults['assertions'];
$totalPassed += $regexResults['passed'];
$totalFailed += $regexResults['failed'];
$allFailures = array_merge($allFailures, $regexResults['failures']);

// 2. Run Security Controls Unit Tests
$secTester = new SecurityTest();
$secResults = $secTester->run();
$totalAssertions += $secResults['assertions'];
$totalPassed += $secResults['passed'];
$totalFailed += $secResults['failed'];
$allFailures = array_merge($allFailures, $secResults['failures']);

// 3. Run End-to-End Database & Auth Integration Tests
$integrationTester = new IntegrationTest();
$integrationResults = $integrationTester->run();
$totalAssertions += $integrationResults['assertions'];
$totalPassed += $integrationResults['passed'];
$totalFailed += $integrationResults['failed'];
$allFailures = array_merge($allFailures, $integrationResults['failures']);

// 4. Optional Database Connection Diagnostic Check
echo "\n=== Database Connectivity Diagnostic ===\n";
$dbCheck = Database::testConnection();
if ($dbCheck['status']) {
    echo "  [PASS] Database Connection: " . $dbCheck['message'] . "\n";
    $totalAssertions++;
    $totalPassed++;
} else {
    echo "  [INFO] Database Connection: " . $dbCheck['message'] . "\n";
    echo "         (Note: To test live database queries, import database/covid_portal.sql into XAMPP MySQL)\n";
}

$elapsedTime = round((microtime(true) - $startTime) * 1000, 2);

// Summary Report
echo "\n============================================================\n";
echo "                   TEST EXECUTION SUMMARY                   \n";
echo "============================================================\n";
echo " Total Assertions Checked : {$totalAssertions}\n";
echo " Total Passed Assertions  : {$totalPassed}\n";
echo " Total Failed Assertions  : {$totalFailed}\n";
echo " Total Execution Duration : {$elapsedTime} ms\n";

if ($totalFailed === 0) {
    echo "\n ✓ OVERALL RESULT: ALL AUTOMATED TESTS PASSED (100% SUCCESS)\n";
    echo "============================================================\n\n";
    exit(0);
} else {
    echo "\n ✕ OVERALL RESULT: {$totalFailed} TESTS FAILED\n";
    echo " Failures list:\n";
    foreach ($allFailures as $fail) {
        echo "   - {$fail}\n";
    }
    echo "============================================================\n\n";
    exit(1);
}
