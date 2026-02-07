<?php
// api/get_quiz.php

// 1. Set the header to tell the client they are receiving JSON
header('Content-Type: application/json; charset=utf-8');

$questionsPath = __DIR__ . '/quize_questions.csv';
$optionsPath = __DIR__ . '/quiz_options.csv';

function respondWithError(string $message, int $statusCode = 500)
{
    http_response_code($statusCode);
    echo json_encode(['error' => $message]);
    exit;
}

if (!file_exists($questionsPath)) {
    respondWithError('Quiz questions data not found', 404);
}

if (!file_exists($optionsPath)) {
    respondWithError('Quiz options data not found', 404);
}

$optionsMap = [];
$optionsHandle = fopen($optionsPath, 'r');
$optionsHeaders = fgetcsv($optionsHandle);
if ($optionsHeaders === false) {
    respondWithError('Quiz options file is empty or invalid');
}

while (($row = fgetcsv($optionsHandle)) !== false) {
    if (count($row) !== count($optionsHeaders)) {
        continue;
    }

    $option = array_combine($optionsHeaders, $row);
    $questionId = isset($option['question_id']) ? (int)$option['question_id'] : null;
    if ($questionId === null) {
        continue;
    }

    $optionsMap[$questionId][] = [
        'id' => isset($option['id']) ? (int)$option['id'] : null,
        'question_id' => $questionId,
        'option_text' => $option['option_text'] ?? '',
        'is_correct' => isset($option['is_correct']) && ((int)$option['is_correct']) === 1
    ];
}

fclose($optionsHandle);

$questions = [];
$questionsHandle = fopen($questionsPath, 'r');
$questionsHeaders = fgetcsv($questionsHandle);
if ($questionsHeaders === false) {
    respondWithError('Quiz questions file is empty or invalid');
}

while (($row = fgetcsv($questionsHandle)) !== false) {
    if (count($row) !== count($questionsHeaders)) {
        continue;
    }

    $question = array_combine($questionsHeaders, $row);
    $questionId = isset($question['id']) ? (int)$question['id'] : null;
    if ($questionId === null) {
        continue;
    }

    $question['options'] = $optionsMap[$questionId] ?? [];
    $questions[] = $question;
}

fclose($questionsHandle);

shuffle($questions);
$questions = array_slice($questions, 0, min(10, count($questions)));

echo json_encode($questions);

?>