<?php
require_once 'config.php';
require_once 'functions.php';
if (is_logged_in()) redirect('dashboard.php');
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $student_id = trim($_POST['student_id'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($name === '' || strlen($name) > 100) $errors[] = 'Enter a valid name (maximum 100 characters).';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
    if ($student_id === '' || strlen($student_id) > 40) $errors[] = 'Enter your student ID.';
    if (strlen($password) < 8) $errors[] = 'Password must contain at least 8 characters.';
    if (!$errors) {
        $stmt = $conn->prepare('SELECT id FROM users WHERE email = ? OR student_id = ?');
        $stmt->bind_param('ss', $email, $student_id);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $errors[] = 'Email or student ID is already registered.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare('INSERT INTO users (name,email,student_id,password_hash) VALUES (?,?,?,?)');
            $stmt->bind_param('ssss', $name, $email, $student_id, $hash);
            $stmt->execute();
            set_flash('Registration successful. Please log in.');
            redirect('login.php');
        }
    }
}
$page_title = 'Create Account';
require 'header.php';
?>
<div class="form-wrap"><div class="form-card">
  <p class="eyebrow">Join your campus</p><h1>Create account</h1>
  <?php foreach ($errors as $error): ?><div class="alert error"><?= e($error) ?></div><?php endforeach; ?>
  <form method="post">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <label>Full name<input name="name" maxlength="100" required value="<?= e($_POST['name'] ?? '') ?>"></label>
    <label>College email<input type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>"></label>
    <label>Student USN / ID<input name="student_id" maxlength="40" required value="<?= e($_POST['student_id'] ?? '') ?>"></label>
    <label>Password<input type="password" name="password" minlength="8" required></label>
    <button class="btn full">Create Account</button>
  </form>
  <p class="muted center">Already registered? <a href="login.php">Log in</a></p>
</div></div>
<?php require 'footer.php'; ?>
