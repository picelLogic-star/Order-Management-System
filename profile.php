<?php
require_once 'includes/header.php';
$uid = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $stmt = $conn->prepare("UPDATE users SET name = ? WHERE id = ?");
    $stmt->bind_param("si", $name, $uid);
    $stmt->execute();
    $_SESSION['user_name'] = $name;
    setFlash('success', 'Profile updated.');
    header("Location: profile.php");
    exit;
}

$user = $conn->query("SELECT * FROM users WHERE id = $uid")->fetch_assoc();
?>

<div class="mb-4">
    <h4 class="fw-bold mb-0">Account Settings</h4>
    <p class="text-muted small mb-0">Manage your profile details</p>
</div>

<div class="content-card" style="max-width: 550px;">
    <form method="POST">
        <div class="mb-3">
            <label class="form-label fw-semibold small">Full Name</label>
            <input type="text" name="name" class="form-control" value="<?= e($user['name']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold small">Email Address</label>
            <input type="email" class="form-control" value="<?= e($user['email']) ?>" disabled>
        </div>
        <div class="mb-4">
            <label class="form-label fw-semibold small">Assigned Role</label>
            <input type="text" class="form-control fw-bold text-teal" value="<?= e($_SESSION['user_role']) ?>" disabled>
        </div>
        <button type="submit" class="btn btn-teal px-4">Save Changes</button>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>