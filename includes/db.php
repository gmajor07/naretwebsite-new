<?php
mysqli_report(MYSQLI_REPORT_OFF);

$databaseConfig = [
    'database' => getenv('DB_NAME') ?: 'naretcot_customer',
    'username' => getenv('DB_USER') ?: 'root',
    'password' => getenv('DB_PASSWORD') ?: '',
];

$connectionCandidates = [
    [
        'host' => getenv('DB_HOST') ?: 'localhost',
        'port' => (int) (getenv('DB_PORT') ?: 3306),
        'socket' => getenv('DB_SOCKET') ?: '/Applications/XAMPP/xamppfiles/var/mysql/mysql.sock',
    ],
    [
        'host' => '127.0.0.1',
        'port' => (int) (getenv('DB_PORT') ?: 3306),
        'socket' => null,
    ],
];

$connectionError = 'Unknown database connection error.';
$conn = null;

foreach ($connectionCandidates as $candidate) {
    $conn = @new mysqli(
        $candidate['host'],
        $databaseConfig['username'],
        $databaseConfig['password'],
        $databaseConfig['database'],
        $candidate['port'],
        $candidate['socket']
    );

    if (!$conn->connect_error) {
        $conn->set_charset('utf8mb4');
        break;
    }

    $connectionError = $conn->connect_error;
}

if (!$conn || $conn->connect_error) {
    die('Database connection failed: ' . $connectionError);
}
?>
