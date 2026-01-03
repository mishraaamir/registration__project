<!DOCTYPE html>
<html>
    <head>
        <style>
            html {
                background-image: url(https://waitro.org/wp-content/uploads/ICT.png);
                background-repeat: no-repeat;
                background-size: cover;
            }
            .submit {
                border: 1px solid black;
                text-align: center;
                margin-top: 200px;
                margin-left: 400px;
                margin-right: 400px;
                padding: 20px;
                width: 400px;
                font-size: larger;
                color: green;
                background-color: rgba(255, 255, 255, 80%);
            }
            .error {
                border: 1px solid black;
                text-align: center;
                margin-top: 200px;
                margin-left: 400px;
                margin-right: 400px;
                padding: 20px;
                width: 500px;
                font-size: larger;
                color: red;
                background-color: rgba(255, 255, 255, 80%);
            }
        </style>
    </head>
<?php
$firstName = $_POST['firstName'];
$lastName = $_POST['lastName'];
$dateOfBirth = $_POST['dateOfBirth'];
$email = $_POST['Email_ID'];
$mobileNumber = $_POST['mobileNumber'];

$host = "localhost";
$user = "root";
$password = "";
$db = "registration_form";
$conn = mysqli_connect($host,$user,$password,$db);

    if(!$conn) {
        die('Connection failed:'. mysqli_connect_error());
    }
    else {
        $SELECT = "SELECT Email_ID, MobileNumber From registration WHERE Email_ID = ? OR MobileNumber = ? Limit 1";
        $stmt = $conn->prepare($SELECT);
        $stmt->bind_param("ss", $email, $mobileNumber);
        $stmt->execute();
        $stmt->store_result();
        $rnum = $stmt->num_rows;

        if($rnum==0){
            $stmt->close();
            $INSERT = "INSERT INTO registration (FirstName, LastName, DateofBirth, Email_ID, MobileNumber) VALUES (?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($INSERT);
            $stmt->bind_param("sssss", $firstName, $lastName, $dateOfBirth, $email, $mobileNumber);
            $stmt->execute();

            echo "<div class='submit'>YOUR FORM HAS BEEN SUBMITTED SUCCESSFULLY....!</div>";
        }
        else {
            echo "<div class='error'>THIS EMAIL OR MOBILE NUMBER IS ALREADY REGISTERED; USE A DIFFERENT EMAIL OR PHONE NUMBER AND TRY AGAIN.....!</div>";
        }
        $stmt->close();
        $conn->close();
    }
?>