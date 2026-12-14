<?php
require_once 'includes/header.php';
requireAdmin();

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header("Location: employees.php");
    exit;
}

$stmt = $conn->prepare("SELECT id, emp_code, name, email, department, position, status FROM employees WHERE id = ? LIMIT 1");
if (!$stmt) {
    header("Location: employees.php");
    exit;
}
$stmt->bind_param("i", $id);
$stmt->execute();
$emp = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$emp) {
    header("Location: employees.php");
    exit;
}

$allowedStatuses = ['Active', 'On Leave', 'Inactive'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name   = trim($_POST['name'] ?? '');
    $email  = trim($_POST['email'] ?? '');
    $dept   = trim($_POST['department'] ?? '');
    $pos    = trim($_POST['position'] ?? '');
    $status = in_array($_POST['status'] ?? '', $allowedStatuses, true) ? $_POST['status'] : 'Active';

    if ($name === '' || $email === '' || $dept === '' || $pos === '') {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        $upd = $conn->prepare("UPDATE employees SET name = ?, email = ?, department = ?, position = ?, status = ? WHERE id = ?");
        if ($upd) {
            $upd->bind_param("sssssi", $name, $email, $dept, $pos, $status, $id);
            if ($upd->execute()) {
                $upd->close();
                setFlash('success', 'Employee updated.');
                header("Location: employees.php");
                exit;
            } else {
                $error = 'Could not update employee record.';
            }
            $upd->close();
        } else {
            $error = 'Database query preparation failed.';
        }
    }
}
?>

<div class="mb-4">
    <a href="employees.php" class="text-decoration-none text-muted small"><i class="bi bi-arrow-left"></i> Back to Employees</a>
    <h4 class="fw-bold mt-1">Edit Employee (<?= e($emp['emp_code']) ?>)</h4>
</div>

<div class="content-card" style="max-width: 650px;">
    <?php if ($error !== ''): ?>
        <div class="alert alert-danger py-2 small rounded-3"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold small">Full Name</label>
                <input type="text" name="name" class="form-control" value="<?= e($emp['name']) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold small">Email</label>
                <input type="email" name="email" class="form-control" value="<?= e($emp['email']) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold small">Department</label>
                <input type="text" name="department" class="form-control" value="<?= e($emp['department']) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold small">Position</label>
                <input type="text" name="position" class="form-control" value="<?= e($emp['position']) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold small">Status</label>
                <select name="status" class="form-select">
                    <?php foreach ($allowedStatuses as $st): ?>
                        <option value="<?= e($st) ?>" <?= $emp['status'] === $st ? 'selected' : '' ?>><?= e($st) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-12 mt-4">
                <button type="submit" class="btn btn-teal px-4">Update Employee</button>
            </div>
        </div>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>