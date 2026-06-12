<?php
include 'koneksi.php';

$full_name        = trim($_POST['full_name'] ?? '');
$email            = trim($_POST['email'] ?? '');
$phone_number     = trim($_POST['phone_number'] ?? '');
$course_id        = (int) ($_POST['course_id'] ?? 0);
$participant_count = (int) ($_POST['participant_count'] ?? 0);

// Fetch unit_price from courses table
$course_query = mysqli_query($conn, "SELECT price FROM courses WHERE id = $course_id");
$course       = mysqli_fetch_assoc($course_query);
$unit_price   = $course['price'] ?? 0;

$sql = "INSERT INTO registrations (full_name, email, phone_number, course_id, participant_count, unit_price) 
        VALUES (
            '$full_name',
            '$email',
            '$phone_number',
            '$course_id',
            '$participant_count',
            '$unit_price'
        )";

$query = mysqli_query($conn, $sql);

header("Location: index.php");
exit;
