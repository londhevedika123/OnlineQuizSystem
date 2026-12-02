<?php
session_start();
$action = isset($_GET['action']) ? $_GET['action'] : 'login';
?>
<?php include 'header.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?php echo ucfirst($action); ?> - Online Quiz</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
body {
    font-family: Arial, sans-serif;
    background: url('relo.jpg') no-repeat center center/cover;
    margin: 0;
    padding: 0;
    text-align: center;
}
header {
            padding: 24px 0 !important;   /* increase height */
            background: rgba(0, 0, 0, 0.6);
        }

        header nav ul li a {
            font-size: 24px !important;
            color: #101010ff !important;
        }
.form-container {
    width: 300px;
    background: rgba(255, 255, 255, 1);
    padding: 20px;
    margin: 100px auto;
    border-radius: 10px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
}
h2 { margin-bottom: 20px; }
.input-group { position: relative; margin: 10px 0; }
input[type="text"], input[type="password"] {
    width: 100%;
    padding: 10px 35px 10px 10px;
    border: 1px solid #ccc;
    border-radius: 4px;
    box-sizing: border-box;
}
.eye-toggle {
    position: absolute;
    top: 50%;
    right: 10px;
    transform: translateY(-50%);
    cursor: pointer;
    color: #555;
    font-size: 18px;
}
button {
    padding: 10px;
    width: 100%;
    background: #333;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 16px;
    margin-top: 10px;
}
button:hover { background: #555; }
p { margin-top: 10px; }
a { color: #333; text-decoration: none; font-weight: bold; }
a:hover { text-decoration: underline; }
</style>
</head>
<body>

<?php if ($action === 'login'): ?>
<div class="form-container">
    <h2>Login</h2>
    <form action="" method="POST">
        <div class="input-group">
            <input type="text" name="username" placeholder="Username" required>
        </div>
        <div class="input-group">
            <input type="password" id="loginPassword" name="password" placeholder="Password" required>
            <i class="fas fa-eye-slash eye-toggle" id="loginToggle"></i>
        </div>
        <button type="submit" name="login">Login</button>
    </form>
    <p>Don't have an account? <a href="reg_log.php?action=register">Register here</a></p>
</div>

<?php
if (isset($_POST['login'])) {
    $conn = new mysqli('localhost','root','','online_quiz');
    if($conn->connect_error) die("Connection failed: ".$conn->connect_error);

    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username='$username'";
    $result = $conn->query($sql);

    if($result->num_rows === 1){
        $row = $result->fetch_assoc();
        if($password === $row['password']){
            $_SESSION['username'] = $username;
            header("Location: subject.php"); exit();
        } else {
            echo "<p style='color:red;'>❌ Incorrect password.</p>";
        }
    } else {
        echo "<p style='color:red;'>❌ No user found.</p>";
    }
    $conn->close();
}
?>

<?php elseif ($action === 'register'): ?>
<div class="form-container">
    <h2>Register</h2>
    <form action="" method="POST">
        <div class="input-group">
            <input type="text" name="username" placeholder="Username" required>
        </div>
        <div class="input-group">
            <input type="password" id="registerPassword" name="password" placeholder="Password" required>
            <i class="fas fa-eye-slash eye-toggle" id="registerToggle"></i>
        </div>
        <button type="submit" name="register">Register</button>
    </form>
    <p>Already have an account? <a href="reg_log.php?action=login">Login here</a></p>
</div>

<?php
if (isset($_POST['register'])) {
    $conn = new mysqli('localhost','root','','online_quiz');
    if($conn->connect_error) die("Connection failed: ".$conn->connect_error);

    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password'];

    $sql = "INSERT INTO users (username,password) VALUES ('$username','$password')";
    if($conn->query($sql) === TRUE){
        echo "<p style='color:green;'>✅ Registration successful. You can now <a href='reg_log.php?action=login'>login</a>.</p>";
    } else {
        echo "<p style='color:red;'>❌ Error: ".$conn->error."</p>";
    }
    $conn->close();
}
?>

<?php endif; ?>

<script>
// Function to toggle password visibility
function setupPasswordToggle(inputId, toggleId) {
    const input = document.getElementById(inputId);
    const toggle = document.getElementById(toggleId);
    if(input && toggle){
        toggle.addEventListener('click', () => {
            const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
            input.setAttribute('type', type);
            toggle.classList.toggle('fa-eye');
            toggle.classList.toggle('fa-eye-slash');
        });
    }
}

// Setup both toggles
setupPasswordToggle('loginPassword', 'loginToggle');
setupPasswordToggle('registerPassword', 'registerToggle');
</script>

</body>
</html>
