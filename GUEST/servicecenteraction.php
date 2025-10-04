<?php
include_once("../dboperation.php");
$obj = new dboperation();

if(isset($_POST['submit'])) {

    // Form data
    $name = $_POST['centername'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $district = $_POST['district'];
    $location = $_POST['location'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    // File uploads
    $image = $_FILES["image"]['name'];
    $image2 = $_FILES["proof"]['name'];
    $status = "pending";
    $date = date('Y-m-d');

    // Check if username already exists
    $sqlquery = "SELECT * FROM tbl_servicecenter WHERE username='$username'";
    $result = $obj->executequery($sqlquery);
    $rows = mysqli_num_rows($result);

    if($rows == 1) {
        echo "<script>alert('Username already exists!');window.location='index.php'</script>";
        exit;
    }

    // Upload files
    if(isset($_FILES['image']['tmp_name']) && isset($_FILES['proof']['tmp_name'])) {
        // Ensure unique filenames
        $imageFile = time().'_'.$image;
        $proofFile = time().'_'.$image2;

        move_uploaded_file($_FILES['image']['tmp_name'], "../upload/".$imageFile);
        move_uploaded_file($_FILES['proof']['tmp_name'], "../upload/".$proofFile);
    } else {
        $imageFile = '';
        $proofFile = '';
    }

    // Insert service center
    $sqlquery1 = "INSERT INTO tbl_servicecenter(name, image, email, phone, id_proof, district_id, location_id, username, password, status, reg_date)
                  VALUES('$name', '$imageFile', '$email', '$phone', '$proofFile', '$district', '$location', '$username', '$password', '$status', '$date')";

    $result1 = $obj->executequery($sqlquery1);

    if($result1 == 1) {
        // Send email notification
        $bodyContent = "Dear $name, your registration has been successfully completed. Your account is pending admin approval. You will be able to log in after approval.";
        $mailtoaddress = $email;
        require('phpmailer.php'); // Make sure this is configured correctly

        echo "<script>alert('Registration Successfully Completed!');window.location='index.php'</script>";
    } else {
        echo "<script>alert('Registration Failed!');window.location='company.php'</script>";
    }
}
?>
