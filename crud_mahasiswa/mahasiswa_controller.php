<?php
include_once 'mahasiswa_model.php';

class MahasiswaController {
    private $model;
    public function __construct($koneksi) { $this->model = new MahasiswaModel($koneksi); }

    public function handleRequest() {
        // Fitur Ekspor Excel
        if (isset($_GET['action']) && $_GET['action'] == 'export') {
            $this->exportExcel();
            exit;
        }

        // Fitur Hapus
        if (isset($_GET['action']) && $_GET['action'] == 'hapus') {
            $this->model->hapus($_GET['id']);
            header("Location: vw_mahasiswa.php?page=data"); exit;
        }

        // Fitur Simpan/Update
        if (isset($_POST['save'])) {
            $id = $_POST['id'];
            if (empty($id)) {
                $this->model->simpan($_POST['nim'], $_POST['nama'], $_POST['jurusan'], $_POST['angkatan'], $_POST['jenis_kelamin'], $_POST['email']);
            } else {
                $this->model->ubah($id, $_POST['nim'], $_POST['nama'], $_POST['jurusan'], $_POST['angkatan'], $_POST['jenis_kelamin'], $_POST['email']);
            }
            header("Location: vw_mahasiswa.php?page=data"); exit;
        }

        // Ambil Data Berdasarkan Pencarian atau Semua
        $keyword = $_GET['cari'] ?? '';
        $dataMahasiswa = (!empty($keyword)) ? $this->model->cariData($keyword) : $this->model->getAll();

        return [
            'mahasiswa' => $dataMahasiswa,
            'stats' => $this->model->getStats(),
            'editData' => (isset($_GET['action']) && $_GET['action'] == 'edit') ? $this->model->getById($_GET['id']) : null
        ];
    }

    private function exportExcel() {
        header("Content-type: application/vnd-ms-excel");
        header("Content-Disposition: attachment; filename=Data_Mahasiswa.xls");
        $data = $this->model->getAll();
        echo "<table border='1'><tr><th>NIM</th><th>Nama</th><th>Jurusan</th><th>Angkatan</th><th>JK</th><th>Email</th></tr>";
        while($row = $data->fetch_assoc()) {
            echo "<tr><td>'".$row['nim']."</td><td>".$row['nama']."</td><td>".$row['jurusan']."</td><td>".$row['angkatan']."</td><td>".$row['jenis_kelamin']."</td><td>".$row['email']."</td></tr>";
        }
        echo "</table>";
    }
}
?>