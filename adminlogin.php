<?php
session_start();

if(!isset($_SESSION['id'])){
    include 'connect.php';

    if (isset($_POST['login'])) {
        $email = $_POST['semail'];
        $password = $_POST['spassword'];

        // Use prepared statements to prevent SQL injection
        $sql = "SELECT * FROM user WHERE email=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        // Check if any rows were returned
        if($result->num_rows > 0) {
            $row = $result->fetch_assoc();

            // Verify the password against the hashed password
            if (password_verify($password, $row['password'])) {

                // Check the role of the user
                $_SESSION["id"] = $row['id'];
                $_SESSION["role"] = $row['role'];

                if ($row['role'] == 'admin') {
                  $_SESSION['message']="Admin login successfully";
                    echo "<script>
                            alert('Admin Login successful!');
                            window.location.href = 'admin.php';
                          </script>";
                    exit();
                } else {
                  $_SESSION['message']="Agent login successfully";
                    echo "<script>
                            alert('Agent Login successful!');
                            window.location.href = 'admin.php';
                          </script>";
                    exit();
                }
            } else {
                echo "<script>
                        alert('Invalid password');
                        window.location.href = 'adminlogin.php';
                      </script>";
                exit();
            }
        } else {
            echo "<script>
                    alert('Invalid email or user does not exist');
                    window.location.href = 'adminlogin.php';
                  </script>";
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Form  </title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap');
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }
    body {
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      background: lightslategray;
    }
    .wrapper {
      position: relative;
      width: 400px;
      height: 500px;
      background: #b49d86;
      border-radius: 20px;
      padding: 40px;
      overflow: hidden;
    }
        .form-wrapper {
      display: flex;
      justify-content: center;
      align-items: center;
      width: 100%;
      height: 100%;
      transition: 1s ease-in-out;
    }
    .wrapper.active .form-wrapper.sign-in {
      transform: translateY(-450px);
    }
    .wrapper .form-wrapper.sign-up {
      position: absolute;
      top: 450px;
      left: 0;
    }
    .wrapper.active .form-wrapper.sign-up {
      transform: translateY(-450px);
    }
    h2 {
      font-size: 30px;
      color: #070505;
      text-align: center;
    }
    .input-group {
      position: relative;
      margin: 30px 0;
      border-bottom: 2px solid #1d1818;
    }
    .input-group label {
      position: absolute;
      top: 50%;
      left: 5px;
      transform: translateY(-50%);
      font-size: 16px;
      color: #0c0707;
      pointer-events: none;
      transition: .5s;
    }
    .input-group select {
    width: 320px;
    height: 40px;
    font-size: 16px;
    color: #0e0a0a;
    padding: 0 5px;
    background: transparent;
    border: none;
    outline: none;
    appearance: none; /* Remove default arrow */
    background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 10 10"><polygon points="0,0 10,0 5,5" fill="%230e0a0a"/></svg>'); /* Custom arrow */
    background-repeat: no-repeat;
    background-position: right 10px center;
}
.input-group select:focus {
    outline: none;
}
.input-group select:focus ~ label,
.input-group select:valid ~ label {
    top: -5px;
}
    .input-group input {
      width: 320px;
      height: 40px;
      font-size: 16px;
      color: #0e0a0a;
      padding: 0 5px;
      background: transparent;
      border: none;
      outline: none;
    }
    .input-group input:focus~label,
    .input-group input:valid~label {
      top: -5px;
    }
    .remember {
      margin: -5px 0 15px 5px;
    }
    .remember label {
      color: #110f0f;
      font-size: 14px;
    }
    .remember label input {
      accent-color: #0ef;
    }
    button {
      position: relative;
      width: 100%;
      height: 40px;
      background: #0ef;
      box-shadow: 0 0 10px #0ef;
      font-size: 16px;
      color: #000;
      font-weight: 500;
      cursor: pointer;
      border-radius: 30px;
      border: none;
      outline: none;
    }
    .signUp-link {
      font-size: 14px;
      text-align: center;
      margin: 15px 0;
    }
    .signUp-link p {
      color: #141212;
    }
    .signUp-link p a {
      color: rgb(110, 4, 114);
      text-decoration: none;
      font-weight: 500;
    }
    .signUp-link p a:hover {
      text-decoration: underline;
    }
    
  </style>
</head>
<body>
<div class="wrapper">
    <div class="form-wrapper sign-in">
      <form method="post"  >
        <h2>Admin/Agent Login</h2>
        <div class="input-group">
          <input type="text" name="semail" id="name" required>
          <label for="">Email</label>
        </div>
        <div class="input-group">
          <input type="password" name="spassword" id="password" maxlength="8" required>
          <label for="">Password</label>
        </div>
        <!-- <div class="input-group">
            <select id="role" name="role" required>
                <option value="" disabled selected>Select Role</option>
                <option value="user">User </option>
                <option value="admin">Admin</option>
                <option value="agent">Agent</option>
            </select>
        </div> -->
        <button type="submit" name="login">Login</button>
        <div class="signUp-link">
          <p>Don't have an account? <a href="registers.php" class="signUpBtn-link">Register</a></p>
        </div>
        <script>
    // Check for error message and display alert
    <?php if (isset($_SESSION['error'])): ?>
        alert("<?php echo $_SESSION['error']; ?>");
        <?php unset($_SESSION['error']); // Clear the error message after displaying it ?>
    <?php endif; ?>

    // Check for success message and display alert
    <?php if (isset($_SESSION['message'])): ?>
        alert("<?php echo $_SESSION['message']; ?>");
        <?php unset($_SESSION['message']); // Clear the message after displaying it ?>
    <?php endif; ?>
</script>
        </body>
</html>
