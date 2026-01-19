<?php
$host = "localhost";
$user = "root";
$pass = "";

// Connect to MySQL server
$conn = new mysqli($host, $user, $pass);

if ($conn->connect_error) {
    die("Koneksi ke MySQL gagal: " . $conn->connect_error);
}

// Create Database
$sql = "CREATE DATABASE IF NOT EXISTS db_sekolah";
if ($conn->query($sql) === TRUE) {
    echo "Database 'db_sekolah' berhasil dibuat/ditemukan.\n";
} else {
    die("Error creating database: " . $conn->error);
}

// Select Database
$conn->select_db("db_sekolah");

// Read and Execute SQL file
$filename = __DIR__ . '/database.sql';
if (!file_exists($filename)) {
    die("File database.sql tidak ditemukan di: $filename");
}

// Temporary variable, used to store current query
$templine = '';
// Read in entire file
$lines = file($filename);
// Loop through each line
foreach ($lines as $line) {
    // Skip it if it's a comment
    if (substr($line, 0, 2) == '--' || $line == '')
        continue;

    // Add this line to the current segment
    $templine .= $line;
    // If it has a semicolon at the end, it's the end of the query
    if (substr(trim($line), -1, 1) == ';') {
        // Perform the query
        if (!$conn->query($templine)) {
            echo 'Error performing query \'<strong>' . $templine . '\': ' . $conn->error . '<br /><br />';
        }
        // Reset temp variable to empty
        $templine = '';
    }
}

echo "Tabel berhasil di-import!\n";
echo "Silakan refresh halaman login.";
?>