<?php
// Fix database enum for status in peminjaman table
$conn = new mysqli('127.0.0.1', 'root', '', 'perpustakaan_digital');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "=== UPDATE DATABASE ENUM ===\n\n";

echo "1. Current enum values:\n";
$result = $conn->query("SHOW COLUMNS FROM peminjaman WHERE Field='status'");
$row = $result->fetch_assoc();
echo "   Type: {$row['Type']}\n";

echo "\n2. Altering enum to support 'kembali'...\n";
$sql = "ALTER TABLE peminjaman MODIFY status ENUM('dipinjam','kembali','dikembalikan') DEFAULT 'dipinjam'";
if($conn->query($sql)) {
    echo "   ✓ Enum updated successfully\n";
} else {
    echo "   ✗ Error: " . $conn->error . "\n";
}

echo "\n3. Updated enum values:\n";
$result = $conn->query("SHOW COLUMNS FROM peminjaman WHERE Field='status'");
$row = $result->fetch_assoc();
echo "   Type: {$row['Type']}\n";

$conn->close();
?>

echo "\n=== USER-ANGGOTA JOIN (UNTUK ADMIN DATA_ANGGOTA VIEW) ===\n";
$result = $conn->query("
    SELECT user.id, user.nama, user.username, anggota.nis, anggota.kelas, anggota.jurusan, anggota.nama_anggota
    FROM user
    LEFT JOIN anggota ON anggota.id_user = user.id
    WHERE user.role='anggota'
    ORDER BY user.id
");
$count = 0;
while($row = $result->fetch_assoc()) {
    $count++;
    echo "✓ User ID: {$row['id']}, Nama: {$row['nama']}, NIS: {$row['nis']}, Nama Anggota: {$row['nama_anggota']}\n";
}
if ($count == 0) {
    echo "No anggota members found\n";
}

$conn->close();
?>
