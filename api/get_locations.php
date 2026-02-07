<?php
header('Content-Type: application/json');

$locationsPath = __DIR__ . '/locations.csv';
$galleryPath = __DIR__ . '/location_gallery.csv';

function respondWithError(string $message, int $statusCode = 500)
{
    http_response_code($statusCode);
    echo json_encode(['error' => $message]);
    exit;
}

if (!file_exists($locationsPath)) {
    respondWithError('Locations data not found', 404);
}

if (!file_exists($galleryPath)) {
    respondWithError('Location gallery data not found', 404);
}

$locations = [];
$locationIds = [];

$handle = fopen($locationsPath, 'r');
$headers = fgetcsv($handle);
if ($headers === false) {
    respondWithError('Locations file is empty or invalid');
}

while (($row = fgetcsv($handle)) !== false) {
    if (count($row) !== count($headers)) {
        continue;
    }

    $location = array_combine($headers, $row);
    $locationId = isset($location['id']) ? (int)$location['id'] : null;
    if ($locationId === null) {
        continue;
    }

    $location['gallery'] = [];
    $locations[$locationId] = $location;
    $locationIds[] = $locationId;
}

fclose($handle);

$galleryHandle = fopen($galleryPath, 'r');
$galleryHeaders = fgetcsv($galleryHandle);
if ($galleryHeaders === false) {
    respondWithError('Gallery file is empty or invalid');
}

while (($row = fgetcsv($galleryHandle)) !== false) {
    if (count($row) !== count($galleryHeaders)) {
        continue;
    }

    $galleryItem = array_combine($galleryHeaders, $row);
    $locationId = isset($galleryItem['location_id']) ? (int)$galleryItem['location_id'] : null;
    $imageUrl = $galleryItem['image_url'] ?? '';

    if ($locationId === null || $imageUrl === '' || !isset($locations[$locationId])) {
        continue;
    }

    $locations[$locationId]['gallery'][] = $imageUrl;
}

fclose($galleryHandle);

$response = array_values($locations);
echo json_encode($response);
?>