<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama'];
    $kamar = $_POST['kamar'];

    $pesan = "*NOTIFIKASI KUESIONER BARU*\n";
    $pesan .= "---------------------------\n";
    $pesan .= "👤 *IDENTITAS PASIEN*\n";
    $pesan .= "Nama: " . strtoupper($nama) . "\n";
    $pesan .= "Kamar: $kamar\n";
    $pesan .= "---------------------------\n\n";

    // --- BAGIAN RATING ---
    // Dokter Spesialis
    $pesan .= "⭐ *PELAYANAN DOKTER SPESIALIS*\n";
    $pesan .= "• Ramah: " . ($_POST['dr_sp_ramah'] ?? '-') . "\n";
    $pesan .= "• Waktu: " . ($_POST['dr_sp_waktu'] ?? '-') . "\n";
    $pesan .= "• Jelas: " . ($_POST['dr_sp_jelas'] ?? '-') . "\n\n";

    // Dokter Jaga
    $pesan .= "⭐ *PELAYANAN DOKTER JAGA*\n";
    $pesan .= "• Ramah: " . ($_POST['dr_jaga_ramah'] ?? '-') . "\n";
    $pesan .= "• Jelas: " . ($_POST['dr_jaga_jelas'] ?? '-') . "\n";
    $pesan .= "• Sikap: " . ($_POST['dr_jaga_sikap'] ?? '-') . "\n\n";

    // Perawat IGD
    $pesan .= "⭐ *PERAWAT IGD*\n";
    $pesan .= "• Ramah: " . ($_POST['pwt_igd_ramah'] ?? '-') . "\n";
    $pesan .= "• Tanggap: " . ($_POST['pwt_igd_tanggap'] ?? '-') . "\n";
    $pesan .= "• Jelas: " . ($_POST['pwt_igd_jelas'] ?? '-') . "\n\n";

    // Resepsionis
    $pesan .= "⭐ *RESEPSIONIS / PENDAFTARAN*\n";
    $pesan .= "• Ramah: " . ($_POST['adm_ramah'] ?? '-') . "\n";
    $pesan .= "• Info: " . ($_POST['adm_jelas'] ?? '-') . "\n\n";

    // --- BAGIAN CATATAN / ALASAN (PERBAIKAN) ---
    $pesan .= "---------------------------\n";
    $pesan .= "📝 *CATATAN / ALASAN:*\n";

    $ada_alasan = false;
    
    // Daftar kunci textarea yang ada di index.php
    $daftar_alasan = [
        "alasan_pelayanan_dokter_spesialis" => "Dokter Sp",
        "alasan_pelayanan_dokter_jaga"      => "Dokter Jaga",
        "alasan_perawat_igd"                => "Perawat IGD",
        "alasan_resepsionis___pendaftaran"  => "Resepsionis"
    ];

    foreach ($daftar_alasan as $key => $label) {
        if (!empty($_POST[$key])) {
            $pesan .= "• $label: " . $_POST[$key] . "\n";
            $ada_alasan = true;
        }
    }

    if (!$ada_alasan) {
        $pesan .= "-\n";
    }

    $pesan .= "\n_Semoga Sehat Selalu 😊";

    // Kirim ke WA
    $no_wa = "6281717321466"; 
    $link_wa = "https://api.whatsapp.com/send?phone=$no_wa&text=" . urlencode($pesan);
    
    header("Location: $link_wa");
    exit;
}
?>