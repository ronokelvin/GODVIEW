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

// Fetch full relationship data
$result = $conn->query("
    SELECT e.name AS employee, e.status, e.salary,
           d.name AS department, a.task
    FROM employees e
    LEFT JOIN assignments a ON e.id = a.employee_id
    LEFT JOIN departments d ON a.department_id = d.id
    ORDER BY e.name
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>GODVIEW - Relationship View</title>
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
      max-width: 1000px;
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

    table {
      width: 100%;
      border-collapse: collapse;
      box-shadow: 0 0 10px rgba(0,0,0,0.05);
    }

    th, td {
      padding: 12px;
      border-bottom: 1px solid #ddd;
      text-align: left;
      font-size: 15px;
    }

    th {
      background-color: #007BFF;
      color: white;
      text-transform: uppercase;
    }

    tr:hover {
      background-color: #f0f6ff;
    }

    @media (max-width: 768px) {
      .container {
        margin: 20px;
        padding: 15px;
      }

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
      <a href="employee.php">Employees</a>
      <a href="department.php">Departments</a>
      <a href="salary.php">Salaries</a>
      <a href="view.php" class="active">Reports</a>
      <a href="logout.php" class="logout">Logout</a>
    </div>
  </div>

  <div class="container">
    <h2>Employee Relationship Overview</h2>

    <table>
      <tr>
        <th>Employee</th>
        <th>Status</th>
        <th>Department</th>
        <th>Task</th>
        <th>Salary</th>
      </tr>
      <?php while ($row = $result->fetch_assoc()): ?>
      <tr>
        <td data-label="Employee"><?= htmlspecialchars($row['employee']) ?></td>
        <td data-label="Status"><?= $row['status'] ?></td>
        <td data-label="Department"><?= $row['department'] ?? '—' ?></td>
        <td data-label="Task"><?= htmlspecialchars($row['task'] ?? '—') ?></td>
        <td data-label="Salary"><?= number_format($row['salary'], 2) ?></td>
      </tr>
      <?php endwhile; ?>
    </table>
  </div>

</body>
</html>
