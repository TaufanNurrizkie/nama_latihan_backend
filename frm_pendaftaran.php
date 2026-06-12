<?php include "koneksi.php"; ?>

<section>
    <form method="POST" action="sv_pendaftaran.php">

        <label for="full_name">Nama Lengkap</label>
        <input
            type="text"
            id="full_name"
            name="full_name"
            placeholder="Masukkan nama lengkap"
            required>

        <label for="email">Email</label>
        <input
            type="email"
            id="email"
            name="email"
            placeholder="contoh@email.com"
            required>

        <label for="phone_number">Nomor WhatsApp</label>
        <input
            type="text"
            id="phone_number"
            name="phone_number"
            placeholder="08123456789"
            required>

        <label for="course_id">Pilih Kelas</label>
        <select id="course_id" name="course_id" required>
            <option value="">-- Pilih Kelas --</option>

            <?php
            $sql = "SELECT * FROM courses";
            $query = mysqli_query($conn, $sql);

            if ($query && mysqli_num_rows($query) > 0) {
                while ($result = mysqli_fetch_assoc($query)) {
            ?>
                    <option value="<?= $result['id']; ?>">
                        <?= htmlspecialchars($result['name']); ?>
                        - Rp<?= number_format($result['price'], 0, ',', '.'); ?>
                    </option>
            <?php
                }
            }
            ?>
        </select>

        <label for="participant_count">Jumlah Peserta</label>
        <input
            type="number"
            id="participant_count"
            name="participant_count"
            min="1"
            value="1"
            required>

        <button type="submit" name="daftar">
            Daftar Sekarang
        </button>

    </form>
</section>