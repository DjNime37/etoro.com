<?php
declare(strict_types=1);
require_once __DIR__ . '/../src/Support/Clock.php';
require_once __DIR__ . '/../src/Security/RedactionService.php';
$clock = new Demo\Support\Clock();
$redactor = new Demo\Security\RedactionService();
if (!$clock->isDemoOnly()) { throw new RuntimeException('Demo mode must remain enabled.'); }
$result = $redactor->operation01(['label' => 'synthetic fixture']);
if (($result['is_synthetic'] ?? false) !== true) { throw new RuntimeException('Expected synthetic result.'); }
echo "Demo checks passed.\n";
