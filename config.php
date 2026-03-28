<?php
$conn = mysqli_connect("localhost", "root", "", "minpro2_pbw");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>