<!DOCTYPE html>
<html lang="en">
    <head>
    <style>
        html{
            background-image: url(https://waitro.org/wp-content/uploads/ICT.png);
            background-repeat: no-repeat;
            background-size: cover;
        }
        h1 {
            text-align: center;
            background-color: rgba(255, 255, 255, 0.6);
            backdrop-filter: blur(4px);
            margin-left: 400px;
            margin-right: 400px;
            padding: 10px;
        }
        table{
            margin-left: 5%;
            border-collapse: collapse;
            width: 90%;
        }
        th {
            border: 1px solid black;
            padding: 15px;
            font-size: larger;
            text-align: center;
            background-color: rgba(180, 220, 240, 0.9);
        }
        td, tr {
            border: 1px solid black;
            padding: 10px;
            text-align: center;
            background-color: rgba(255, 255, 255, 0.6);
            backdrop-filter: blur(4px);
        }
    </style>
        <title>
            registraton
        </title>
        <h1> REGISTER USER </h1>
    </head>
    <body>
        <table>
            <tr>
                <th style="width: 50px;">Reg.ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Date of Birth</th>
                <th style="width: 180px;">Email ID</th>
                <th>Mobile Number</th>
            </tr>
        <?php
            $host = "localhost";
            $user = "root";
            $password = "";
            $db = "registration_form";
            $conn = mysqli_connect($host,$user,$password,$db);
            if(!$conn) {
                die('Connection failed:'. mysqli_connect_error());
            }
            else {
                $SELECT = "SELECT Reg_ID, FirstName, LastName, DateofBirth, Email_ID, MobileNumber FROM registration";
                $result = $conn->query($SELECT);
            }

            if ($result && $result->num_rows>0){
                while ($row = $result->fetch_assoc()){
            ?>
                <tr>
                    <td><?php echo $row['Reg_ID']; ?></td>
                    <td><?php echo $row['FirstName']; ?></td>
                    <td><?php echo $row['LastName']; ?></td>
                    <td><?php echo $row['DateofBirth']; ?></td>
                    <td><?php echo $row['Email_ID']; ?></td>
                    <td><?php echo $row['MobileNumber']; ?></td>
                </tr>
            <?php
                }
            }
            ?>
        </table>
    </body>
</html>