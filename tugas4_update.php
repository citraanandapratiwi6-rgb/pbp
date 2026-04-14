<?php
$host = 'localhost';
$db   = 'pbp2026';
$user = 'root';
$pass = '';

// ==========================
// KONFIGURASI DATABASE
// ==========================
$dsn  = "mysql:host=$host;dbname=$db;charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    die("Koneksi DB gagal: " . $e->getMessage());
}

// ==========================
// DATA FAKULTAS
// ==========================
$fakultasList = ['Fakultas_TEKNIK', 'fakultas_mipa', 'fkm'];

if (empty($fakultasList)) {
    die("Data fakultas kosong.");
}

// ==========================
// FUNCTION SEED ACCOUNT
// ==========================
function seed_accounts($pdo, $fakultasList) {

    // Prepare insert
    $insertUser = $pdo->prepare("
        INSERT INTO user (username, email, password_hash, auth_key, status, created_at, updated_at)
        VALUES (:username, :email, :password_hash, :auth_key, :status, :created_at, :updated_at)
    ");

    // Prepare cek user (hindari duplikat)
    $checkUser = $pdo->prepare("SELECT COUNT(*) FROM user WHERE username = ?");

    try {
        foreach ($fakultasList as $row) {

            // Normalisasi nama
            $namaFakultas = strtolower(trim($row));

            // Username
            $username = "user_" . $namaFakultas;

            // Cek apakah user sudah ada
            $checkUser->execute([$username]);
            $exists = $checkUser->fetchColumn();

            if ($exists) {
                echo "User $username sudah ada, skip.\n";
                continue;
            }

            // Generate password
            $plainPassword = $namaFakultas . bin2hex(random_bytes(3));
            $passwordHash  = password_hash($plainPassword, PASSWORD_BCRYPT, ['cost' => 13]);

            // Insert data
            $insertUser->execute([
                ':username'       => $username,
                ':email'          => $username . '@uho.ac.id',
                ':password_hash'  => $passwordHash,
                ':auth_key'       => bin2hex(random_bytes(16)),
                ':status'         => 10,
                ':created_at'     => time(),
                ':updated_at'     => time()
            ]);

            echo "\n========= \n";
            echo "User     : $username \n";
            echo "Password : $plainPassword \n";
        }

        echo "\nSeeding user selesai.\n";

    } catch (Exception $e) {
        die("Seeding gagal: " . $e->getMessage());
    }
}

// ==========================
// MAIN
// ==========================
seed_accounts($pdo, $fakultasList);
?>