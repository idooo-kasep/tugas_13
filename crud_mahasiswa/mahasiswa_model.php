<?php
class MahasiswaModel {
    private $db;
    public function __construct($koneksi) { $this->db = $koneksi; }

    public function getAll() { 
        return $this->db->query("SELECT * FROM mahasiswa ORDER BY id DESC"); 
    }

    public function cariData($keyword) {
        $keyword = "%" . $keyword . "%";
        $stmt = $this->db->prepare("SELECT * FROM mahasiswa WHERE nim LIKE ? OR nama LIKE ? OR jurusan LIKE ?");
        $stmt->bind_param("sss", $keyword, $keyword, $keyword);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function getStats() {
        $total = $this->db->query("SELECT COUNT(*) as jml FROM mahasiswa")->fetch_assoc();
        $laki = $this->db->query("SELECT COUNT(*) as jml FROM mahasiswa WHERE jenis_kelamin='Laki-laki'")->fetch_assoc();
        $perempuan = $this->db->query("SELECT COUNT(*) as jml FROM mahasiswa WHERE jenis_kelamin='Perempuan'")->fetch_assoc();
        return ['total' => $total['jml'], 'laki' => $laki['jml'], 'perempuan' => $perempuan['jml']];
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM mahasiswa WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function simpan($nim, $nama, $jurusan, $angkatan, $jk, $email) {
        $stmt = $this->db->prepare("INSERT INTO mahasiswa (nim, nama, jurusan, angkatan, jenis_kelamin, email) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $nim, $nama, $jurusan, $angkatan, $jk, $email);
        return $stmt->execute();
    }

    public function ubah($id, $nim, $nama, $jurusan, $angkatan, $jk, $email) {
        $stmt = $this->db->prepare("UPDATE mahasiswa SET nim=?, nama=?, jurusan=?, angkatan=?, jenis_kelamin=?, email=? WHERE id=?");
        $stmt->bind_param("ssssssi", $nim, $nama, $jurusan, $angkatan, $jk, $email, $id);
        return $stmt->execute();
    }

    public function hapus($id) {
        $stmt = $this->db->prepare("DELETE FROM mahasiswa WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
?>