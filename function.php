<?php
session_start();

// koneksi ke database simbs
$conn = mysqli_connect("localhost", "root", "", "simbs");
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

function query($sql) {
    global $conn;
    $res = mysqli_query($conn, $sql);
    $rows = [];
    while ($r = mysqli_fetch_assoc($res)) {
        $rows[] = $r;
    }
    return $rows;
}

// KATEGORI
function tambah_kategori($data) {
    global $conn;
    $nama = mysqli_real_escape_string($conn, trim($data['nama_kategori']));
    $sql = "INSERT INTO kategori (nama_kategori) VALUES ('$nama')";
    mysqli_query($conn, $sql);
    return mysqli_affected_rows($conn);
}

function ubah_kategori($data) {
    global $conn;
    $id = (int)$data['id_kategori'];
    $nama = mysqli_real_escape_string($conn, trim($data['nama_kategori']));
    $sql = "UPDATE kategori SET nama_kategori = '$nama' WHERE id_kategori = $id";
    mysqli_query($conn, $sql);
    return mysqli_affected_rows($conn);
}

function hapus_kategori($id) {
    global $conn;
    $id = (int)$id;

    mysqli_query($conn, "DELETE FROM kategori WHERE id_kategori = $id");
    return mysqli_affected_rows($conn);
}

// BUKU
function upload_gambar() {
    if (!isset($_FILES['gambar']) || $_FILES['gambar']['error'] === 4) {
        return null;
    }

    $namaFile = $_FILES['gambar']['name'];
    $ukuran = $_FILES['gambar']['size'];
    $tmp = $_FILES['gambar']['tmp_name'];

    $extValid = ['jpg','jpeg','png','gif'];
    $ext = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));
    if (!in_array($ext, $extValid)) {
        return false; 
    }
    if ($ukuran > 5 * 1024 * 1024) { 
        return false;
    }

    $newName = uniqid('img_') . '.' . $ext;
    $dest = __DIR__ . '/dist/assets/img/' . $newName;
    if (!is_dir(dirname($dest))) {
        mkdir(dirname($dest), 0755, true);
    }
    if (move_uploaded_file($tmp, $dest)) {
        return $newName;
    }
    return false;
}

function tambah_buku($data) {
    global $conn;
    $judul = mysqli_real_escape_string($conn, trim($data['judul']));
    $penulis = mysqli_real_escape_string($conn, trim($data['penulis']));
    $id_kategori = (int)$data['id_kategori'];

    $upload = upload_gambar();
    if ($upload === false) return -1; 
    $gambar = $upload ? $upload : "";

    $sql = "INSERT INTO buku (judul, penulis, gambar, id_kategori) VALUES ('$judul','$penulis','$gambar',$id_kategori)";
    mysqli_query($conn, $sql);
    return mysqli_affected_rows($conn);
}

function hapus_buku($id) {
    global $conn;
    $id = (int)$id;
    
    $row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT gambar FROM buku WHERE id_buku = $id"));
    if ($row && $row['gambar']) {
        $f = __DIR__ . '/dist/assets/img/' . $row['gambar'];
        if (file_exists($f)) unlink($f);
    }
    mysqli_query($conn, "DELETE FROM buku WHERE id_buku = $id");
    return mysqli_affected_rows($conn);
}

function ubah_buku($data) {
    global $conn;
    $id = (int)$data['id_buku'];
    $judul = mysqli_real_escape_string($conn, trim($data['judul']));
    $penulis = mysqli_real_escape_string($conn, trim($data['penulis']));
    $id_kategori = (int)$data['id_kategori'];

    
    $upload = upload_gambar();
    if ($upload === false) return -1;
    if ($upload) {
        
        $old = mysqli_fetch_assoc(mysqli_query($conn, "SELECT gambar FROM buku WHERE id_buku = $id"));
        if ($old && $old['gambar']) {
            $f = __DIR__ . '/dist/assets/img/' . $old['gambar'];
            if (file_exists($f)) unlink($f);
        }
        $gambar_sql = ", gambar = '".mysqli_real_escape_string($conn,$upload)."'";
    } else {
        $gambar_sql = "";
    }

    $sql = "UPDATE buku SET judul='$judul', penulis='$penulis', id_kategori=$id_kategori $gambar_sql WHERE id_buku = $id";
    mysqli_query($conn, $sql);
    return mysqli_affected_rows($conn);
}

/* ====================== AUTH ====================== */
function register_user($data) {
    global $conn;
    $username = strtolower(mysqli_real_escape_string($conn, trim($data['username'])));
    $email = strtolower(mysqli_real_escape_string($conn, trim($data['email'])));
    $password = $data['password'];

    
    $cek = mysqli_query($conn, "SELECT * FROM user WHERE username='$username' OR email='$email'");
    if (mysqli_fetch_assoc($cek)) return "exist";
    if (strlen($password) < 8) return "short";

    $hash = password_hash($password, PASSWORD_DEFAULT);
    mysqli_query($conn, "INSERT INTO user (username,email,password) VALUES ('$username','$email','$hash')");
    return mysqli_affected_rows($conn);
}

function login_user($data) {
    global $conn;
    $username = mysqli_real_escape_string($conn, trim($data['username']));
    $password = $data['password'];

    $res = mysqli_query($conn, "SELECT * FROM user WHERE username='$username' OR email='$username' LIMIT 1");
    $user = mysqli_fetch_assoc($res);
    if (!$user) return "nouser";
    if (!password_verify($password, $user['password'])) return "wrongpass";

    
    $_SESSION['user'] = [
        'id_user' => $user['id_user'],
        'username' => $user['username'],
        'email' => $user['email']
    ];
    return true;
}

function logout() {
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();
}

/* ====================== Utility ====================== */
function is_logged_in() {
    return isset($_SESSION['user']);
}
?>