<?php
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

?>