<?php
require "registerdbcon.php";

error_reporting(E_ALL);
ini_set('display_errors', 1);

$name = $_POST['name'];

// Fetch existing data before updating
$sql_fetch = "SELECT * FROM `workexp` WHERE `name` = ?";
$stmt = $conn->prepare($sql_fetch);
$stmt->bind_param("s", $name);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();

    // Use existing values if new ones are not provided
    $year = !empty($_POST['year']) ? $_POST['year'] : $row['year'];
    $companyname = !empty($_POST['companyname']) ? $_POST['companyname'] : $row['companyname'];
    $role = !empty($_POST['role']) ? $_POST['role'] : $row['role'];
    $referrals = !empty($_POST['referrals']) ? $_POST['referrals'] : $row['referrals'];
     $internduration = !empty($_POST['internduration']) ? $_POST['internduration'] : $row['internduration'];
     $interncomp = !empty($_POST['interncomp']) ? $_POST['interncomp'] : $row['interncomp'];


    // Update the record
    $sql = "UPDATE `workexp` SET 
            `year` = ?, 
            `companyname` = ?, 
            `role` = ?, 
            `referrals` = ?,
            `internduration` = ?,
            `interncomp` = ?
            WHERE `name` = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssss", $year, $companyname, $role, $referrals, $internduration, $interncomp, $name);

    if ($stmt->execute()) {
        echo "Record updated successfully!";
        $conn->close();
        header("Location: searchquery.php"); // ✅ Redirect to avoid errors
        exit();
    } else {
        echo "Error updating record: " . $conn->error;
    }
} else {
    // Insert new record if the user doesn't exist
    $year = $_POST['year'];
    $companyname = $_POST['companyname'];
    $role = $_POST['role'];
    $referrals = $_POST['referrals'];
    $internduration = $_POST['internduration'];
    $interncomp = $_POST['interncomp'];

    $sql = "INSERT INTO `workexp` (`year`, `companyname`, `role`, `name`, `referrals`, `internduration`, `interncomp`) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $year, $companyname, $role, $name, $referrals, $internduration, $interncomp);

    if ($stmt->execute()) {
        echo "New record created successfully!";
        $conn->close();
        header("Location: searchquery.php"); // ✅ Redirect to avoid errors
        exit();
    } else {
        echo "Error inserting record: " . $conn->error;
    }
}

$conn->close();
?>
