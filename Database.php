<?php
class Database {
    public $koneksi;

    public function __construct() {
        // load configuration from db_config.php (returns an array)
        $cfg = [];
        if (file_exists(__DIR__ . '/db_config.php')) {
            $cfg = include __DIR__ . '/db_config.php';
        }

        $host = $cfg['host'] ?? 'localhost';
        $user = $cfg['user'] ?? 'root';
        $pass = $cfg['pass'] ?? '';
        $name = $cfg['name'] ?? 'servis';

        // use exceptions and strict reporting for mysqli to catch connection issues
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

        try {
            $this->koneksi = new mysqli($host, $user, $pass, $name);
            $this->koneksi->set_charset('utf8mb4');
        } catch (mysqli_sql_exception $ex) {
            // throw a normal Exception so callers (like api.php) can handle and return JSON
            throw new Exception('Database connection failed: ' . $ex->getMessage());
        }
    }
public function find_user_by_email($email) {
    $email = $this->koneksi->real_escape_string($email);
    $query = "SELECT * FROM users WHERE email='$email' LIMIT 1";
    $result = $this->koneksi->query($query);

    if ($result && $result->num_rows > 0) {
        return $result->fetch_assoc(); // termasuk password hash
    }
    return null;
}

    // ============================
    // USER
    // ============================

    public function tambah_user($name, $email, $password, $role) {
        $password = password_hash($password, PASSWORD_DEFAULT);
        $query = "INSERT INTO users (name, email, password, role)
                  VALUES ('$name', '$email', '$password', '$role')";
        $result = $this->koneksi->query($query);

        return ["status" => $result ? "success" : "failed"];
    }

    public function tampil_user() {
        $query = "SELECT user_id, name, email, role FROM users ORDER BY user_id DESC";
        $result = $this->koneksi->query($query);

        $data = [];
        while ($row = $result->fetch_assoc()) $data[] = $row;
        return $data;
    }

    public function ubah_user($user_id, $name, $email, $role) {
        $query = "UPDATE users SET name='$name', email='$email', role='$role' WHERE user_id='$user_id'";
        $result = $this->koneksi->query($query);
        return ["status" => $result ? "success" : "failed"];
    }

    public function hapus_user($user_id) {
        $query = "DELETE FROM users WHERE user_id='$user_id'";
        $result = $this->koneksi->query($query);
        return ["status" => $result ? "success" : "failed"];
    }

public function tampil_user_by_id($id) {
    $query = "SELECT user_id, name, email, role FROM users WHERE user_id='$id'";
    $result = $this->koneksi->query($query);

    if ($result && $row = $result->fetch_assoc()) {
        return $row;
    }
    return null;
}

    // ============================
    // KENDARAAN
    // ============================

    public function tambah_kendaraan($user_id, $nomor_plat, $jenis, $merk) {
        $query = "INSERT INTO kendaraan (user_id, nomor_plat, jenis, merk)
                  VALUES ('$user_id', '$nomor_plat', '$jenis', '$merk')";
        $result = $this->koneksi->query($query);
        return ["status" => $result ? "success" : "failed"];
    }

    public function tampil_kendaraan() {
        $query = "SELECT k.*, u.name AS pemilik
                  FROM kendaraan k
                  JOIN users u ON k.user_id = u.user_id
                  ORDER BY kendaraan_id DESC";
        $result = $this->koneksi->query($query);

        $data = [];
        while ($row = $result->fetch_assoc()) $data[] = $row;
        return $data;
    }

    public function ubah_kendaraan($kendaraan_id, $nomor_plat, $jenis, $merk) {
        $query = "UPDATE kendaraan 
                  SET nomor_plat='$nomor_plat', jenis='$jenis', merk='$merk'
                  WHERE kendaraan_id='$kendaraan_id'";
        $result = $this->koneksi->query($query);
        return ["status" => $result ? "success" : "failed"];
    }

