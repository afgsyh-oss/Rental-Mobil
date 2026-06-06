<?php
include "koneksi.php";
include "inc/header.php"; // memuat navigasi dan style

// Query daftar mobil dengan status dari fungsi status_mobil(jumlah)
$query = mysqli_query($koneksi, "
    SELECT *, status_mobil(jumlah) AS status
    FROM mobil
");
?>

<div class="card">
    <h2>📋 Daftar Mobil Tersedia</h2>
    <p>Pilih mobil yang ingin Anda sewa. Pastikan mobil tersedia.</p>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Mobil</th>
                    <th>Jumlah Unit</th>
                    <th>Kondisi</th>
                    <th>Harga Sewa / Hari</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while($data = mysqli_fetch_assoc($query)): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($data['nama_mobil']); ?></strong></td>
                        <td><?= $data['jumlah']; ?></td>
                        <td><?= htmlspecialchars($data['kondisi']); ?></td>
                        <td>Rp <?= number_format($data['harga_sewa'], 0, ',', '.'); ?></td>
                        <td>
                            <?php 
                                $status = $data['status'];
                                if(stripos($status, 'tersedia') !== false || $data['jumlah'] > 0) {
                                    echo '<span class="status-tersedia">✅ Tersedia</span>';
                                } else {
                                    echo '<span class="status-habis">❌ Habis</span>';
                                }
                            ?>
                        </td>
                        <td>
                            <?php if($data['jumlah'] > 0): ?>
                                <a href="sewa.php?id=<?= $data['id_mobil']; ?>" class="btn-sewa">📝 Sewa Sekarang</a>
                            <?php else: ?>
                                <span style="color: #b91c1c; font-size:0.8rem;">Tidak tersedia</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include "inc/footer.php"; // opsional, bisa ditambahkan ?>