<?php
require_once 'db.php';
require_once 'functions.php';

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

$error = '';

// Optional simulated/demo social login (for local testing/portfolio demos)
if (isset($_GET['social'])) {
    $provider   = ucfirst(strtolower(trim($_GET['social'])));
    $socialName = trim($_GET['name'] ?? ($provider . ' Demo User'));
    $role       = ($_GET['role'] ?? 'Employee') === 'Admin' ? 'Admin' : 'Employee';
    if ($socialName === '') {
        $socialName = $provider . ' Demo User';
    }

    $cleanSlug   = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $socialName)) ?: 'user';
    $socialEmail = $cleanSlug . '@' . strtolower($provider) . '.demo.local';

    $stmt = $conn->prepare("SELECT id, name, role FROM users WHERE email = ? LIMIT 1");
    if ($stmt) {
        $stmt->bind_param("s", $socialEmail);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($user = $res->fetch_assoc()) {
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];
        } else {
            $defaultPass = password_hash('DemoPass123!', PASSWORD_DEFAULT);
            $ins = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
            if ($ins) {
                $ins->bind_param("ssss", $socialName, $socialEmail, $defaultPass, $role);
                $ins->execute();
                $_SESSION['user_id']   = $ins->insert_id;
                $_SESSION['user_name'] = $socialName;
                $_SESSION['user_role'] = $role;
                $ins->close();
            }
        }
        $stmt->close();

        header("Location: dashboard.php");
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifier = trim($_POST['identifier'] ?? '');
    $password   = $_POST['password'] ?? '';
    $selectedRole = ($_POST['role'] ?? 'Employee') === 'Admin' ? 'Admin' : 'Employee';

    if ($identifier === '' || $password === '') {
        $error = 'Please enter both your email/name and password.';
    } else {
        $isEmail = strpos($identifier, '@') !== false;
        $lookupEmail = $isEmail
            ? $identifier
            : (strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $identifier)) ?: 'user') . '@daily.local';

        $displayName = $isEmail
            ? ucwords(str_replace(['.', '_', '-'], ' ', explode('@', $identifier)[0]))
            : ucwords($identifier);

        $stmt = $conn->prepare("SELECT id, name, email, password, role FROM users WHERE email = ? OR name = ? LIMIT 1");
        if ($stmt) {
            $stmt->bind_param("ss", $lookupEmail, $displayName);
            $stmt->execute();
            $res = $stmt->get_result();

            if ($user = $res->fetch_assoc()) {
                // Existing user: verify password against stored hash
                if (password_verify($password, $user['password'])) {
                    if ($user['role'] !== $selectedRole) {
                        $error = "This account is registered as {$user['role']}, not {$selectedRole}.";
                    } else {
                        $_SESSION['user_id']   = $user['id'];
                        $_SESSION['user_name'] = $user['name'];
                        $_SESSION['user_role'] = $user['role'];
                        $stmt->close();
                        header("Location: dashboard.php");
                        exit;
                    }
                } else {
                    $error = 'Invalid credentials. Please check your email/name and password.';
                }
            } else {
                // New user registration on first login with hashed password
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $ins = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
                if ($ins) {
                    $ins->bind_param("ssss", $displayName, $lookupEmail, $hash, $selectedRole);
                    if ($ins->execute()) {
                        $_SESSION['user_id']   = $ins->insert_id;
                        $_SESSION['user_name'] = $displayName;
                        $_SESSION['user_role'] = $selectedRole;
                        $ins->close();
                        $stmt->close();
                        header("Location: dashboard.php");
                        exit;
                    } else {
                        $error = 'Could not create user account.';
                    }
                    $ins->close();
                }
            }
            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log in — DAILY Inventory & Order Management</title>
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

        <h3 class="fw-bold mb-1">Welcome back</h3>
        <p class="text-muted mb-4">Sign in with your account credentials and role.</p>

        <?php if ($error !== ''): ?>
            <div class="alert alert-danger py-2 small rounded-3"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label small fw-semibold">Login As (Role)</label>
                <select name="role" id="loginRoleSelect" class="form-select auth-input fw-semibold text-teal">
                    <option value="Admin">Admin (Full System Access)</option>
                    <option value="Employee">Employee (Orders & Inventory Access)</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-semibold">Name or Email</label>
                <input type="text" name="identifier" class="form-control auth-input" placeholder="Enter your name or email" required>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-semibold">Password</label>
                <div class="password-wrap">
                    <input type="password" name="password" class="form-control auth-input" placeholder="Enter password" required>
                    <button type="button" class="toggle-password"><i class="bi bi-eye"></i></button>
                </div>
            </div>
            <button type="submit" class="btn btn-teal w-100 mt-2">Log in</button>
        </form>

        <div class="text-center my-3 text-muted small">or demo quick login</div>

        <div class="row g-2 mb-4">
            <div class="col-6">
                <button type="button" onclick="socialQuickLogin('google')" class="btn btn-outline-secondary w-100 py-2 rounded-3 small fw-semibold">
                    <i class="bi bi-google text-danger me-1"></i> Google (Demo)
                </button>
            </div>
            <div class="col-6">
                <button type="button" onclick="socialQuickLogin('facebook')" class="btn btn-outline-secondary w-100 py-2 rounded-3 small fw-semibold">
                    <i class="bi bi-facebook text-primary me-1"></i> Facebook (Demo)
                </button>
            </div>
        </div>

        <p class="text-center small text-muted">
            Don't have an account? <a href="register.php" class="text-teal fw-semibold text-decoration-none">Sign up</a>
        </p>
    </div>

    <div class="auth-right text-center">
        <div class="auth-preview-box">
            <div class="analytics-card-mock text-start">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="fw-bold small">Analytics</span>
                    <div class="d-flex gap-1">
                        <span class="badge bg-dark text-white preview-tab" style="cursor:pointer;" data-val="42%">Weekly</span>
                        <span class="badge bg-light text-muted preview-tab" style="cursor:pointer;" data-val="68%">Monthly</span>
                        <span class="badge bg-light text-muted preview-tab" style="cursor:pointer;" data-val="91%">Yearly</span>
                    </div>
                </div>
                <svg viewBox="0 0 300 90" class="w-100">
                    <path d="M10,75 L60,30 L115,60 L175,45 L235,55 L290,25" fill="none" stroke="#053B48" stroke-width="2.5"/>
                    <path d="M10,80 L70,55 L130,68 L190,35 L250,45 L290,40" fill="none" stroke="#94A3B8" stroke-width="1.5" stroke-dasharray="4"/>
                </svg>
                <div class="d-flex justify-content-between text-muted mt-2" style="font-size: 0.7rem;">
                    <span>MON</span><span>TUE</span><span>WED</span><span>THU</span><span>FRI</span>
                </div>
            </div>

            <div class="donut-card-mock">
                <div class="donut-ring">
                    <div class="donut-inner">
                        <span class="text-muted" style="font-size: 0.65rem;">Total</span>
                        <span class="fw-bold fs-6" id="donutPercentText">42%</span>
                    </div>
                </div>
            </div>
        </div>

        <h4 class="fw-bold mt-3">Very simple way you can engage</h4>
        <p class="text-white-50 small" style="max-width: 390px;">
            Welcome to DAILY Inventory Management System. Role-based workspace for Admins and Employees.
        </p>
    </div>
</div>

<script src="assets/js/app.js"></script>
<script>
function socialQuickLogin(provider) {
    const label = provider === 'google' ? 'Google' : 'Facebook';
    const selectedRole = document.getElementById('loginRoleSelect').value;
    const userName = prompt(`Demo ${label} sign-in as ${selectedRole} — Enter Name:`, `${label} ${selectedRole}`);
    if (userName !== null) {
        const cleanName = encodeURIComponent(userName.trim() || `${label} Demo User`);
        window.location.href = `login.php?social=${provider}&role=${selectedRole}&name=${cleanName}`;
    }
}
</script>
</body>
</html>