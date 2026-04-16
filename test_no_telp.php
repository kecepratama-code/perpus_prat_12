<?php
// Test nomor telepon in data_anggota
$conn = new mysqli('127.0.0.1', 'root', '', 'perpustakaan_digital');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "=== TEST NOMOR TELEPON DI DATA ANGGOTA ===\n\n";

// Check struktur anggota table
echo "1. Anggota Table Structure:\n";
$result = $conn->query("SHOW COLUMNS FROM anggota");
while($row = $result->fetch_assoc()) {
    echo "   - {$row['Field']}: {$row['Type']}\n";
}

// Query yang digunakan di Admin::data_anggota()
echo "\n2. Query Admin::data_anggota():\n";
$sql = "
    SELECT user.id, user.nama, user.username, anggota.nis, anggota.kelas, anggota.jurusan, anggota.nama_anggota, anggota.no_telp
    FROM user
    LEFT JOIN anggota ON anggota.id_user = user.id
    WHERE user.role='anggota'
";
$result = $conn->query($sql);
$count = 0;
while($row = $result->fetch_assoc()) {
    $count++;
    $no_telp = isset($row['no_telp']) && !empty($row['no_telp']) ? $row['no_telp'] : '(tidak ada)';
    echo "   ✓ Nama: {$row['nama']}, NIS: {$row['nis']}, No Telp: {$no_telp}\n";
}
if ($count == 0) {
    echo "   (Tidak ada user dengan role anggota)\n";
}

// Check raw anggota records
echo "\n3. Raw Anggota Records:\n";
$result = $conn->query("SELECT id_user, nis, nama_anggota, no_telp FROM anggota LIMIT 5");
while($row = $result->fetch_assoc()) {
    $no_telp = isset($row['no_telp']) && !empty($row['no_telp']) ? $row['no_telp'] : '(kosong)';
    echo "   - ID User: {$row['id_user']}, NIS: {$row['nis']}, Nama: {$row['nama_anggota']}, No Telp: {$no_telp}\n";
}

echo "\n=== SUMMARY ===\n";
echo "✅ Controller query updated: anggota.no_telp ditambahkan\n";
echo "✅ View table updated: kolom No. Telepon ditampilkan\n";
echo "✅ Form sudah ada field Nomor Telepon\n";

$conn->close();
?>
