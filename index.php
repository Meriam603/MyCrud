<?php include 'database.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My CRUD System</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>

<!-- NAVBAR -->
<nav>
  <div class="nav-left">
    <h1>MY SIMPLE CRUD SYSTEM</h1>
  </div>
  <div class="nav-right">
    <a href="index.php">🏠 Home</a>
    <a href="create.php">➕ Add Users</a>

    <form method="GET" class="search-form">
      <input type="text" name="search" placeholder="Search..."
        value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
      <button type="submit">🔍</button>
    </form>
  </div>
</nav>

<br>
<br>
<br>
<br>


<!-- MAIN CONTENT -->
<div class="container">
  <h2>👥 User List</h2>

  <a href="create.php" class="btn-add">➕ Add New User</a>

  <?php
    $search = isset($_GET['search']) ? $_GET['search'] : '';
    $sql = "SELECT * FROM users WHERE name LIKE '%$search%' OR email LIKE '%$search%' ORDER BY id DESC";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
      echo "<table>
              <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Actions</th>
              </tr>";
      while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>".$row['id']."</td>
                <td>".$row['name']."</td>
                <td>".$row['email']."</td>
                <td>
                  <a class='btn edit' href='update.php?id=".$row['id']."'>Edit</a>
                  <a class='btn delete' href='delete.php?id=".$row['id']."' onclick='return confirm(\"Are you sure you want to delete this record?\")'>Delete</a>
                </td>
              </tr>";
      }
      echo "</table>";
    } else {
      echo "<p class='empty'>🚫 No users found.</p>";
    }
  ?>
</div>

<br>
<br>
<br>
<br>
<br>

 <!-- FOOTER -->
  <footer>
    <p>&copy; <?php echo date(format: "Y"); ?> MERIAM RUBO. All Rights Reserved.</p>
  </footer>

</body>
</html>
