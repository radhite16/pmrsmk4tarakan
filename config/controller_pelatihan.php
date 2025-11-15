<?php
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
?>