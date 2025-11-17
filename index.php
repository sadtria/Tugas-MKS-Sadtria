<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Peserta Bebras Challenge 2025</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Daftar Peserta Bebras Challenge 2025</h1>

<div class="school-list">
    <?php
    // Baca JSON seperti biasa (tidak diubah)
    $json_file = 'data_sekolah.json';
    $json_data = file_get_contents($json_file);
    if ($json_data === false) die("Error: Tidak dapat membaca file JSON.");

    $data = json_decode($json_data, true);
    if (json_last_error() !== JSON_ERROR_NONE) die("JSON error.");

    // Kelompokkan data berdasarkan sekolah
    $grouped_data = [];
    foreach ($data as $i => $item) {
        $school_name = $item['sekolah'];

        if (!isset($grouped_data[$school_name])) {
            $grouped_data[$school_name] = [
                'pdf_file' => $item['pdf_file'],  // nama file tetap sesuai JSON
                'pendamping_list' => []
            ];
        }

        // buat ID download untuk pendamping (ID unik)
        foreach ($item['pendamping'] as $idx => $namaPendamping) {
            $grouped_data[$school_name]['pendamping_list'][] = [
                'name' => $namaPendamping,
                'download_id' => $i . "_" . $idx   // contoh: 0_1
            ];
        }
    }

    ksort($grouped_data);

    foreach ($grouped_data as $school_name => $school_info) {
        echo "<div class='school-item'>";
        echo "<h3>" . htmlspecialchars($school_name) . "</h3>";
        echo "<ul class='pendamping-list'>";

        foreach ($school_info['pendamping_list'] as $p) {
            $pendamping_nama = htmlspecialchars($p['name']);
            $download_id = $p['download_id'];

            echo "<li>";
            echo "<strong>Pendamping:</strong> $pendamping_nama ";
            echo "<button class='download-btn' onclick='openModal(\"$download_id\", \"$pendamping_nama\")'>Download PDF</button>";
            echo "</li>";
        }

        echo "</ul></div>";
    }
    ?>
</div>

<!-- Modal -->
<div id="myModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>
        <h3>Verifikasi Unduhan</h3>
        <p id="modal-pendamping-name"></p>
        <p>Masukkan 4 digit terakhir nomor telepon pendamping.</p>

        <form id="verificationForm" method="POST" action="download.php">
            <input type="hidden" name="download_id" id="downloadIdInput">
            <label>Kode Verifikasi:</label>
            <input type="text" name="code_input" maxlength="4" required>
            <button type="submit">Verifikasi & Unduh</button>
        </form>
    </div>
</div>

<script>
function openModal(downloadId, name) {
    document.getElementById("downloadIdInput").value = downloadId;
    document.getElementById("modal-pendamping-name").textContent = "Pendamping: " + name;
    document.getElementById("myModal").style.display = "block";
}

function closeModal() {
    document.getElementById("myModal").style.display = "none";
}

window.onclick = function(e) {
    if (e.target == document.getElementById("myModal")) closeModal();
}
</script>

</body>
</html>
