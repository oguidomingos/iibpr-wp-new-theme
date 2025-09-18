<?php
echo "=== Teste de Conexão com Banco de Dados ===\n";

// Configurações do banco (do wp-config.php)
$host = 'localhost';
$database = 'wp_wpall';
$username = 'root';
$password = 'root';

echo "Tentando conectar com:\n";
echo "Host: $host\n";
echo "Database: $database\n";
echo "Username: $username\n";
echo "Password: " . (empty($password) ? 'vazio' : 'definido') . "\n\n";

// Teste 1: MySQLi
echo "=== Teste 1: MySQLi ===\n";
$mysqli = new mysqli($host, $username, $password, $database);

if ($mysqli->connect_error) {
    echo "ERRO MySQLi: " . $mysqli->connect_error . "\n";
    echo "Código do erro: " . $mysqli->connect_errno . "\n";
} else {
    echo "SUCCESS: Conexão MySQLi estabelecida!\n";
    $mysqli->close();
}

echo "\n";

// Teste 2: PDO
echo "=== Teste 2: PDO ===\n";
try {
    $pdo = new PDO("mysql:host=$host;dbname=$database", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "SUCCESS: Conexão PDO estabelecida!\n";
} catch(PDOException $e) {
    echo "ERRO PDO: " . $e->getMessage() . "\n";
}

echo "\n";

// Teste 3: Verificar porta do MySQL
echo "=== Teste 3: Verificando porta do MySQL ===\n";
$output = shell_exec('lsof -iTCP -sTCP:LISTEN | grep mysql');
if ($output) {
    echo "MySQL está rodando em:\n$output\n";
} else {
    echo "Não foi possível detectar a porta do MySQL\n";
}

// Teste 4: Tentar com socket Unix
echo "\n=== Teste 4: Tentando com socket Unix ===\n";
$socket_paths = [
    '/tmp/mysql.sock',
    '/var/run/mysqld/mysqld.sock',
    '/opt/homebrew/var/mysql/mysql.sock'
];

foreach ($socket_paths as $socket) {
    if (file_exists($socket)) {
        echo "Socket encontrado: $socket\n";
        try {
            $pdo_socket = new PDO("mysql:unix_socket=$socket;dbname=$database", $username, $password);
            echo "SUCCESS: Conexão via socket estabelecida!\n";
            break;
        } catch(PDOException $e) {
            echo "ERRO socket: " . $e->getMessage() . "\n";
        }
    }
}

echo "\n=== Fim dos testes ===\n";
?>