    public function hapus_kendaraan($kendaraan_id) {
        $query = "DELETE FROM kendaraan WHERE kendaraan_id='$kendaraan_id'";
        $result = $this->koneksi->query($query);
        return ["status" => $result ? "success" : "failed"];
    }

public function tampil_kendaraan_by_id($id) {
    $query = "SELECT k.*, u.name AS pemilik
              FROM kendaraan k 
              JOIN users u ON k.user_id=u.user_id
              WHERE kendaraan_id='$id'";

    $result = $this->koneksi->query($query);

    if ($result && $row = $result->fetch_assoc()) {
        return $row;
    }
    return null;
}

    // ============================
    // SERVIS
    // ============================

    public function tambah_servis($kendaraan_id, $keluhan, $tanggal_ajuan) {
        $query = "INSERT INTO servis (kendaraan_id, keluhan, tanggal_ajuan)
                  VALUES ('$kendaraan_id', '$keluhan', '$tanggal_ajuan')";
        $result = $this->koneksi->query($query);
        return ["status" => $result ? "success" : "failed"];
    }

    public function tampil_servis() {
        $query = "SELECT s.*, k.nomor_plat, k.jenis, k.merk, u.name 
                  FROM servis s
                  JOIN kendaraan k ON s.kendaraan_id = k.kendaraan_id
                  JOIN users u ON k.user_id = u.user_id
                  ORDER BY servis_id DESC";
        $result = $this->koneksi->query($query);

        $data = [];
        while ($row = $result->fetch_assoc()) $data[] = $row;
        return $data;
    }



    public function ubah_servis($servis_id, $keluhan, $status) {
        $query = "UPDATE servis SET keluhan='$keluhan', status='$status' WHERE servis_id='$servis_id'";
        $result = $this->koneksi->query($query);
        return ["status" => $result ? "success" : "failed"];
    }

    public function hapus_servis($servis_id) {
        $query = "DELETE FROM servis WHERE servis_id='$servis_id'";
        $result = $this->koneksi->query($query);
        return ["status" => $result ? "success" : "failed"];
    }

    public function tampil_servis_by_id($id) {
    $query = "SELECT s.*, k.nomor_plat, k.jenis, k.merk, u.name 
              FROM servis s
              JOIN kendaraan k ON s.kendaraan_id = k.kendaraan_id
              JOIN users u ON k.user_id = u.user_id
              WHERE servis_id='$id' LIMIT 1";

    $result = $this->koneksi->query($query);
    return $result->fetch_assoc();
}
    // ============================
    // DETAIL SERVIS
    // ============================

    public function tambah_detail($servis_id, $deskripsi_tindakan, $biaya, $tanggal_update, $admin_id) {
        $query = "INSERT INTO detail_servis (servis_id, deskripsi_tindakan, biaya, tanggal_update, admin_id)
                  VALUES ('$servis_id', '$deskripsi_tindakan', '$biaya', '$tanggal_update', '$admin_id')";
        $result = $this->koneksi->query($query);
        return ["status" => $result ? "success" : "failed"];
    }

    public function tampil_detail($servis_id) {
        $query = "SELECT d.*, u.name AS admin_name
                  FROM detail_servis d
                  JOIN users u ON d.admin_id = u.user_id
                  WHERE d.servis_id='$servis_id'
                  ORDER BY detail_id DESC";
        $result = $this->koneksi->query($query);

        $data = [];
        while ($row = $result->fetch_assoc()) $data[] = $row;
        return $data;
    }

    public function ubah_detail($detail_id, $deskripsi_tindakan, $biaya) {
        $query = "UPDATE detail_servis SET deskripsi_tindakan='$deskripsi_tindakan', biaya='$biaya'
                  WHERE detail_id='$detail_id'";
        $result = $this->koneksi->query($query);
        return ["status" => $result ? "success" : "failed"];
    }

    public function hapus_detail($detail_id) {
        $query = "DELETE FROM detail_servis WHERE detail_id='$detail_id'";
        $result = $this->koneksi->query($query);
        return ["status" => $result ? "success" : "failed"];
    }

    public function tampil_detail_by_id($detail_id) {
    $query = "SELECT d.*, u.name AS admin_name
              FROM detail_servis d
              JOIN users u ON d.admin_id = u.user_id
              WHERE detail_id='$detail_id' LIMIT 1";

    $result = $this->koneksi->query($query);
    return $result->fetch_assoc();
}

}
?>
