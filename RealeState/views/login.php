<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'homs');

// Check database connection
if ($conn->connect_error) {
    die("<script>alert('Database connection failed: " . $conn->connect_error . "');</script>");
}


if(isset($_POST['login'])){
  $username=mysqli_real_escape_string($conn,$_POST['login_email']);
  $pass=mysqli_real_escape_string($conn,$_POST['login_password']);
  $login=mysqli_query($conn,"SELECT*FROM users WHERE email='$username' AND password='$pass'");
  $countresult=mysqli_num_rows($login);
  $result=mysqli_fetch_array($login);
  if($countresult>0){
      $_SESSION['user_id'] = $result[0];
      $_SESSION['full_name'] = $result[1]; 
      $_SESSION['email'] = $result[2];
      $_SESSION['password'] = $result[3];
      $_SESSION['user_role'] = $result[4];
      $_SESSION['userphoto'] = $result[5];
      

      echo '<script>alert("Login Successfull");</script>';
      echo '<script> window.location.href="dashboard.php"</script>';
  }
  else{
      echo '<script>alert("Invalid Username Or Password Please Try Again");</script>';
      echo '<script> window.location.href="login.php"</script>';
  }
  
  
      
  
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login and Register</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f8f9fa;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .container {
            background: #fff;
            width: 400px;
            border-radius: 12px;
            box-shadow: 0px 4px 20px rgba(0, 0, 0, 0.1);
            padding: 30px;
            text-align: center;
        }

        .container h1 {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .message {
            margin-bottom: 15px;
            padding: 10px;
            border-radius: 6px;
        }

        .error {
            background-color: #ffe6e6;
            color: #ff4d4d;
        }

        .success {
            background-color: #e6ffe6;
            color: #4dff4d;
        }

        .input-field {
            margin-bottom: 20px;
        }

        .input-field input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
        }

        .button {
            background: #007bff;
            color: white;
            border: none;
            padding: 10px 20px;
            font-size: 16px;
            font-weight: bold;
            border-radius: 6px;
            cursor: pointer;
            width: 100%;
        }

        .button:hover {
            background: #0056b3;
        }

        .link {
            margin-top: 15px;
        }

        .link a {
            color: #007bff;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Login</h1>
        <?php if (isset($error_message)): ?>
            <div class="message error"><?php echo $error_message; ?></div>
        <?php endif; ?>
        <?php if (isset($success_message)): ?>
            <div class="message success"><?php echo $success_message; ?></div>
        <?php endif; ?>
        <form action="" method="POST">
            <div class="input-field">
                <input type="email" name="login_email" placeholder="Enter your email" required>
            </div>
            <div class="input-field">
                <input type="password" name="login_password" placeholder="Enter your password" required>
            </div>
            <button type="submit" name="login" class="button">Login</button>
        </form>
        <div class="link">
         
        </div>
        
            
            
        </form>
    </div>
</body>
</html>
