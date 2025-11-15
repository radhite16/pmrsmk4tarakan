<?php
// ========================================
// CONTROLLER AKUN USER (Admin & Petugas)
// ========================================

// AMBIL SEMUA AKUN
function get_all_users()
{
    global $conn;
    $query = "SELECT * FROM users ORDER BY id DESC";
    $result = mysqli_query($conn, $query);
    
    $users = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $users[] = $row;
    }
    return $users;
}

// HITUNG TOTAL AKUN
function count_users()
{
    global $conn;
    $query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users");
    $data = mysqli_fetch_assoc($query);
    return $data['total'];
}

// AMBIL AKUN BY ID
function get_user_by_id($id)
{
    global $conn;
    $id = mysqli_real_escape_string($conn, $id);
    $query = "SELECT * FROM users WHERE id = '$id'";
    $result = mysqli_query($conn, $query);
    return mysqli_fetch_assoc($result);
}

// TAMBAH AKUN
function create_user($data)
{
    global $conn;

    $username     = mysqli_real_escape_string($conn, $data['username']);
    $password     = password_hash($data['password'], PASSWORD_DEFAULT); // Hash password
    $role         = mysqli_real_escape_string($conn, $data['role']);
    $nama_lengkap = mysqli_real_escape_string($conn, $data['nama_lengkap']);

    $query = "INSERT INTO users (username, password, role, nama_lengkap, created_at)
              VALUES ('$username', '$password', '$role', '$nama_lengkap', NOW())";

    if (mysqli_query($conn, $query)) {
        return mysqli_affected_rows($conn);
    }

    return 0;
}

// UPDATE AKUN
function update_user($id, $data)
{
    global $conn;

    $id           = mysqli_real_escape_string($conn, $id);
    $username     = mysqli_real_escape_string($conn, $data['username']);
    $role         = mysqli_real_escape_string($conn, $data['role']);
    $nama_lengkap = mysqli_real_escape_string($conn, $data['nama_lengkap']);

    // Jika password ingin diubah
    if (!empty($data['password'])) {
        $password = password_hash($data['password'], PASSWORD_DEFAULT); // Hash password
        $password_query = ", password = '$password'";
    } else {
        $password_query = "";
    }

    $query = "UPDATE users SET 
                username = '$username',
                role = '$role',
                nama_lengkap = '$nama_lengkap'
                $password_query
              WHERE id = '$id'";

    if (mysqli_query($conn, $query)) {
        return mysqli_affected_rows($conn);
    }

    return 0;
}

// HAPUS AKUN
function delete_user($id)
{
    global $conn;

    // Amankan input ID
    $id = mysqli_real_escape_string($conn, $id);

    // Query hapus
    $query = "DELETE FROM users WHERE id = '$id'";

    // Eksekusi query
    if (mysqli_query($conn, $query)) {
        return mysqli_affected_rows($conn); // Berhasil dihapus
    }

    return 0; // Gagal
}

?>