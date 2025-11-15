<?php
// 2. FUNGSI LOGIN
function do_login($username, $password)
{
    global $conn;
    
    $username = mysqli_real_escape_string($conn, $username);
    $password = mysqli_real_escape_string($conn, $password);
    
    $query = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
    $result = mysqli_query($conn, $query);
    
    if (mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result);
        
        // Set session
        $_SESSION['login'] = true;
        $_SESSION['id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
        $_SESSION['role'] = $user['role'];
        
        return true;
    }
    
    return false;

// ========================================
// CONTROLLER ANGGOTA PMR
// ========================================

// AMBIL SEMUA ANGGOTA
function get_all_anggota()
{
    global $conn;
    $query = "SELECT * FROM anggota ORDER BY id DESC";
    $result = mysqli_query($conn, $query);
    
    $anggota = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $anggota[] = $row;
    }
    return $anggota;
}

// HITUNG TOTAL ANGGOTA
function count_anggota()
{
    global $conn;
    $query = "SELECT COUNT(*) as total FROM anggota";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    return $row['total'];
}

// AMBIL ANGGOTA BY ID
function get_anggota_by_id($id)
{
    global $conn;
    $id = mysqli_real_escape_string($conn, $id);
    $query = "SELECT * FROM anggota WHERE id = '$id'";
    $result = mysqli_query($conn, $query);
    return mysqli_fetch_assoc($result);
}

// TAMBAH ANGGOTA
function create_anggota($data)
{
    global $conn;
    
    $nama = mysqli_real_escape_string($conn, $data['nama']);
    $jenis_kelamin = mysqli_real_escape_string($conn, $data['jenis_kelamin']);
    $kelas = mysqli_real_escape_string($conn, $data['kelas']);
    $tanggal_lahir = mysqli_real_escape_string($conn, $data['tanggal_lahir']);
    $alamat_rumah = mysqli_real_escape_string($conn, $data['alamat_rumah']);
    $nomor_telpon = mysqli_real_escape_string($conn, $data['nomor_telpon']);
    
    $query = "INSERT INTO anggota (nama, jenis_kelamin, kelas, tanggal_lahir, alamat_rumah, nomor_telpon) 
              VALUES ('$nama', '$jenis_kelamin', '$kelas', '$tanggal_lahir', '$alamat_rumah', '$nomor_telpon')";
    
    if (mysqli_query($conn, $query)) {
        return mysqli_affected_rows($conn);
    }
    
    return 0;
}

// UPDATE ANGGOTA
function update_anggota($id, $data)
{
    global $conn;
    
    $id = mysqli_real_escape_string($conn, $id);
    $nama = mysqli_real_escape_string($conn, $data['nama']);
    $jenis_kelamin = mysqli_real_escape_string($conn, $data['jenis_kelamin']);
    $kelas = mysqli_real_escape_string($conn, $data['kelas']);
    $tanggal_lahir = mysqli_real_escape_string($conn, $data['tanggal_lahir']);
    $alamat_rumah = mysqli_real_escape_string($conn, $data['alamat_rumah']);
    $nomor_telpon = mysqli_real_escape_string($conn, $data['nomor_telpon']);
    
    $query = "UPDATE anggota SET 
              nama = '$nama',
              jenis_kelamin = '$jenis_kelamin',
              kelas = '$kelas',
              tanggal_lahir = '$tanggal_lahir',
              alamat_rumah = '$alamat_rumah',
              nomor_telpon = '$nomor_telpon'
              WHERE id = '$id'";
    
    if (mysqli_query($conn, $query)) {
        return mysqli_affected_rows($conn);
    }
    
    return 0;
}

// HAPUS ANGGOTA
function delete_anggota($id)
{
    global $conn;
    
    $id = mysqli_real_escape_string($conn, $id);
    $query = "DELETE FROM anggota WHERE id = '$id'";
    
    if (mysqli_query($conn, $query)) {
        return mysqli_affected_rows($conn);
    }
    
    return 0;
}
// ========================================
// CONTROLLER PELATIHAN & SERTIFIKASI PMR
// ========================================

// AMBIL SEMUA PELATIHAN
function get_all_pelatihan()
{
    global $conn;
    $query = "SELECT * FROM pelatihan_sertifikasi ORDER BY id DESC";
    $result = mysqli_query($conn, $query);
    
    $pelatihan = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $pelatihan[] = $row;
    }
    return $pelatihan;
}

// HITUNG TOTAL PELATIHAN
function count_pelatihan()
{
    global $conn;
    $query = "SELECT COUNT(*) as total FROM pelatihan_sertifikasi";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    return $row['total'];
}

// AMBIL PELATIHAN BY ID
function get_pelatihan_by_id($id)
{
    global $conn;
    $id = mysqli_real_escape_string($conn, $id);
    $query = "SELECT * FROM pelatihan_sertifikasi WHERE id = '$id'";
    $result = mysqli_query($conn, $query);
    return mysqli_fetch_assoc($result);
}

