<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Cache-Control: no-store, no-cache');

// Data file — same folder as counter.php
define('DATA_FILE', __DIR__ . '/visit_data.json');

// Load existing data
function loadData() {
    if (!file_exists(DATA_FILE)) {
        return ['total' => 0, 'days' => []];
    }
    $json = file_get_contents(DATA_FILE);
    $data = json_decode($json, true);
    return $data ?: ['total' => 0, 'days' => []];
}

// Save data
function saveData($data) {
    file_put_contents(DATA_FILE, json_encode($data), LOCK_EX);
}

$action = $_GET['action'] ?? 'hit';
$today  = date('Ymd'); // e.g. 20260318

$data = loadData();

if ($action === 'hit') {
    // Increment total
    $data['total'] = ($data['total'] ?? 0) + 1;
    // Increment today
    $data['days'][$today] = ($data['days'][$today] ?? 0) + 1;
    // Keep only last 90 days to avoid bloat
    if (count($data['days']) > 90) {
        $keys = array_keys($data['days']);
        sort($keys);
        $remove = array_slice($keys, 0, count($keys) - 90);
        foreach ($remove as $k) unset($data['days'][$k]);
    }
    saveData($data);
    echo json_encode([
        'total'   => $data['total'],
        'today'   => $data['days'][$today],
        'date'    => $today,
        'status'  => 'ok'
    ]);

} elseif ($action === 'get') {
    echo json_encode([
        'total'  => $data['total'] ?? 0,
        'today'  => $data['days'][$today] ?? 0,
        'date'   => $today,
        'status' => 'ok'
    ]);

} elseif ($action === 'history') {
    // Return last 7 days for dashboard
    $days = $data['days'] ?? [];
    krsort($days);
    $last7 = array_slice($days, 0, 7, true);
    echo json_encode([
        'history' => $last7,
        'total'   => $data['total'] ?? 0,
        'status'  => 'ok'
    ]);

} else {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'msg' => 'unknown action']);
}
?>