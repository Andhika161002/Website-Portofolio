<?php
// koneksi ke databaste
$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "andhika"
);
function query ($query)
{
    global $conn;
    $result = mysqli_query ($conn, $query);
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)){
        $rows[]=$row;
    }
    return $rows;
}
function tambah($data)
{
    global $conn;
    $npm = $data["npm"];
    $nama = $data["nama"];
    $email = $data["email"];
    $jurusan = $data["jurusan"];
    $gambar = upload();
    if (!$gambar){
        return false;
    }

    $query = "INSERT INTO mahasiswa (npm, nama, email, jurusan, gambar)
            VALUES ('$npm','$nama', '$email', '$jurusan', '$gambar' )";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}
function hapus($id)
{
    global $conn;
    mysqli_query($conn,"DELETE FROM mahasiswa WHERE id = $id");
    return mysqli_affected_rows($conn);
}
function ubah($data)
{
    global $conn;
    $id=$data['id'];
    $npm = $data["npm"];
    $nama = $data["nama"];
    $email = $data["email"];
    $jurusan = $data["jurusan"];
    $gambarLama = $data["gambarLama"];
    if ($_FILES['gambar']['error']===4){
        $gambar=$gambarLama;
    }else{
        $gambar=upload();
    }

    $query ="UPDATE mahasiswa SET
        nama='$nama',
        npm='$npm',
        email='$email',
        jurusan='$jurusan',
        gambar='$gambar'
        WHERE id = $id
    ";
    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

function upload()
{
    $namaFile=$_FILES['gambar']['name'];
    $ukuranFile=$_FILES['gambar']['size'];
    $error=$_FILES['gambar']['error'];
    $tmpName=$_FILES['gambar']['tmp_name'];

if ($error === 4){
    echo"<script>alert('pilih gambar terlebih dahulu');</script>";
    return false;
}
$ekstensiValid=['jpg', 'jpeg', 'png'];
$ekstensiFile=strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));
if (!in_array($ekstensiFile, $ekstensiValid)){
    echo "<script>alert('yang anda upload bukan gambar');</script>";
    return false;
}
if ($ukuranFile > 5000000){
    echo "<script>alert('ukuran file terlalu besar');</script>";
}

$namaFileBaru=uniqid() . '.' . $ekstensiFile;
move_uploaded_file($tmpName, 'img/'. $namaFileBaru);
return $namaFileBaru;
}