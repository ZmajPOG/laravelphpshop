<?php
header('Content-Type: application/json');
$driver = getenv('DB_CONNECTION') ?: 'sqlite';
try {
  if ($driver === 'mysql') {
    $host = getenv('DB_HOST') ?: '127.0.0.1';
    $port = getenv('DB_PORT') ?: '3306';
    $db   = getenv('DB_DATABASE') ?: 'minishop';
    $user = getenv('DB_USERNAME') ?: 'root';
    $pass = getenv('DB_PASSWORD') ?: '';
    $pdo  = new PDO("mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4", $user, $pass, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
  } else {
    $path = getenv('DB_DATABASE') ?: __DIR__ . '/../database/database.sqlite';
    if (strpos($path, DIRECTORY_SEPARATOR) === false) $path = __DIR__ . '/../' . $path;
    $pdo = new PDO("sqlite:$path", null, null, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
  }
  $count = $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
  echo json_encode(['ok'=>true,'driver'=>$driver,'products'=>(int)$count,'time'=>date('c')]);
} catch (Throwable $e) {
  http_response_code(500);
  echo json_encode(['ok'=>false,'error'=>$e->getMessage()]);
}
