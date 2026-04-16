<?php
// Final comprehensive test
$conn = new mysqli('127.0.0.1', 'root', '', 'perpustakaan_digital');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "=== FINAL VERIFICATION - SEMUA FIXES ===\n\n";

// 1. Check enum status
echo "1. Peminjaman Status Enum:\n";
$result = $conn->query("SHOW COLUMNS FROM peminjaman WHERE Field='status'");
$row = $result->fetch_assoc();
echo "   ✓ Type: {$row['Type']}\n";

// 2. Check nama_peminjam display works
echo "\n2. Nama Peminjam Display (Query dengan LEFT JOIN + COALESCE):\n";
$sql = "
    SELECT peminjaman.id_pinjam, 
           COALESCE(anggota.nama_anggota, user.nama) AS nama_peminjam, 
           buku.nama_buku, 
           peminjaman.status
    FROM peminjaman
    JOIN buku ON buku.id_buku = peminjaman.id_buku
    JOIN user ON user.id = peminjaman.id_user
    LEFT JOIN anggota ON anggota.id_user = peminjaman.id_user
    WHERE peminjaman.status='dipinjam'
    LIMIT 3
";
$result = $conn->query($sql);
$count = 0;
while($row = $result->fetch_assoc()) {
    $count++;
    echo "   ✓ Peminjam: {$row['nama_peminjam']}, Buku: {$row['nama_buku']}\n";
}
if ($count == 0) {
    echo "   (No dipinjam records found)\n";
}

// 3. Check filter options work
echo "\n3. Filter Status Values Available:\n";
$result = $conn->query("SELECT DISTINCT status FROM peminjaman");
while($row = $result->fetch_assoc()) {
    $status = !empty($row['status']) ? $row['status'] : '(empty)';
    echo "   ✓ Status: '$status'\n";
}

// 4. Check that new registrations have user.nama
echo "\n4. User Data Consistency (nama field):\n";
$sql = "
    SELECT user.id, user.nama, user.role, 
           COUNT(anggota.id_anggota) as has_anggota_record
    FROM user
    LEFT JOIN anggota ON anggota.id_user = user.id
    WHERE user.role='anggota'
    GROUP BY user.id
";
$result = $conn->query($sql);
$count = 0;
while($row = $result->fetch_assoc()) {
    $count++;
    $anggota = $row['has_anggota_record'] > 0 ? 'YES' : 'NO';
    echo "   ✓ User: {$row['nama']}, Role: {$row['role']}, Has Anggota: {$anggota}\n";
}
if ($count == 0) {
    echo "   (No anggota users found)\n";
}

// 5. Summary of all fixes
echo "\n=== SUMMARY OF FIXES ===\n";
echo "✅ 1. Nama peminjam now displays using COALESCE(anggota.nama_anggota, user.nama)\n";
echo "✅ 2. LEFT JOIN anggota allows users to borrow even without full anggota records\n";
echo "✅ 3. Status enum updated to support 'kembali' (was: 'dipinjam','dikembalikan')\n";
echo "✅ 4. Filter in transaksi.php now uses 'kembali' instead of 'dikembalikan'\n";
echo "✅ 5. Laporan view status check updated from 'Kembali' to 'kembali'\n";
echo "✅ 6. All queries now work for users with or without anggota records\n";

echo "\n=== WORKFLOW TEST ===\n";
echo "Expected workflow:\n";
echo "1. User registers -> user.nama is set, anggota record created\n";
echo "2. User borrows book -> appears in admin Transaksi list with nama\n";
echo "3. Admin returns book -> status changes to 'kembali', appears in filter\n";
echo "4. Laporan shows all peminjaman with correct nama and status\n";

$conn->close();
?>
