<?php 

class Flasher {
    
    // Method untuk SET pesan (Simpan ke session)
    // $pesan = Pesan utamanya (contoh: "Berhasil", "Gagal")
    // $aksi  = Keterangan aksi (contoh: "ditambahkan", "dihapus", "login")
    // $tipe  = Kelas warna Bootstrap (contoh: "success", "danger", "warning")
    public static function setFlash($pesan, $aksi, $tipe)
    {
        $_SESSION['flash'] = [
            'pesan' => $pesan,
            'aksi'  => $aksi,
            'tipe'  => $tipe
        ];
    }

    // Method untuk TAMPILKAN pesan (Output HTML)
    public static function flash()
    {
        if( isset($_SESSION['flash']) ) {
            echo '<div class="alert alert-' . $_SESSION['flash']['tipe'] . ' alert-dismissible fade show" role="alert">
                    Data <strong>' . $_SESSION['flash']['pesan'] . '</strong> ' . $_SESSION['flash']['aksi'] . '
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                  </div>';
            
            // Hapus session setelah ditampilkan agar tidak muncul lagi saat refresh
            unset($_SESSION['flash']);
        }
    }
}