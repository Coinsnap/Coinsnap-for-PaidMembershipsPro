<?php
// Run: php tests/delete-webhook-test.php
// The real Coinsnap API answers a successful DELETE /stores/{id}/webhooks/{id} with 204 and no body.
// That is a success; a missing webhook (404) is still an error.
require __DIR__ . '/lib/api-stubs.php';

$fail = 0;
$check = function ($ok, $label) use (&$fail) { echo ($ok ? 'PASS ' : 'FAIL ') . $label . "\n"; if (!$ok) { $fail++; } };
$delete = function ($id) {
    try {
        (new \Coinsnap\Client\Webhook('https://app.coinsnap.io', 'key'))->deleteWebhook('store1', $id);
        return 'deleted';
    } catch (\Throwable $e) {
        return 'exception ' . $e->getCode();
    }
};

$GLOBALS['t_webhooks'] = ['3' => ['id' => '3', 'enabled' => 1, 'url' => 'https://shop.test/index.php?pmp-listener=coinsnap', 'events' => ['New']]];
$check($delete('3') === 'deleted' && $GLOBALS['t_webhooks'] === [], 'answer 204: the webhook counts as deleted');
$check($delete('3') === 'exception 404', 'answer 404: still an error');

echo $fail ? "FAILED: $fail\n" : "ALL PASS\n";
exit($fail ? 1 : 0);
