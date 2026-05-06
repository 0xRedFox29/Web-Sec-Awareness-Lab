<?php
$conn = mysqli_connect("localhost", "root", "root", "db_newsweb_edu");

// Fungsi sederhana simulasi JWT (Base64 Encode) untuk edukasi
function generateJWT($data) {
    return base64_encode(json_encode($data));
}
?>