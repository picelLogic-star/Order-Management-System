<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e($string) {
    return htmlspecialchars((string)($string ?? ''), ENT_QUOTES, 'UTF-8');
}

function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit;
    }
}

function isAdmin() {
    return isset($_SESSION['user_role']) &&$_SESSION['user_role'] === 'Admin';
}

function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        setFlash('danger', 'Access Denied: Only Admins can access that section.');
        header("Location: dashboard.php");
        exit;
    }
}

function setFlash($type, $message) {$_SESSION['flash'] = ['type' => $type, 'message' =>$message];
}

function displayFlash() {
    if (isset($_SESSION['flash'])) {
        $f =$_SESSION['flash'];
        unset($_SESSION['flash']);
        $alertClass =$f['type'] === 'success' ? 'alert-success' : 'alert-danger';
        echo "<div class='alert {$alertClass} alert-dismissible fade show rounded-3 shadow-sm' role='alert'>
                " . e($f['message']) . "
                <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
              </div>";
    }
}

function statusBadge($status) {
    $map = [ 'Completed'  => 'badge-soft-success', 'Active'     => 'badge-soft-success', 'Processing' => 'badge-soft-info', 'Pending'    => 'badge-soft-warning', 'On Leave'   => 'badge-soft-warning', 'Cancelled'  => 'badge-soft-danger', 'Inactive'   => 'badge-soft-danger', ];$cls = $map[$status] ?? 'badge-soft-secondary';
    return "<span class='status-badge {$cls}'>" . e($status) . "</span>";
}
function pkr($amount) {
    return 'PKR ' . number_format((float)$amount, 2);
}
?>