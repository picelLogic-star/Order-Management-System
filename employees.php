<?php
require_once 'includes/header.php';
requireAdmin();
$employees = $conn->query("SELECT * FROM employees ORDER BY id DESC");
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Team & Employees</h4>
        <p class="text-muted small mb-0">Manage warehouse, sales, and logistics personnel</p>
    </div>
    <a href="employee-add.php" class="btn btn-teal">+ Add Employee</a>
</div>

<div class="content-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Employee</th>
                    <th>Department</th>
                    <th>Position</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($emp = $employees->fetch_assoc()): ?>
                <tr>
                    <td class="fw-semibold text-teal"><?= e($emp['emp_code']) ?></td>
                    <td>
                        <div class="fw-semibold"><?= e($emp['name']) ?></div>
                        <div class="small text-muted"><?= e($emp['email']) ?></div>
                    </td>
                    <td><?= e($emp['department']) ?></td>
                    <td><?= e($emp['position']) ?></td>
                    <td><?= statusBadge($emp['status']) ?></td>
                    <td class="text-end">
                        <a href="employee-edit.php?id=<?= $emp['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        <a href="employee-delete.php?id=<?= $emp['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Remove this employee?')"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>