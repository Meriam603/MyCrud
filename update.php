<?php include 'database.php'; ?>

<?php
// Get user ID safely
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch user data
$result = $conn->query("SELECT * FROM users WHERE id=$id");
$row = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $name = $_POST['name'];
  $email = $_POST['email'];

  $sql = "UPDATE users SET name='$name', email='$email' WHERE id=$id";
  if ($conn->query($sql)) {
    header("Location: index.php?updated=1");
    exit();
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit User</title>
  <link rel="stylesheet" href="styles.css">
  <style>
    body {
      background: linear-gradient(135deg, #e0f7fa, #fce4ec);
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      padding: 0;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    /* NAVBAR */
    nav {
      background: linear-gradient(90deg, #6a11cb, #2575fc);
      padding: 15px 30px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      color: white;
      box-shadow: 0 3px 10px rgba(0,0,0,0.2);
      position: sticky;
      top: 0;
      z-index: 100;
    }

    .nav-left h1 {
      margin: 0;
      font-size: 22px;
      letter-spacing: 1px;
    }

    .nav-right {
      display: flex;
      align-items: center;
      gap: 20px;
    }

    .nav-right a {
      text-decoration: none;
      color: white;
      font-weight: 500;
      padding: 6px 12px;
      border-radius: 6px;
      transition: 0.3s;
    }

    .nav-right a:hover {
      background: rgba(255,255,255,0.2);
    }

    .container {
      background: #fff;
      margin-top: 60px;
      padding: 30px 40px;
      border-radius: 12px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.15);
      width: 100%;
      max-width: 400px;
      text-align: center;
      animation: fadeIn 0.6s ease;
    }

    .container h2 {
      margin-bottom: 20px;
      text-align: center;
      color: #185a9d;
    }

    form input {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border: 1px solid #ddd;
      border-radius: 8px;
      font-size: 15px;
      transition: 0.3s;
    }

    form input:focus {
      border-color: #185a9d;
      box-shadow: 0 0 6px rgba(24,90,157,0.4);
      outline: none;
    }

    .btn {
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

    .btn-update {
      background: linear-gradient(135deg, #2575fc, #6a11cb);
      color: white;
    }

    .btn-update:hover {
      transform: translateY(-2px);
      background: linear-gradient(135deg, #6a11cb, #2575fc);
    }

    .btn-cancel {
      background: #f44336;
      color: white;
      margin-top: 10px;
    }

    .btn-cancel:hover {
      transform: translateY(-2px);
      background: #d32f2f;
    }

    @keyframes fadeIn {
      from {opacity: 0; transform: translateY(20px);}
      to {opacity: 1; transform: translateY(0);}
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
    <a href="add.php">➕ Add Users</a>
  </div>
</nav>

<br>
<br>
<br>
<br>


<div class="container">
  <h2>EDIT USER</h2>
  <form method="POST">
    <input type="text" name="name" value="<?php echo htmlspecialchars($row['name']); ?>" required>
    <input type="email" name="email" value="<?php echo htmlspecialchars($row['email']); ?>" required>
    <button type="submit" class="btn btn-update">Update User</button>
    <a href="index.php">
      <button type="button" class="btn btn-cancel">Cancel</button>
    </a>
  </form>
</div>

<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>

 <!-- FOOTER -->
  <footer>
    <p>&copy; <?php echo date("Y"); ?> MERIAM RUBO. All Rights Reserved.</p>
  </footer>

</body>
</html>
