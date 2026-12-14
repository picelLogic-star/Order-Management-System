<?php
require_once 'db.php';
require_once 'functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name'] ?? 'User');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '123456';
    $role     = ($_POST['role'] ?? 'Employee') === 'Admin' ? 'Admin' : 'Employee';

    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($existing = $res->fetch_assoc()) {
        $upd = $conn->prepare("UPDATE users SET name = ?, role = ? WHERE id = ?");
        $upd->bind_param("ssi", $name, $role, $existing['id']);
        $upd->execute();
        $_SESSION['user_id']   = $existing['id'];
        $_SESSION['user_name'] = $name;
        $_SESSION['user_role'] = $role;
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $ins = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
        $ins->bind_param("ssss", $name, $email, $hash, $role);
        $ins->execute();
        $_SESSION['user_id']   = $ins->insert_id;
        $_SESSION['user_name'] = $name;
        $_SESSION['user_role'] = $role;
    }

    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create an account — DAILY</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<div class="auth-wrapper">
    <div class="auth-left">
        <div class="mb-4">
            <a href="login.php" class="brand-logo">
                <i class="bi bi-disc-fill fs-3 text-teal"></i>
                <span>DAILY</span>
            </a>
        </div>

        <h3 class="fw-bold mb-3">Create an account</h3>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label small fw-semibold">Account Role</label>
                <select name="role" class="form-select auth-input fw-semibold text-teal">
                    <option value="Admin">Admin</option>
                    <option value="Employee">Employee</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-semibold">Name</label>
                <input type="text" name="name" class="form-control auth-input" placeholder="Enter your name" required>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-semibold">Email</label>
                <input type="email" name="email" class="form-control auth-input" placeholder="Enter your email" required>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-semibold">Password</label>
                <div class="password-wrap">
                    <input type="password" name="password" class="form-control auth-input" placeholder="Enter your password" required>
                    <button type="button" class="toggle-password"><i class="bi bi-eye"></i></button>
                </div>
            </div>
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" id="terms" required checked>
                <label class="form-check-label small text-muted" for="terms">
                    I agree to all the Terms & Conditions
                </label>
            </div>
            <button type="submit" class="btn btn-teal w-100">Sign up</button>
        </form>

        <p class="text-center small text-muted mt-4">
            Already have an account? <a href="login.php" class="text-teal fw-semibold text-decoration-none">Log in</a>
        </p>
    </div>

    <div class="auth-right text-center">
        <div class="auth-preview-box">
            <div class="analytics-card-mock text-start">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="fw-bold small">Analytics</span>
                    <span class="badge bg-dark text-white">Weekly</span>
                </div>
                <svg viewBox="0 0 300 90" class="w-100">
                    <path d="M10,75 L60,30 L115,60 L175,45 L235,55 L290,25" fill="none" stroke="#053B48" stroke-width="2.5"/>
                </svg>
                <div class="d-flex justify-content-between text-muted mt-2" style="font-size: 0.7rem;">
                    <span>MON</span><span>TUE</span><span>WED</span><span>THU</span><span>FRI</span>
                </div>
            </div>
            <div class="donut-card-mock">
                <div class="donut-ring">
                    <div class="donut-inner">
                        <span class="text-muted" style="font-size: 0.65rem;">Total</span>
                        <span class="fw-bold fs-6">42%</span>
                    </div>
                </div>
            </div>
        </div>
        <h4 class="fw-bold mt-3">Very simple way you can engage</h4>
        <p class="text-white-50 small" style="max-width: 390px;">
            Welcome to DAILY Inventory Management System. Efficiently track and manage your inventory with ease.
        </p>
    </div>
</div>
<script src="assets/js/app.js"></script>
</body>
</html>