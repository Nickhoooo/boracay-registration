
<?php 
    session_start();
    include("database.php");
    $result = $conn->query("SELECT * FROM users ORDER BY id DESC");

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
        height: 100dvh;
        padding: 0;
        margin: 0;
        background-image: url('https://images.unsplash.com/photo-1668090509106-342502f62adc?q=80&w=1470&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D');
        background-size: cover; 
        background-repeat: no-repeat; 
        background-position: center; 
        display: flex;
        flex-direction: column;
        font-family: 'Poppins', sans-serif;
        gap: 20px;
    }
    .header{
        width: auto;
        height: 100px;
        background-color: rgba(255, 255, 255, 0.7);
        display: flex;
        align-items: center;
    }
    .header p{
        margin: 0;
        padding-left: 30px;
        font-weight: 500;
        font-size: 30px;
    }
    .header img{
        height: 50px;
        padding-left: 20px;
    }
    .main-container{
        height: 400px;
        width: 700px;
        background-color: rgba(255, 255, 255, 0.7);
        border-radius: 30px;
        margin-left: 50px;
        margin-top: 100px;
    }
    .header button{
        height: 30px;
        width: 100px;
        background-color: rgba(59, 95, 68, 0.33);
        border-radius: 20px;
        border: none;
        margin-left: 30px;
        cursor: pointer;
        transition: all 0.3s ease-in-out; 
    }
    .header button:hover{
        background-color: #2a3536ff; 
        transform: scale(1.05); 
        color: whitesmoke;
    }
    </style>
</head>
<body>
    <div class="header">
        <img src="components/user (5).png" alt="">
        <p>Admin Panel</p>
    <form action="index.php" method="POST">
        <button class="logout-btn" type="submit">Logout</button>
    </form>
    </div>
    <div class="main-container">
        <table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Phone Number</th>
        <th>Time Slot</th>
        <th>Registered At</th>
    </tr>
    </div>
</body>
</html>

<?php while($row = $result->fetch_assoc()): ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['user'] ?></td>
    <td><?= $row['email'] ?></td>
    <td><?= $row['phone_number'] ?></td>
    <td><?= $row['time_slot'] ?></td>
    <td><?= $row['time'] ?? '-' ?></td>
</tr>
<?php endwhile; ?>

</table>

<?php
$conn->close();
?>

