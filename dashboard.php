<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user'] !== 'HR') {
    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>GODVIEW Dashboard</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background-color: #f4faff;
    }

    /* Top Navigation Bar */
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

    /* Dashboard container */
    .container {
      max-width: 1000px;
      margin: 40px auto;
      padding: 0 20px;
    }

    .welcome {
      text-align: center;
      color: #007BFF;
      margin-bottom: 40px;
      animation: fadeIn 0.8s ease;
    }

    .welcome h2 {
      font-size: 28px;
      margin-bottom: 10px;
    }

    .welcome p {
      font-size: 16px;
      color: #555;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-10px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* System Benefits Cards */
    .benefits {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
      margin-bottom: 40px;
    }

    .card {
      background: #fff;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 2px 15px rgba(0,0,0,0.08);
      transition: transform 0.3s, box-shadow 0.3s;
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 4px 20px rgba(0,0,0,0.12);
    }

    .card h3 {
      color: #007BFF;
      margin-bottom: 10px;
      font-size: 18px;
    }

    .card ul {
      list-style: none;
      padding-left: 0;
      color: #555;
      font-size: 14px;
    }

    .card ul li {
      margin-bottom: 8px;
      padding-left: 8px;
      position: relative;
    }

    .card ul li::before {
      content: "•";
      color: #007BFF;
      position: absolute;
      left: 0;
    }

    /* Quick Links Buttons */
    .quick-links {
      display: flex;
      flex-wrap: wrap;
      gap: 15px;
      justify-content: center;
    }

    .quick-links a {
      display: inline-block;
      padding: 15px 25px;
      border-radius: 8px;
      background: #007BFF;
      color: white;
      text-decoration: none;
      font-weight: 500;
      transition: 0.3s;
    }

    .quick-links a:hover {
      background: #0056b3;
      transform: translateY(-2px);
    }

    /* Responsive */
    @media (max-width: 768px) {
      .topbar {
        flex-direction: column;
        padding: 12px 20px;
      }

      .nav-links {
        flex-wrap: wrap;
        justify-content: center;
        margin-top: 10px;
      }

      .container {
        margin: 20px auto;
      }
    }

  </style>
</head>
<body>

  <!-- Top Navbar -->
  <div class="topbar">
    <div class="logo">👁️ GODVIEW HR</div>
    <div class="nav-links">
      <a href="dashboard.php" class="active">Home</a>
      <a href="employee.php">Employees</a>
      <a href="department.php">Departments</a>
      <a href="salary.php">Salaries</a>
      <a href="view.php">Reports</a>
      <a href="logout.php" class="logout">Logout</a>
    </div>
  </div>

  <!-- Main Content -->
  <div class="container">

    <!-- Welcome -->
    <div class="welcome">
      <h2>Welcome to GODVIEW HR System</h2>
      <p>Effortless management of employees, departments, salaries, and tasks in one central dashboard.</p>
    </div>

    <!-- Benefits Cards -->
    <div class="benefits">
      <div class="card">
        <h3>💼 Employee Management</h3>
        <ul>
          <li>Track employee status (Active / Left)</li>
          <li>Centralized employee records</li>
          <li>Quick add/edit functionality</li>
        </ul>
      </div>
      <div class="card">
        <h3>🏢 Department Management</h3>
        <ul>
          <li>Create, delete, or update departments</li>
          <li>Assign employees to departments</li>
          <li>Monitor tasks per department</li>
        </ul>
      </div>
      <div class="card">
        <h3>💰 Salary Control</h3>
        <ul>
          <li>Increment or decrement salaries</li>
          <li>Track current salary per employee</li>
          <li>Quick adjustments for payroll management</li>
        </ul>
      </div>
      <div class="card">
        <h3>📊 Reports & Views</h3>
        <ul>
          <li>Relationship view between employees and departments</li>
          <li>Exportable reports (optional)</li>
          <li>Clear dashboard overview</li>
        </ul>
      </div>
    </div>

    <!-- Quick Links -->
    <div class="quick-links">
      <a href="employee.php">Manage Employees</a>
      <a href="department.php">Manage Departments</a>
      <a href="salary.php">Manage Salaries</a>
      <a href="view.php">View Relationships</a>
    </div>

  </div>

</body>
</html>
