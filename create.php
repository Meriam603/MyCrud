<?php include 'database.php'; ?>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $name = $_POST['name'];
  $email = $_POST['email'];
  $sql = "INSERT INTO users (name, email) VALUES ('$name','$email')";
  if ($conn->query($sql)) {
    header("Location: index.php?success=1");
    exit();
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add User</title>
  <link rel="stylesheet" href="styles.css">
  <style>
    /* Page background */
    body {
      background: linear-gradient(135deg, #e0f7fa, #fce4ec);
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      padding: 0;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    /* Center form container */
    .form-container {
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 40px 15px;
    }

    .form-box {
      background: #fff;
      padding: 30px 40px;
      border-radius: 15px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.1);
      width: 100%;
      max-width: 450px;
      animation: fadeIn 0.6s ease-in-out;
      text-align: center;
    }

    .form-box h2 {
      margin-bottom: 20px;
      color: #2575fc;
    }

    .form-box input {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border: 1px solid #ddd;
      border-radius: 8px;
      font-size: 15px;
      transition: 0.3s;
    }

    .form-box input:focus {
      border-color: #2575fc;
      box-shadow: 0 0 6px rgba(37,117,252,0.4);
      outline: none;
    }

    .form-box .btn {
      width: 100%;
      padding: 12px;
      margin-top: 15px;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      font-weight: bold;
      cursor: pointer;
      transition: transform 0.2s, background 0.3s;
    }

    .form-box .btn-add {
      background: linear-gradient(135deg, #2575fc, #6a11cb);
      color: white;
    }

    .form-box .btn-add:hover {
      transform: translateY(-2px);
      background: linear-gradient(135deg, #6a11cb, #2575fc);
    }

    .form-box .btn-cancel {
      background: #f44336;
      color: white;
      margin-top: 10px;
    }

    .form-box .btn-cancel:hover {
      transform: translateY(-2px);
      background: #d32f2f;
    }
  </style>
</head>
<body>

<!-- NAVBAR (same as index.php) -->
<nav>
  <div class="nav-left">
    <h1>MY SIMPLE CRUD SYSTEM</h1>
  </div>
  <div class="nav-right">
    <a href="index.php">🏠 Home</a>
  </div>
</nav>

<!-- FORM -->
<div class="form-container">
  <div class="form-box">
    <h2>ADD NEW USER</h2>
    <form method="POST">
      <input type="text" name="name" placeholder="Enter Full Name" required>
      <input type="email" name="email" placeholder="Enter Email Address" required>
      <button type="submit" class="btn btn-add">Add User</button>
      <a href="index.php">
        <button type="button" class="btn btn-cancel">Cancel</button>
      </a>
    </form>
  </div>
</div>

 <!-- FOOTER -->
  <footer>
    <p>&copy; <?php echo date("Y"); ?> MERIAM RUBO. All Rights Reserved.</p>
  </footer>

</body>
</html>
