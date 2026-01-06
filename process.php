<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $message = trim($_POST['message'] ?? '');
    $name = htmlspecialchars($name);
    $message = htmlspecialchars($message);
    
if (strlen($name) < 3) {
        echo "Error: Nama harus minimal 3 karakter. <a href='index.php'>Kembali</a>";
        exit;
    }
if (strlen($message) < 10) {
        echo "Error: Pesan harus minimal 10 karakter. <a href='index.php'>Kembali</a>";
        exit;
    }
    echo "Terima kasih $name, pesan Anda: \"$message\".";
}
else {
    echo "Metode tidak diizinkan.";
}
?>