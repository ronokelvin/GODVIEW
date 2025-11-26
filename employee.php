<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user'] !== 'HR') {
    header('Location: index.php');
    exit;
}

$conn = new mysqli("localhost", "root", "", "godview");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Add employee
if (isset($_POST['add'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $salary = (float)$_POST['salary'];
    $conn->query("INSERT INTO employees (name, status, salary) VALUES ('$name', 'active', '$salary')");
}

// Mark as left
if (isset($_GET['leave'])) {
    $id = (int)$_GET['leave'];
    $conn->query("UPDATE employees SET status='left' WHERE id=$id");
}

// Fetch employees
$result = $conn->query("SELECT * FROM employees ORDER BY name ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>GODVIEW - Employee Management</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f4faff;
      margin: 0;
    }

    /* Top Navbar */
    .topbar {
      position: sticky;
      top: 0;
      width: 100%;
      background: #007BFF;
      color: #fff;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 12px 40px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      z-index: 10;
    }

    .logo {
      font-size: 20px;
      font-weight: bold;
      letter-spacing: 1px;
    }

    .nav-links {
      display: flex;
      gap: 20px;
    }

    .nav-links a {
      color: white;
      text-decoration: none;
      font-weight: 500;
      padding: 8px 15px;
      border-radius: 6px;
      transition: 0.3s;
    }

    .nav-links a:hover,
    .nav-links a.active {
      background: #0056b3;
    }

    .logout {
      background: #dc3545;
      padding: 8px 15px;
      border-radius: 6px;
      text-decoration: none;
      color: #fff;
      transition: 0.3s;
    }

    .logout:hover {
      background: #c82333;
    }

    /* Main container */
    .container {
      max-width: 900px;
      margin: 40px auto;
      padding: 20px;
      background: #fff;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    h2 {
      color: #007BFF;
      margin-bottom: 20px;
    }

    form {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      margin-bottom: 20px;
    }

    input[type="text"], input[type="number"] {
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
      flex: 1 1 200px;
    }

    input[type="submit"] {
      padding: 10px 20px;
      border: none;
      border-radius: 6px;
      background: #007BFF;
      color: white;
      font-weight: bold;
      cursor: pointer;
      transition: 0.3s;
    }

    input[type="submit"]:hover {
      background: #0056b3;
    }

    .back-btn {
      display: inline-block;
      background: #6c757d;
      color: white;
      padding: 8px 16px;
      border-radius: 6px;
      text-decoration: none;
      margin-bottom: 20px;
      transition: 0.3s;
    }

    .back-btn:hover {
      background: #5a6268;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      box-shadow: 0 0 10px rgba(0,0,0,0.05);
    }

    th, td {
      padding: 12px;
      border-bottom: 1px solid #ddd;
      text-align: left;
    }

    th {
      background-color: #007BFF;
      color: white;
      text-transform: uppercase;
    }

    tr:hover {
      background-color: #f0f6ff;
    }

    .leave-btn {
      background-color: #dc3545;
      color: white;
      padding: 5px 10px;
      border: none;
      border-radius: 4px;
      text-decoration: none;
      font-size: 14px;
      cursor: pointer;
      transition: 0.3s;
    }

    .leave-btn:hover {
      background-color: #c82333;
    }

    @media (max-width: 768px) {
      table, thead, tbody, th, td, tr {
        display: block;
      }

      th {
        display: none;
      }

      td {
        position: relative;
        padding-left: 50%;
        text-align: right;
        border: none;
      }

      td::before {
        position: absolute;
        top: 12px;
        left: 12px;
        width: 45%;
        white-space: nowrap;
        font-weight: bold;
        color: #007BFF;
        content: attr(data-label);
      }
    }
  </style>
</head>
<body>

  <!-- Top Navbar -->
  <div class="topbar">
    <div class="logo">👁️ GODVIEW HR</div>
    <div class="nav-links">
      <a href="dashboard.php">Home</a>
      <a href="employee.php" class="active">Employees</a>
      <a href="department.php">Departments</a>
      <a href="salary.php">Salaries</a>
      <a href="view.php">Reports</a>
      <a href="logout.php" class="logout">Logout</a>
    </div>
  </div>

  <div class="container">
    <h2>Employee Management</h2>

    <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>

    <!-- Add Employee Form -->
    <form method="POST">
      <input type="text" name="name" placeholder="Employee Name" required>
      <input type="number" name="salary" placeholder="Starting Salary" required>
      <input type="submit" name="add" value="Add Employee">
    </form>

    <!-- Employees Table -->
    <table>
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Status</th>
        <th>Salary</th>
        <th>Action</th>
      </tr>
      <?php while ($row = $result->fetch_assoc()): ?>
      <tr>
        <td data-label="ID"><?= $row['id'] ?></td>
        <td data-label="Name"><?= htmlspecialchars($row['name']) ?></td>
        <td data-label="Status"><?= $row['status'] ?></td>
        <td data-label="Salary"><?= number_format($row['salary'], 2) ?></td>
        <td data-label="Action">
          <?php if ($row['status'] === 'active'): ?>
            <a href="?leave=<?= $row['id'] ?>" class="leave-btn" onclick="return confirm('Mark this employee as left?')">Mark as Left</a>
          <?php else: ?>
            —
          <?php endif; ?>
        </td>
      </tr>
      <?php endwhile; ?>
    </table>
  </div>

</body>
</html>
