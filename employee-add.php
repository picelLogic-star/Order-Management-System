<?php
require_once 'includes/header.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = trim($_POST['emp_code']);
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $dept = trim($_POST['department']);
    $pos = trim($_POST['position']);
    $status = $_POST['status'];
    $joined = $_POST['joined_date'];

    $stmt = $conn->prepare("INSERT INTO employees (emp_code, name, email, department, position, status, joined_date) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $code, $name, $email, $dept, $pos, $status, $joined);
    if ($stmt->execute()) {
        setFlash('success', 'Employee added successfully.');
        header("Location: employees.php");
        exit;
    }
}
?>

<div class="mb-4">
    <a href="employees.php" class="text-decoration-none text-muted small"><i class="bi bi-arrow-left"></i> Back to Employees</a>
    <h4 class="fw-bold mt-1">Add Employee</h4>
</div>

<div class="content-card" style="max-width: 650px;">
    <form method="POST">
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label fw-semibold small">Employee Code</label>
                <input type="text" name="emp_code" class="form-control" placeholder="EMP-05" required>
            </div>
            <div class="col-md-8">
                <label class="form-label fw-semibold small">Full Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold small">Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold small">Department</label>
                <input type="text" name="department" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold small">Position</label>
                <input type="text" name="position" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold small">Status</label>
                <select name="status" class="form-select">
                    <option value="Active">Active</option>
                    <option value="On Leave">On Leave</option>
                    <option value="Inactive">Inactive</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold small">Joined Date</label>
                <input type="date" name="joined_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
            </div>
            <div class="col-12 mt-4">
                <button type="submit" class="btn btn-teal px-4">Save Employee</button>
            </div>
        </div>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>