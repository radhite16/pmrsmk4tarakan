<?php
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
?>