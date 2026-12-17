<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

function respond(int $statusCode, array $payload): void {
    http_response_code($statusCode);
    echo json_encode($payload);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    respond(405, ['success' => false, 'message' => 'Method not allowed.']);
}

$heightInput = $_POST['height'] ?? null;
$weightInput = $_POST['weight'] ?? null;

if (!is_numeric($heightInput) || !is_numeric($weightInput)) {
    respond(400, ['success' => false, 'message' => 'Height and weight must be numeric values.']);
}

$height = (float) $heightInput;
$weight = (float) $weightInput;

if (!is_finite($height) || !is_finite($weight) || $height <= 0 || $weight <= 0 || $height > 300 || $weight > 1000) {
    respond(400, ['success' => false, 'message' => 'Enter a realistic height (up to 300 cm) and weight (up to 1000 kg).']);
}

$bmi = $weight / (($height / 100) ** 2);
if (!is_finite($bmi)) {
    respond(400, ['success' => false, 'message' => 'Unable to calculate BMI from these values.']);
}

$status = $bmi < 18.5 ? 'Underweight' : ($bmi < 25 ? 'Normal' : 'Overweight');

// A private config file supports shared PHP hosts that do not expose environment variables.
// Never commit config.local.php; it contains the hosting database credentials.
$localConfigPath = __DIR__ . '/config.local.php';
$localConfig = is_file($localConfigPath) ? require $localConfigPath : [];

if (!is_array($localConfig)) {
    error_log('BMI Calculator config.local.php must return an array.');
    respond(500, ['success' => false, 'message' => 'Server database configuration is invalid.']);
}

$host = (string) ($localConfig['DB_HOST'] ?? getenv('DB_HOST') ?: 'localhost');
$dbName = (string) ($localConfig['DB_NAME'] ?? getenv('DB_NAME') ?: 'bmi_db');
$username = (string) ($localConfig['DB_USER'] ?? getenv('DB_USER') ?: 'root');
$password = (string) ($localConfig['DB_PASS'] ?? (getenv('DB_PASS') !== false ? getenv('DB_PASS') : ''));

try {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $conn = new mysqli($host, $username, $password, $dbName);
    $conn->set_charset('utf8mb4');

    $stmt = $conn->prepare(
        'INSERT INTO bmi_records (height_cm, weight_kg, bmi_value, status) VALUES (?, ?, ?, ?)'
    );
    $stmt->bind_param('ddds', $height, $weight, $bmi, $status);
    $stmt->execute();

    $stmt->close();
    $conn->close();

    respond(200, [
        'success' => true,
        'message' => 'BMI record saved successfully.',
        'bmi' => round($bmi, 2),
        'status' => $status,
    ]);
} catch (Throwable $e) {
    error_log('BMI Calculator database save failed: ' . $e->getMessage());
    respond(500, ['success' => false, 'message' => 'Could not save this calculation. Check the server database configuration.']);
}
