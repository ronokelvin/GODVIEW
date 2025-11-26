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

// Add department
if (isset($_POST['add_department'])) {
    $dept = $conn->real_escape_string(trim($_POST['department']));
    if ($dept !== '') {
        $stmt = $conn->prepare("SELECT id FROM departments WHERE name = ?");
        $stmt->bind_param("s", $dept);
        $stmt->execute();
        if ($stmt->get_result()->num_rows === 0) {
            $stmt = $conn->prepare("INSERT INTO departments (name) VALUES (?)");
            $stmt->bind_param("s", $dept);
            $stmt->execute();
        }
    }
}

// Delete department
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM departments WHERE id = $id");
}

// Assign employee to department
if (isset($_POST['assign'])) {
    $emp_id = (int)$_POST['employee_id'];
    $dept_id = (int)$_POST['department_id'];
    $task = $conn->real_escape_string($_POST['task']);
    $stmt = $conn->prepare("INSERT INTO assignments (employee_id, department_id, task) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $emp_id, $dept_id, $task);
    $stmt->execute();
}

// Remove employee from department
if (isset($_GET['remove_assignment'])) {
    $id = (int)$_GET['remove_assignment'];
    $conn->query("DELETE FROM assignments WHERE id = $id");
}

// Fetch data
$departments = $conn->query("SELECT id, name FROM departments ORDER BY name ASC");
$employees = $conn->query("SELECT id, name FROM employees WHERE status='active'");
$assignments = $conn->query("
    SELECT a.id, e.name AS employee, d.name AS department, a.task
    FROM assignments a
    JOIN employees e ON a.employee_id = e.id
    JOIN departments d ON a.department_id = d.id
    ORDER BY d.name, e.name
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>GODVIEW - Department Management</title>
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

    /* Container */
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

    form {
      margin-bottom: 30px;
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
    }

    input[type="text"], select {
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
      flex: 1 1 200px;
    }

    button {
      padding: 10px 20px;
      border: none;
      border-radius: 6px;
      background: #007BFF;
      color: white;
      font-weight: bold;
      cursor: pointer;
      transition: 0.3s;
    }

    button:hover {
      background: #0056b3;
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

    a.remove {
      color: #dc3545;
      text-decoration: none;
      padding: 5px 10px;
      border-radius: 4px;
      background: #f8d7da;
      transition: 0.3s;
    }

    a.remove:hover {
      background: #f5c6cb;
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
      <a href="employee.php">Employees</a>
      <a href="department.php" class="active">Departments</a>
      <a href="salary.php">Salaries</a>
      <a href="view.php">Reports</a>
      <a href="logout.php" class="logout">Logout</a>
    </div>
  </div>

  <div class="container">
    <h2>Department Management</h2>

    <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>

    <!-- Add Department Form -->
    <form method="POST">
      <input type="text" name="department" placeholder="Department Name" required>
      <button type="submit" name="add_department">Add Department</button>
    </form>

    <!-- Departments Table -->
    <table>
      <tr>
        <th>ID</th>
        <th>Department</th>
        <th>Action</th>
        <th>View</th>
      </tr>
      <?php foreach ($departments as $d): ?>
      <tr>
        <td data-label="ID"><?= $d['id'] ?></td>
        <td data-label="Department"><?= htmlspecialchars($d['name']) ?></td>
        <td data-label="Action">
          <a href="?delete=<?= $d['id'] ?>" class="remove" onclick="return confirm('Delete this department?')">Delete</a>
        </td>
        <td data-label="View">
          <a href="#dept<?= $d['id'] ?>">View</a>
        </td>
      </tr>
      <?php endforeach; ?>
    </table>

    <!-- Assign Employee to Department Form -->
    <h3>Assign Employee to Department</h3>
    <form method="POST">
      <select name="employee_id" required>
        <option value="">Select Employee</option>
        <?php while ($e = $employees->fetch_assoc()): ?>
          <option value="<?= $e['id'] ?>"><?= htmlspecialchars($e['name']) ?></option>
        <?php endwhile; ?>
      </select>

      <select name="department_id" required>
        <option value="">Select Department</option>
        <?php foreach ($departments as $d): ?>
          <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['name']) ?></option>
        <?php endforeach; ?>
      </select>

      <input type="text" name="task" placeholder="Task (optional)">
      <button type="submit" name="assign">Assign</button>
    </form>

    <!-- Assigned Employees Table -->
    <h3>Employees in Departments</h3>
    <?php
      $grouped = [];
      while ($a = $assignments->fetch_assoc()) {
          $grouped[$a['department']][] = $a;
      }
      foreach ($grouped as $dept => $list):
    ?>
      <h4 id="dept<?= htmlspecialchars($list[0]['department']) ?>"><?= htmlspecialchars($dept) ?></h4>
      <table>
        <tr>
          <th>Employee</th>
          <th>Task</th>
          <th>Action</th>
        </tr>
        <?php foreach ($list as $entry): ?>
        <tr>
          <td data-label="Employee"><?= htmlspecialchars($entry['employee']) ?></td>
          <td data-label="Task"><?= htmlspecialchars($entry['task']) ?></td>
          <td data-label="Action">
            <a href="?remove_assignment=<?= $entry['id'] ?>" class="remove" onclick="return confirm('Remove this employee?')">Remove</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </table>
    <?php endforeach; ?>

  </div>

</body>
</html>
