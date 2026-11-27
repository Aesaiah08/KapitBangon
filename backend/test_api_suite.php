<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

echo "=== RUNNING API SUITE ===" . PHP_EOL;

function testRequest($app, $method, $uri, $params = [], $headers = []) {
    $req = Illuminate\Http\Request::create($uri, $method, $params);
    $req->headers->set('Accept', 'application/json');
    foreach ($headers as $k => $v) {
        $req->headers->set($k, $v);
    }
    return $app->handle($req);
}

$tests = [];

// 1. Health
$res = testRequest($app, 'GET', '/api/health');
$tests['GET /api/health'] = ($res->getStatusCode() === 200 && str_contains($res->getContent(), 'stripeConfigured'));

// 2. Settings
$res = testRequest($app, 'GET', '/api/settings');
$tests['GET /api/settings'] = ($res->getStatusCode() === 200 && str_contains($res->getContent(), 'KapItBangon'));

// 3. Pages
$res = testRequest($app, 'GET', '/api/pages');
$tests['GET /api/pages'] = ($res->getStatusCode() === 200 && str_contains($res->getContent(), 'our-mission'));

$res = testRequest($app, 'GET', '/api/pages/our-mission');
$tests['GET /api/pages/{slug}'] = ($res->getStatusCode() === 200 && str_contains($res->getContent(), 'People First'));

// 4. News
$res = testRequest($app, 'GET', '/api/news');
$tests['GET /api/news'] = ($res->getStatusCode() === 200 && str_contains($res->getContent(), 'Barangay Relief'));

$res = testRequest($app, 'GET', '/api/news/kapitbangon-launches-barangay-relief-hub');
$tests['GET /api/news/{slug}'] = ($res->getStatusCode() === 200);

// 5. Events
$res = testRequest($app, 'GET', '/api/events');
$tests['GET /api/events'] = ($res->getStatusCode() === 200 && str_contains($res->getContent(), 'Bayanihan Relief Packing'));

// 6. Programs
$res = testRequest($app, 'GET', '/api/programs');
$tests['GET /api/programs'] = ($res->getStatusCode() === 200 && str_contains($res->getContent(), 'Agapay'));

// 7. Gallery
$res = testRequest($app, 'GET', '/api/gallery');
$tests['GET /api/gallery'] = ($res->getStatusCode() === 200 && str_contains($res->getContent(), 'Relief Packing Drive'));

// 8. Auth Fail
$res = testRequest($app, 'POST', '/api/login', ['email' => 'admin@kapitbangon.org', 'password' => 'wrongpass']);
$tests['POST /api/login (invalid)'] = ($res->getStatusCode() === 401);

// 9. Auth Success
$res = testRequest($app, 'POST', '/api/login', ['email' => 'admin@kapitbangon.org', 'password' => 'KapItAdmin!2026']);
$authData = json_decode($res->getContent(), true);
$token = $authData['token'] ?? null;
$tests['POST /api/login (success)'] = ($res->getStatusCode() === 200 && !empty($token));

// 10. Protected Dashboard
$res = testRequest($app, 'GET', '/api/admin/dashboard', [], ['Authorization' => 'Bearer ' . $token]);
$tests['GET /api/admin/dashboard (auth)'] = ($res->getStatusCode() === 200 && str_contains($res->getContent(), 'published_pages'));

// 11. Protected News Create
$res = testRequest($app, 'POST', '/api/news', [
    'title' => 'Automated Integration Test Article',
    'content' => '<p>Test content generated via automated validation.</p>',
    'status' => 'published',
], ['Authorization' => 'Bearer ' . $token]);
$createdNews = json_decode($res->getContent(), true);
$newsId = $createdNews['data']['id'] ?? null;
$tests['POST /api/news (auth create)'] = ($res->getStatusCode() === 201 && !empty($newsId));

// 12. Public Check: Verify newly created article appears on public GET
if ($newsId) {
    $res = testRequest($app, 'GET', '/api/news');
    $tests['GET /api/news (dynamic update visible)'] = str_contains($res->getContent(), 'Automated Integration Test Article');

    // Clean up
    testRequest($app, 'DELETE', '/api/news/' . $newsId, [], ['Authorization' => 'Bearer ' . $token]);
}

$passed = 0;
$total = count($tests);
foreach ($tests as $name => $ok) {
    echo sprintf("[%s] %s\n", $ok ? 'PASS' : 'FAIL', $name);
    if ($ok) $passed++;
}

echo "\nSummary: {$passed}/{$total} tests passed.\n";
exit($passed === $total ? 0 : 1);
