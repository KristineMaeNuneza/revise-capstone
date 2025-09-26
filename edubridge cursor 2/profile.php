<?php
include 'includes/auth.php';
include 'includes/header.php';
require 'config/db.php';
$user_id = $_SESSION['user_id'];
$msg = '';
$error = '';
$user = $pdo->prepare('SELECT * FROM users WHERE id = ?');
$user->execute([$user_id]);
$user = $user->fetch();

// Handle profile update
if (isset($_POST['update_profile'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $stmt = $pdo->prepare('UPDATE users SET name=?, email=? WHERE id=?');
    $stmt->execute([$name, $email, $user_id]);
    $msg = 'Profile updated successfully! 🎉';
    $user['name'] = $name;
    $user['email'] = $email;
}

// Handle password change
if (isset($_POST['change_password'])) {
    $old = $_POST['old_password'];
    $new = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];
    
    if (!password_verify($old, $user['password'])) {
        $error = 'Old password is incorrect. ❌';
    } elseif ($new !== $confirm) {
        $error = 'New passwords do not match. ❌';
    } elseif (strlen($new) < 6) {
        $error = 'New password must be at least 6 characters. ❌';
    } else {
        $stmt = $pdo->prepare('UPDATE users SET password=? WHERE id=?');
        $stmt->execute([password_hash($new, PASSWORD_DEFAULT), $user_id]);
        $msg = 'Password changed successfully! 🔐';
    }
}
?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <h2 class="text-center mb-4">👤 My Profile</h2>
        
        <?php if ($msg): ?>
            <div class="alert alert-success text-center"><?= $msg ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-danger text-center"><?= $error ?></div>
        <?php endif; ?>

        <div class="row">
            <!-- Edit Profile Card -->
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-header text-center">
                        <h5 class="mb-0">✏️ Edit Profile</h5>
                    </div>
                    <div class="card-body">
                        <form method="post">
                            <div class="mb-3">
                                <label class="form-label">Name</label>
                                <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($user['name']) ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
                            </div>
                            <button type="submit" name="update_profile" class="btn btn-primary w-100">Save Changes</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Change Password Card -->
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-header text-center">
                        <h5 class="mb-0">🔐 Change Password</h5>
                    </div>
                    <div class="card-body">
                        <form method="post">
                            <div class="mb-3">
                                <label class="form-label">Old Password</label>
                                <input type="password" name="old_password" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">New Password</label>
                                <input type="password" name="new_password" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Confirm New Password</label>
                                <input type="password" name="confirm_password" class="form-control" required>
                            </div>
                            <button type="submit" name="change_password" class="btn btn-primary w-100">Change Password</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?> 