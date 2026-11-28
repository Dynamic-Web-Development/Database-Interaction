<?php
session_start();
include_once('./db.php');
if (!isset($_SESSION['user'])) { header('Location: ./login.php'); exit; }
if ($_SESSION['user']['role'] != 'vendor') { header('Location: ./dashboard.php');
    exit; }
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    $vendor_id = (int) $_SESSION['user']['id'];
    $sql = "SELECT id FROM products WHERE id=$id AND vendor_id=$vendor_id";
    $res = mysqli_query($conn, $sql);
    if (mysqli_num_rows($res) > 0) {
        $res = mysqli_query($conn, "SELECT id FROM order_items WHERE product_id=$id");
        if (mysqli_num_rows($res) > 0) {
            mysqli_query($conn, "UPDATE products SET active=0 WHERE id=$id AND vendor_id=$vendor_id");
            $_SESSION['msg'] = 'Product archived to preserve order history.';
        } else {
            mysqli_query($conn, "DELETE FROM reviews WHERE product_id=$id");
            mysqli_query($conn, "DELETE FROM products WHERE id=$id AND vendor_id=$vendor_id");
            $_SESSION['msg'] = 'Product deleted.';
        }
    }
}
header('Location: ./list.php');
exit;
