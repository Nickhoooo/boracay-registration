<?php 
include("database.php");
session_start();


$valid_user = "nicojay";
$valid_password = "123";

$error = "";


if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $username = $_POST['username'] ?? "";
    $password = $_POST['password'] ?? "";


    if ($username == $valid_user && $password == $valid_password) {
        $_SESSION['user'] = $username;
        header("Location: admin.php");
        exit;
    } else {
        $error = "1";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>

       body {
        height: 100dvh;
        padding: 0;
        margin: 0;
        background-image: url('https://images.unsplash.com/photo-1668090509106-342502f62adc?q=80&w=1470&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D');
        background-size: cover; /* makes it cover the entire screen */
        background-repeat: no-repeat; /* avoids tiling */
        background-position: center; /* centers the image */
        display: flex;
        justify-content: center;
        align-items: center;
        font-family: 'Poppins', sans-serif;
        gap: 20px;
    }

    .left-container{
        height: 500px;
        width: 500px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 10px; 
        gap: 10px;
    }

.left-container button {
        width: 100px;
        height: 30px;
        font-size: 11px;
        border-radius: 15px;
        border: none;
        background-color: #4a737c;
        color: whitesmoke;
        cursor: pointer;
        transition: all 0.3s ease-in-out; 
    }

.left-container button:hover {
        background-color: #2a3536ff; 
        transform: scale(1.05); 
    }

    .left-container p{
        font-weight: 700px;
        margin: 0;
        font-size: 30px;
        color: #2c4449ff;
    }

     .right-container form{
        height: 500px;
        width: 400px;
        border-radius: 20px;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 10px;
        background-color: rgba(255, 255, 255, 0.7);
     }

     .right-container input, select{
        width: 300px;
        border-radius: 20px;
        height: 40px;
        margin-top: 20px;
        padding-left: 10px;
        border: none;
    
     }

     .right-container p{
        text-align: center;
        font-weight: 700px;
        font-size: 30px;
     }

     .Admin-Login{
        position: fixed;
        height: 200px;
        width: 300px;
        border: solid;
        display: none;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        gap: 10px;
        border-radius: 20px;
     }
     .Admin-Login p{
        text-align: center;
     }
     .Admin-Login input{
        width: 250px;
        height: 20px;
        border-radius: 20px;
        border: none;
        padding-left: 10px;
     }
     .Admin-Login form{
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        gap: 10px;
     }

    </style>
</head>
<body>


    <div class="left-container">
        <div id="ForOpen">
            <p>Admin Log-in</p>
            <button id="openBtn">LOGIN</button>
        </div>
        
        <div class="Admin-Login" id="Admin-Login">
            <form action="" method="POST">
                <p>Admin Panel</p>
                <input type="text" name="username" placeholder="Username">
                <input type="password" name="password" placeholder="Password">
                <button id="">Submit</button>
            </form>
            
         
        </div>
    </div>

    <div class="right-container">
       <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
    <p>Register</p>
    <input type="text" name="user" placeholder="user" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="text" name="phone_number" placeholder="Phone Number" required>
    <select name="time_slot" required>
        <option value="Morning">Morning</option>
        <option value="Afternoon">Afternoon</option>
        <option value="Evening">Evening</option>
    </select>
    <input type="submit" name="submit" value="submit" style="background-color: #4a737c; color:aliceblue;">
</form>

    </div>

    
</body>
<script>
    const openBtn = document.getElementById('openBtn');
    const AdminLogin = document.getElementById('Admin-Login');
    const ForOpen = document.getElementById('ForOpen');

    openBtn.addEventListener('click', ()=>{
        AdminLogin.style.display = 'flex';
        ForOpen.style.display = 'none';
    })

</script>
</html>


<?php
include ("database.php");

if($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $user = isset($_POST['user']) ? mysqli_real_escape_string($conn, $_POST['user']) : '';
    $email = isset($_POST['email']) ? mysqli_real_escape_string($conn, $_POST['email']) : '';
    $phone_number = isset($_POST['phone_number']) ? mysqli_real_escape_string($conn, $_POST['phone_number']) : '';
    $time_slot = isset($_POST['time_slot']) ? mysqli_real_escape_string($conn, $_POST['time_slot']) : '';

    if(!empty($user) && !empty($email) && !empty($phone_number) && !empty($time_slot)) {
        $sql = "INSERT INTO users (user, email, phone_number, time_slot) VALUES ('$user', '$email', '$phone_number', '$time_slot')";
        if ($conn->query($sql) === TRUE){
            echo "<script>alert('Reservation submitted successfully!');</script>";
        } else {
            echo "Error: " . $conn->error;
        }
    } else {
        echo "<script>alert('Please fill all fields');</script>";
    }
}

mysqli_close($conn);
?>

