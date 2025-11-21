<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama = htmlspecialchars($_POST['nama']);
    $email = htmlspecialchars($_POST['email']);
    $subjek = htmlspecialchars($_POST['subjek']);
    $pesan = htmlspecialchars($_POST['pesan']);
    $tanggal = date("Y-m-d H:i:s");

    $data_baru = [
        'waktu' => $tanggal,
        'nama' => $nama,
        'email' => $email,
        'subjek' => $subjek,
        'isi_pesan' => $pesan
    ];

    $folder_tujuan = "../data_pesan";
    $nama_file = "inbox.json";
    $path_lengkap = $folder_tujuan . "/" . $nama_file;

    if (!is_dir($folder_tujuan)) {
        mkdir($folder_tujuan, 0777, true);
    }

    $kumpulan_pesan = [];

    if (file_exists($path_lengkap)) {
        $json_lama = file_get_contents($path_lengkap);
        $kumpulan_pesan = json_decode($json_lama, true);
        
        if (!is_array($kumpulan_pesan)) {
            $kumpulan_pesan = [];
        }
    }

    $json_final = json_encode($kumpulan_pesan, JSON_PRETTY_PRINT);

    if (file_put_contents($path_lengkap, $json_final)) {
        echo "<script>
            alert('Terima kasih! Pesan kamu berhasil dikirim.');
            window.location.href = 'contact.php';
        </script>";
    } else {
        echo "<script>
            alert('Maaf, pesan gagal terkirim. Ada masalah pada sistem penyimpanan.');
            window.history.back();
        </script>";
    }

} else {
    header("Location: contact.php");
    exit();
}
?>