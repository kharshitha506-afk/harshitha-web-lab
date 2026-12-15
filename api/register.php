<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function rejectRequest($message, $status = 422) {
    http_response_code($status);
    echo json_encode(['error' => $message]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    rejectRequest('Please submit the registration form.', 405);
}

function field($key, $limit, $choices = []) {
    $raw = $_POST[$key] ?? '';
    $value = is_string($raw) ? trim($raw) : '';
    if (!preg_match('/\S/u', $value) || preg_match_all('/./us', $value) > $limit ||
        ($choices && !in_array($value, $choices, true))) {
        rejectRequest("Please check the $key field.");
    }
    return $value;
}

$email = field('email', 150);
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    rejectRequest('Enter a valid email address.');
}

echo json_encode([
    'Full name' => field('name', 80),
    'Email' => $email,
    'College' => field('college', 120),
    'Year of study' => field('year', 20, ['First year', 'Second year', 'Third year', 'Fourth year']),
    'Workshop' => field('workshop', 30, ['Web development', 'Python programming', 'Generative AI']),
    'Attendance' => field('mode', 12, ['Online', 'In person'])
]);
