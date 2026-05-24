<?php
session_start();
require_once("../db_connection.php");

$patient_id = $_SESSION['patient_id'] ?? null;
if (!$patient_id) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = $_POST;

    $first_name = $data['first_name'];
    $last_name = $data['last_name'];
    $city = $data['city'];
    $country = $data['country'];
    $dob = $data['dob'];
    $phone = $data['phone_number'];
    $email = $data['email'];
    $address = $data['address'];
    $blood_group = $data['blood_group'];
    $gender = $data['gender'];

    $update_query = $conn->prepare("UPDATE patients SET first_name=?, last_name=?, city=?, country=?, dob=?, phone_number=?, email=?, address=?, blood_group=?, gender=? WHERE patient_id=?");
    $update_query->bind_param("ssssssssssi", $first_name, $last_name, $city, $country, $dob, $phone, $email, $address, $blood_group, $gender, $patient_id);
    $update_query->execute();

    // Image upload
    if (!empty($_FILES['profile_image']['name'])) {
        $target_dir = "../../uploads/";
        $file_name = uniqid() . "_" . basename($_FILES["profile_image"]["name"]);
        $target_file = $target_dir . $file_name;

        if (move_uploaded_file($_FILES["profile_image"]["tmp_name"], $target_file)) {
            $conn->query("UPDATE patients SET profile_image='$file_name' WHERE patient_id=$patient_id");
        }
    }

    // Handle password update
    if (!empty($data['current_password']) && !empty($data['new_password'])) {
        $get_pass = $conn->prepare("SELECT password FROM patients WHERE patient_id=?");
        $get_pass->bind_param("i", $patient_id);
        $get_pass->execute();
        $result = $get_pass->get_result();
        $row = $result->fetch_assoc();

        if (password_verify($data['current_password'], $row['password'])) {
            if ($data['new_password'] === $data['confirm_password']) {
                $new_hashed = password_hash($data['new_password'], PASSWORD_DEFAULT);
                $conn->query("UPDATE patients SET password='$new_hashed' WHERE patient_id=$patient_id");
            } else {
                echo json_encode(['success' => false, 'message' => 'Passwords do not match.']);
                exit;
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Incorrect current password.']);
            exit;
        }
    }

    echo json_encode(['success' => true, 'message' => 'Profile updated successfully.']);
}
?>
