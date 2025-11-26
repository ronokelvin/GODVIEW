<?php
session_start();

// -------- SECURITY CHECK ----------
if (!isset($_SESSION['user']) || $_SESSION['user'] !== 'HR') {
    header('Location: index.php');
    exit;
}

// -------- DATABASE CONNECTION ----------
$conn = new mysqli("localhost", "root", "", "godview");
if ($conn->connect_error) {
    die("❌ Database Connection Failed: " . $conn->connect_error);
}

// ---------- HANDLE SALARY UPDATE ----------
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    
    $emp_id = intval($_POST['employee_id']);
    $amount = floatval($_POST['amount']);
    $action = $_POST['action'];

    if ($amount <= 0) {
        $message = "<div class='msg error'>Amount must be greater than 0.</div>";
    } else {
        if ($action == 'Increment') {
            $stmt = $conn->prepare("UPDATE employees SET salary = salary + ? WHERE id = ?");
        } else {
            $stmt = $conn->prepare("UPDATE employees SET salary = salary - ? WHERE id = ?");
        }

        $stmt->bind_param("di", $amount, $emp_id);

        if ($stmt->execute()) {
            $message = "<div class='msg success'>Salary updated successfully.</div>";
        } else {
            $message = "<div class='msg error'>Failed to update salary.</div>";
        }
        $stmt->close();
    }
}

// ---------- FETCH ACTIVE EMPLOYEES ----------
$employees = $conn->query("SELECT id, name, salary FROM employees WHERE status='active'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>GODVIEW - Salary Management</title>

<style>
    body {
        margin: 0;
        font-family: Poppins, sans-serif;
        background: #eef3ff;
    }

    /* Top Bar */
    .topbar {
        background: #0048ff;
        padding: 14px 40px;
        color: white;
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: sticky;
        top: 0;
        box-shadow: 0 3px 10px rgba(0,0,0,0.2);
    }

    .logo { font-size: 20px; font-weight: 600; }

    .nav-links a {
        color: white;
        margin-left: 20px;
        text-decoration: none;
        padding: 8px 14px;
        border-radius: 6px;
        transition: .3s;
    }

    .nav-links a:hover,
    .active { background: rgba(255,255,255,0.2); }

    .logout {
        background: #ff3b3b !important;
    }

    /* Container */
    .container {
        width: 90%;
        max-width: 650px;
        margin: 40px auto;
        background: white;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    h2 {
        text-align: center;
        color: #0048ff;
        margin-bottom: 20px;
    }

    select, input[type="number"] {
        width: 100%;
        padding: 12px;
        margin-top: 6px;
        border-radius: 8px;
        border: 1px solid #ccc;
    }

    label {
        font-weight: 600;
    }

    .actions {
        display: flex;
        gap: 10px;
        margin-top: 10px;
    }

    .actions input {
        padding: 12px;
        border: none;
        font-size: 15px;
        border-radius: 8px;
        color: white;
        cursor: pointer;
        transition: .3s;
        flex: 1;
        font-weight: 600;
    }

    .inc { background: #28a745; }
    .inc:hover { background: #1e7e34; }

    .dec { background: #dc3545; }
    .dec:hover { background: #b52a37; }

    .back-btn {
        text-decoration: none;
        background: #6c757d;
        color: white;
        padding: 8px 16px;
        border-radius: 8px;
        display: inline-block;
        margin-bottom: 20px;
    }

    .msg {
        padding: 12px;
        margin-bottom: 15px;
        border-radius: 8px;
        font-weight: 600;
    }

    .success { background: #d4edda; color: #155724; }
    .error { background: #f8d7da; color: #721c24; }

</style>
</head>

<body>

<!-- Navbar -->
<div class="topbar">
    <div class="logo">👁 GODVIEW HR</div>
    <div class="nav-links">
        <a href="dashboard.php">Home</a>
        <a href="employee.php">Employees</a>
        <a href="department.php">Departments</a>
        <a href="salary.php" class="active">Salaries</a>
        <a href="view.php">Reports</a>
        <a href="logout.php" class="logout">Logout</a>
    </div>
</div>

<div class="container">

    <h2>Salary Management</h2>

    <a href="dashboard.php" class="back-btn">← Back</a>

    <?= $message ?>

    <form method="POST">

        <label>Select Employee</label>
        <select name="employee_id" required>
            <option value="">-- Choose Employee --</option>

            <?php while ($emp = $employees->fetch_assoc()): ?>
                <option value="<?= $emp['id'] ?>">
                    <?= $emp['name'] ?> — (Current: <?= number_format($emp['salary'], 2) ?>)
                </option>
            <?php endwhile; ?>
        </select>

        <label>Amount</label>
        <input type="number" name="amount" min="1" placeholder="Enter amount" required>

        <div class="actions">
            <input type="submit" class="inc" name="action" value="Increment">
            <input type="submit" class="dec" name="action" value="Decrement">
        </div>

        <input type="hidden" name="update" value="1">
    </form>

</div>

</body>
</html>
