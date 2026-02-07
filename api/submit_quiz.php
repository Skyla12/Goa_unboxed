<?php
// api/submit_quiz.php
header('Content-Type: application/json; charset=utf-8');

function respond(array $payload, int $statusCode = 200): void
{
    http_response_code($statusCode);
    echo json_encode($payload);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(['error' => 'Method not allowed'], 405);
}

$body = json_decode(file_get_contents('php://input'), true);
if (!is_array($body)) {
    respond(['error' => 'Invalid payload'], 400);
}

$answers = $body['answers'] ?? [];
if (!is_array($answers)) {
    respond(['error' => 'Invalid answers format'], 400);
}

$optionsPath = __DIR__ . '/quiz_options.csv';
if (!file_exists($optionsPath)) {
    respond(['error' => 'Quiz options data not found'], 404);
}

$handle = fopen($optionsPath, 'r');
if ($handle === false) {
    respond(['error' => 'Unable to read quiz options data'], 500);
}

$headers = fgetcsv($handle);
if ($headers === false) {
    fclose($handle);
    respond(['error' => 'Quiz options file is empty or invalid'], 500);
}

$correctMap = [];
while (($row = fgetcsv($handle)) !== false) {
    if (count($row) !== count($headers)) {
        continue;
    }
    $option = array_combine($headers, $row);
    $questionId = isset($option['question_id']) ? (int)$option['question_id'] : null;
    $optionId = isset($option['id']) ? (int)$option['id'] : null;
    $isCorrect = isset($option['is_correct']) && ((int)$option['is_correct']) === 1;

    if ($questionId !== null && $optionId !== null && $isCorrect) {
        $correctMap[$questionId] = $optionId;
    }
}
fclose($handle);

$results = [];
$score = 0;

foreach ($answers as $questionId => $answerId) {
    $qid = (int)$questionId;
    $aid = is_numeric($answerId) ? (int)$answerId : 0;
    $correctId = $correctMap[$qid] ?? null;
    $isCorrect = $correctId !== null && $aid === $correctId;

    if ($isCorrect) {
        $score++;
    }

    $results[$qid] = [
        'correct_answer' => $correctId,
        'user_answer' => $aid > 0 ? $aid : null,
        'is_correct' => $isCorrect
    ];
}

$total = isset($body['total']) && is_numeric($body['total'])
    ? (int)$body['total']
    : count($results);

if ($total < count($results)) {
    $total = count($results);
}

$percentage = $total > 0 ? (int)round(($score / $total) * 100) : 0;

if ($percentage >= 80) {
    $message = 'Great job! You really know your Konkani.';
} elseif ($percentage >= 60) {
    $message = 'Nice work! Keep practicing to improve.';
} elseif ($percentage > 0) {
    $message = 'Good try! Review the explanations and try again.';
} else {
    $message = 'No answers submitted yet. Give it a try!';
}

respond([
    'score' => $score,
    'total' => $total,
    'percentage' => $percentage,
    'results' => $results,
    'message' => $message
]);
