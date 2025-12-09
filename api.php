<?php
error_reporting(1);
header("Content-Type: application/json");

include "Database.php";

try {
    $db = new Database();
} catch (Exception $e) {
    http_response_code(500);
    // Return JSON-friendly error so API consumers (and the UI) don't show a raw PHP fatal page
    echo json_encode([
        'error' => 'Database connection failed. Please check db_config.php and ensure MySQL is running.',
        'detail' => $e->getMessage()
    ]);
    exit;
}


// =========================================
// CORS
// =========================================
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-HTTP-Method-Override");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}


// =========================================
// FIX METHOD VERB
// =========================================
$method = $_SERVER['REQUEST_METHOD'];
if (isset($_SERVER['HTTP_X_HTTP_METHOD_OVERRIDE'])) {
    $method = strtoupper($_SERVER['HTTP_X_HTTP_METHOD_OVERRIDE']);
}


// =========================================
// JWT CLASS TANPA LIBRARY
// =========================================
class JWT {

    private static $secret = "GANTI_SECRET_INI_AGAR_AMAN_123";

    public static function encode($payload) {
        $header = ['alg' => 'HS256', 'typ' => 'JWT'];
        $segments = [];

        $segments[] = self::base64UrlEncode(json_encode($header));
        $segments[] = self::base64UrlEncode(json_encode($payload));

        $signature = hash_hmac("sha256", implode(".", $segments), self::$secret, true);
        $segments[] = self::base64UrlEncode($signature);

        return implode(".", $segments);
    }

    public static function decode($token) {
        $parts = explode(".", $token);
        if (count($parts) !== 3) return null;

        list($header64, $payload64, $sig64) = $parts;

        $validSig = self::base64UrlEncode(
            hash_hmac("sha256", "$header64.$payload64", self::$secret, true)
        );

        if (!hash_equals($validSig, $sig64)) return null;

        return json_decode(base64_decode(strtr($payload64, "-_", "+/")), true);
    }

    private static function base64UrlEncode($data) {
        return rtrim(strtr(base64_encode($data), "+/", "-_"), "=");
    }
}


// =========================================
// Helper — mengambil Bearer Token
// =========================================
function getBearerToken() {
    $headers = apache_request_headers();
    if (!isset($headers["Authorization"])) return null;

    if (preg_match("/Bearer\s(\S+)/", $headers["Authorization"], $matches)) {
        return $matches[1];
    }
    return null;
}


// =========================================
// PARSE URL
// =========================================
$uri     = rtrim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), "/");
$script  = rtrim($_SERVER['SCRIPT_NAME'], "/");
$base    = str_replace("api.php", "", $script);
$path    = str_replace($base . "api.php", "", $uri);
$path    = trim($path, "/");

$segments = $path === "" ? [] : explode("/", $path);

$resource = $segments[0] ?? null;
$id       = $segments[1] ?? null;


// =========================================
// JSON INPUT
// =========================================
$raw = file_get_contents("php://input");
$input = json_decode($raw, true);
if (!is_array($input)) $input = [];


// ================================================================
//                    ROUTE: AUTH (JWT LOGIN + REGISTER)
// ================================================================
if ($resource === "auth") {

    // ============================
    // POST /auth/register
    // ============================
    if ($id === "register" && $method === "POST") {

        $name     = trim($input['name'] ?? '');
        $email    = trim($input['email'] ?? '');
        $password = trim($input['password'] ?? '');
        $role     = $input['role'] ?? "pelanggan";

        if ($name === "" || $email === "" || $password === "") {
            echo json_encode(["error" => "Field tidak boleh kosong"]);
            exit;
        }

        if ($db->find_user_by_email($email)) {
            echo json_encode(["error" => "Email sudah digunakan"]);
            exit;
        }

        echo json_encode($db->tambah_user($name, $email, $password, $role));
        exit;
    }


    // ============================
    // POST /auth/login
    // ============================
    if ($id === "login" && $method === "POST") {

        $email    = trim($input['email'] ?? '');
        $password = trim($input['password'] ?? '');

        $user = $db->find_user_by_email($email);

        if (!$user || !password_verify($password, $user['password'])) {
            echo json_encode(["error" => "Email atau password salah"]);
            exit;
        }

        $token = JWT::encode([
            "user_id" => $user['user_id'],
            "name"    => $user['name'],
            "email"   => $user['email'],
            "role"    => $user['role'],
            "iat"     => time()
        ]);

        echo json_encode([
            "status" => "success",
            "token"  => $token,
            "user"   => [
                "user_id" => $user['user_id'],
                "name"    => $user['name'],
                "email"   => $user['email'],
                "role"    => $user['role']
            ]
        ]);
        exit;
    }



    // ============================
    // GET /auth/me
    // ============================
    if ($id === "me" && $method === "GET") {

        $token = getBearerToken();
        if (!$token) {
            echo json_encode(["error" => "Token tidak ada"]);
            exit;
        }

        $payload = JWT::decode($token);
        if (!$payload) {
            echo json_encode(["error" => "Token invalid"]);
            exit;
        }

        echo json_encode($payload);
        exit;
    }


    echo json_encode(["error" => "Endpoint AUTH tidak dikenal"]);
    exit;
}