// TAMBAH PELATIHAN
function create_pelatihan($data)
{
    global $conn;
    
    $nama_anggota = mysqli_real_escape_string($conn, $data['nama_anggota']);
    $jenis_pelatihan = mysqli_real_escape_string($conn, $data['jenis_pelatihan']);
    $tahun_pelatihan = mysqli_real_escape_string($conn, $data['tahun_pelatihan']);
    $jenis_sertifikasi = mysqli_real_escape_string($conn, $data['jenis_sertifikasi']);
    
    $query = "INSERT INTO pelatihan_sertifikasi (nama_anggota, jenis_pelatihan, tahun_pelatihan, jenis_sertifikasi) 
              VALUES ('$nama_anggota', '$jenis_pelatihan', '$tahun_pelatihan', '$jenis_sertifikasi')";
    
    if (mysqli_query($conn, $query)) {
        return mysqli_affected_rows($conn);
    }
    
    return 0;
}

// UPDATE PELATIHAN
function update_pelatihan($id, $data)
{
    global $conn;
    
    $id = mysqli_real_escape_string($conn, $id);
    $nama_anggota = mysqli_real_escape_string($conn, $data['nama_anggota']);
    $jenis_pelatihan = mysqli_real_escape_string($conn, $data['jenis_pelatihan']);
    $tahun_pelatihan = mysqli_real_escape_string($conn, $data['tahun_pelatihan']);
    $jenis_sertifikasi = mysqli_real_escape_string($conn, $data['jenis_sertifikasi']);
    
    $query = "UPDATE pelatihan_sertifikasi SET 
              nama_anggota = '$nama_anggota',
              jenis_pelatihan = '$jenis_pelatihan',
              tahun_pelatihan = '$tahun_pelatihan',
              jenis_sertifikasi = '$jenis_sertifikasi'
              WHERE id = '$id'";
    
    if (mysqli_query($conn, $query)) {
        return mysqli_affected_rows($conn);
    }
    
    return 0;
}

// HAPUS PELATIHAN
function delete_pelatihan($id)
{
    global $conn;
    
    $id = mysqli_real_escape_string($conn, $id);
    $query = "DELETE FROM pelatihan_sertifikasi WHERE id = '$id'";
    
    if (mysqli_query($conn, $query)) {
        return mysqli_affected_rows($conn);
    }
    
    return 0;
}
// ========================================
// CONTROLLER KOMPETISI PMR
// ========================================

// AMBIL SEMUA KOMPETISI
function get_all_kompetisi()
{
    global $conn;
    $query = "SELECT * FROM kompetisi ORDER BY id DESC";
    $result = mysqli_query($conn, $query);
    
    $kompetisi = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $kompetisi[] = $row;
    }
    return $kompetisi;
}

// HITUNG TOTAL KOMPETISI
function count_kompetisi()
{
    global $conn;
    $query = "SELECT COUNT(*) as total FROM kompetisi";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    return $row['total'];
}

// AMBIL KOMPETISI BY ID
function get_kompetisi_by_id($id)
{
    global $conn;
    $id = mysqli_real_escape_string($conn, $id);
    $query = "SELECT * FROM kompetisi WHERE id = '$id'";
    $result = mysqli_query($conn, $query);
    return mysqli_fetch_assoc($result);
}

// TAMBAH KOMPETISI
function create_kompetisi($data)
{
    global $conn;
    
    $nama_anggota = mysqli_real_escape_string($conn, $data['nama_anggota']);
    $nama_kompetisi = mysqli_real_escape_string($conn, $data['nama_kompetisi']);
    $tahun_kompetisi = mysqli_real_escape_string($conn, $data['tahun_kompetisi']);
    $prestasi_yang_digapai = mysqli_real_escape_string($conn, $data['prestasi_yang_digapai']);
    
    $query = "INSERT INTO kompetisi (nama_anggota, nama_kompetisi, tahun_kompetisi, prestasi_yang_digapai) 
              VALUES ('$nama_anggota', '$nama_kompetisi', '$tahun_kompetisi', '$prestasi_yang_digapai')";
    
    if (mysqli_query($conn, $query)) {
        return mysqli_affected_rows($conn);
    }
    
    return 0;
}

// UPDATE KOMPETISI
function update_kompetisi($id, $data)
{
    global $conn;
    
    $id = mysqli_real_escape_string($conn, $id);
    $nama_anggota = mysqli_real_escape_string($conn, $data['nama_anggota']);
    $nama_kompetisi = mysqli_real_escape_string($conn, $data['nama_kompetisi']);
    $tahun_kompetisi = mysqli_real_escape_string($conn, $data['tahun_kompetisi']);
    $prestasi_yang_digapai = mysqli_real_escape_string($conn, $data['prestasi_yang_digapai']);
    
    $query = "UPDATE kompetisi SET 
              nama_anggota = '$nama_anggota',
              nama_kompetisi = '$nama_kompetisi',
              tahun_kompetisi = '$tahun_kompetisi',
              prestasi_yang_digapai = '$prestasi_yang_digapai'
              WHERE id = '$id'";
    
    if (mysqli_query($conn, $query)) {
        return mysqli_affected_rows($conn);
    }
    
    return 0;
}

// HAPUS KOMPETISI
function delete_kompetisi($id)
{
    global $conn;
    
    $id = mysqli_real_escape_string($conn, $id);
    $query = "DELETE FROM kompetisi WHERE id = '$id'";
    
    if (mysqli_query($conn, $query)) {
        return mysqli_affected_rows($conn);
    }
    
    return 0;
}
}