<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    include 'connect.php';

    if (isset($_POST['register'])) {
        $name = $_POST['sname'];
        $email = $_POST['semail'];
        $password = $_POST['spassword'];
        $address = $_POST['saddress'];
        $contact = $_POST['scontact'];
        $role = $_POST['role'];

        // Check if email already exists
        $stmt = $conn->prepare("SELECT * FROM user WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $_SESSION['error_message'] = "This email is already registered. Please use a different email.";
            echo "<script>alert('This email is already registered. Please use a different email.'); window.location='registers.php';</script>";
            exit();
        } else {
            $stmt = $conn->prepare("INSERT INTO user(name, email, password, address, contact, role) VALUES (?, ?, ?, ?, ?, ?)");
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt->bind_param("ssssss", $name, $email, $hashedPassword, $address, $contact, $role);

            if ($stmt->execute()) {
                $_SESSION['message'] = "Registration successful!";
                echo "<script>alert('Registration successful!'); window.location='agent.php';</script>";
                exit();
            } else {
                echo "Error: " . $stmt->error;
            }
        }

        $stmt->close();
    }
} else {
    echo "<script>window.location='agent.php';</script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title> Registration Form </title>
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
      height: 590px;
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

  <script>
    var registeredEmails = ["email"];

function validateEmail(email) {
    // Regular expression for validating an email
    var emailPattern = /^[a-zA-Z]{1,10}\d{3}@gmail\.com$/;
    return emailPattern.test(email);
}

    function validatePassword(password) {
        const hasUpperCase = /[A-Z]/.test(password);
        const hasLowerCase = /[a-z]/.test(password);
        const hasNumber = /[0-9]/.test(password);
        const hasSpecialChar = /[!@#$%^&*(),.?":{}|<>]/.test(password);
        const isValidLength = password.length <= 8;

        return hasUpperCase && hasLowerCase && hasNumber && hasSpecialChar && isValidLength;
        
    }

    function validateContact(contact) {
        // Regular expression for validating a 10-digit contact number
        var contactPattern = /^\d{10}$/;
        return contactPattern.test(contact);
    }

    function data(){
      var name = document.getElementById("name").value;
      var email = document.getElementById("email").value;
      var password = document.getElementById("password").value;
      var contact = document.getElementById("contact").value;

if (name == "" || email == "" || password == "" || contact == "") {
    alert("The fields should not be empty");
    return false;
} else if (!validateEmail(email)) {
    alert("Please enter a valid email address.");
    return false;
} else if (!validatePassword(password)) {
    alert("Password must contain at most 8 characters, including at least one uppercase letter, one lowercase letter, one number, and one special character.");
    return false;
} else if (!validateContact(contact)) {
    alert("Contact number must be a 10-digit number.");
    return false;
} else {
    return true;
}
}
    
  </script>
<div class="wrapper">
<div class="form-wrapper sign-up">
      <form method="post"  onsubmit="return data();"  >
        <h2>Register Agent</h2>
        <div class="input-group">
          <input type="text" name="sname" id="name" >
          <label for="">Username</label>
        </div>
        <div class="input-group">
          <input type="email" name="semail" id="email" >
          <label for="">Email</label>
        </div>
        <div class="input-group">
          <input type="password" name="spassword"  id="password" >
          <label for="">Password</label>
        </div>
        <div class="input-group">
          <input type="text" name="saddress"  id="address" >
          <label for="">Address</label>
        </div>
        <div class="input-group">
          <input type="number" name="scontact"  id="contact" >
          <label for="">Contact</label>
        </div>
        <div class="input-group">
            <select id="role" name="role" required>
                <option value="" disabled selected>Select Role</option>
            <option value="agent">Agent</option>
              </select>
        </div>
        <button type="submit" name="register">Register</button>
        <div class="signUp-link">
        <p><a href="agent.php">Back to Agents List</a></p>        </div>
      </form>
    </div>
    </div>
    <?php if (isset($_SESSION['error_message'])): ?>
    <script>
        alert("<?php echo addslashes($_SESSION['error_message']); ?>");
    </script>
    <?php unset($_SESSION['error_message']); ?>
<?php endif; ?>

  </body>
</html>