// ================================================================
// ROUTE: /servis/{id}/detail  (PENTING UNTUK CLIENT ADMIN/PELANGGAN)
// ================================================================
if ($resource === "servis" && $id && isset($segments[2]) && $segments[2] === "detail") {

    if ($method === "GET") {
        echo json_encode($db->tampil_detail($id));
        exit;
    }

    echo json_encode(["error" => "Method tidak valid pada /servis/{id}/detail"]);
    exit;
}

// ================================================================
//                          USERS
// ================================================================
if ($resource === "users") {

    if ($method === "GET" && !$id) {
        echo json_encode($db->tampil_user());
        exit;
    }

    if ($method === "GET" && $id) {
        echo json_encode($db->tampil_user_by_id($id));
        exit;
    }

    if ($method === "POST") {
        echo json_encode($db->tambah_user(
            $input['name'] ?? '',
            $input['email'] ?? '',
            $input['password'] ?? '',
            $input['role'] ?? 'pelanggan'
        ));
        exit;
    }

    if ($method === "PUT" && $id) {
        echo json_encode($db->ubah_user(
            $id,
            $input['name'] ?? '',
            $input['email'] ?? '',
            $input['role'] ?? ''
        ));
        exit;
    }

    if ($method === "DELETE" && $id) {
        echo json_encode($db->hapus_user($id));
        exit;
    }

    echo json_encode(["error" => "Method tidak dikenal pada /users"]);
    exit;
}



// ================================================================
//                          KENDARAAN
// ================================================================
if ($resource === "kendaraan") {

    if ($method === "GET" && !$id) {
        echo json_encode($db->tampil_kendaraan());
        exit;
    }

    if ($method === "GET" && $id) {
        echo json_encode($db->tampil_kendaraan_by_id($id));
        exit;
    }

    if ($method === "POST") {
        echo json_encode($db->tambah_kendaraan(
            $input['user_id'] ?? '',
            $input['nomor_plat'] ?? '',
            $input['jenis'] ?? '',
            $input['merk'] ?? ''
        ));
        exit;
    }

    if ($method === "PUT" && $id) {
        echo json_encode($db->ubah_kendaraan(
            $id,
            $input['nomor_plat'] ?? '',
            $input['jenis'] ?? '',
            $input['merk'] ?? ''
        ));
        exit;
    }

    if ($method === "DELETE" && $id) {
        echo json_encode($db->hapus_kendaraan($id));
        exit;
    }

    echo json_encode(["error" => "Method tidak dikenal pada /kendaraan"]);
    exit;
}



// ================================================================
//                          SERVIS
// ================================================================
if ($resource === "servis") {

    if ($method === "GET" && !$id) {
        echo json_encode($db->tampil_servis());
        exit;
    }

    if ($method === "GET" && $id) {
        echo json_encode($db->tampil_servis_by_id($id));
        exit;
    }

    if ($method === "POST") {
        echo json_encode($db->tambah_servis(
            $input['kendaraan_id'] ?? '',
            $input['keluhan'] ?? '',
            $input['tanggal_ajuan'] ?? ''
        ));
        exit;
    }

    if ($method === "PUT" && $id) {
        echo json_encode($db->ubah_servis(
            $id,
            $input['keluhan'] ?? '',
            $input['status'] ?? ''
        ));
        exit;
    }

    if ($method === "DELETE" && $id) {
        echo json_encode($db->hapus_servis($id));
        exit;
    }

    echo json_encode(["error" => "Method tidak dikenal pada /servis"]);
    exit;
}



// ================================================================
//                          DETAIL SERVIS
// ================================================================
if ($resource === "detail") {

    if ($method === "GET" && $id) {
        echo json_encode($db->tampil_detail_by_id($id));
        exit;
    }

    if ($method === "POST") {
        echo json_encode($db->tambah_detail(
            $input['servis_id'] ?? '',
            $input['deskripsi_tindakan'] ?? '',
            $input['biaya'] ?? '',
            $input['tanggal_update'] ?? '',
            $input['admin_id'] ?? ''
        ));
        exit;
    }

    if ($method === "PUT" && $id) {
        echo json_encode($db->ubah_detail(
            $id,
            $input['deskripsi_tindakan'] ?? '',
            $input['biaya'] ?? ''
        ));
        exit;
    }

    if ($method === "DELETE" && $id) {
        echo json_encode($db->hapus_detail($id));
        exit;
    }

    echo json_encode(["error" => "Method tidak dikenal pada /detail"]);
    exit;
}



// ================================================================
// DEFAULT — RESOURCE TIDAK DITEMUKAN
// ================================================================
echo json_encode(["error" => "Resource tidak ditemukan"]);
exit;

?>
