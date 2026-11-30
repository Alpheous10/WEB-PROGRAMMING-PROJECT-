<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';

if (is_logged_in()) {
    redirect('dashboard.php');
}

$errors = [];
$data = ['full_name' => '', 'email' => '', 'phone' => '', 'location' => '', 'interests' => []];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $errors[] = 'Your session expired. Please try again.';
    } else {
        $data['full_name'] = trim($_POST['full_name'] ?? '');
        $data['email'] = trim($_POST['email'] ?? '');
        $data['phone'] = trim($_POST['phone'] ?? '');
        $data['location'] = trim($_POST['location'] ?? '');
        $data['interests'] = $_POST['interests'] ?? [];
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        if ($data['full_name'] === '') {
            $errors[] = 'Full name is required.';
        }
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Enter a valid email address.';
        }
        if (strlen($password) < 8 || !preg_match('/[A-Za-z]/', $password) || !preg_match('/[0-9]/', $password)) {
            $errors[] = 'Password must contain at least 8 characters, a letter and a number.';
        }
        if ($password !== $confirm) {
            $errors[] = 'Passwords do not match.';
        }

        if (!$errors) {
            $statement = $pdo->prepare('SELECT id FROM users WHERE email=?');
            $statement->execute([$data['email']]);
            if ($statement->fetch()) {
                $errors[] = 'That email is already registered.';
            }
        }

        if (!$errors) {
            try {
                $pdo->prepare('INSERT INTO users(full_name,email,password_hash,interests,phone,location) VALUES(?,?,?,?,?,?)')
                    ->execute([
                        $data['full_name'],
                        $data['email'],
                        password_hash($password, PASSWORD_DEFAULT),
                        implode(', ', array_map('strval', $data['interests'])),
                        $data['phone'],
                        $data['location'],
                    ]);
                flash('success', 'Account created. Please log in.');
                redirect('login.php');
            } catch (PDOException $exception) {
                error_log($exception->__toString());
                $errors[] = 'We could not create your account.';
            }
        }
    }
}

$pageTitle = 'Sign up | YMCA Sierra Leone';
require __DIR__ . '/includes/header.php';
?>
<section class="auth-layout">
    <div class="auth-content">
        <?= site_image('auth-logo', false, 'auth-logo') ?>
        <div class="card auth-card">
            <div class="auth-heading">
                <span class="eyebrow">Your next step starts here</span>
                <h1>Join the community</h1>
                <p>Create a member profile to access training, events and mentorship.</p>
            </div>
            <?php if ($errors): ?>
                <div class="form-error" role="alert">
                    <ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul>
                </div>
            <?php endif; ?>
            <form class="form-stack" method="post" action="<?= e(site_path('signup_action.php')) ?>" data-password-validation>
                <?= csrf_field() ?>
                <div class="field"><label for="full_name">Full name</label><input id="full_name" name="full_name" autocomplete="name" value="<?= e($data['full_name']) ?>" required></div>
                <div class="field"><label for="email">Email</label><input id="email" name="email" type="email" autocomplete="email" value="<?= e($data['email']) ?>" required></div>
                <div class="field"><label for="password">Password</label><div class="password-wrap"><input id="password" name="password" type="password" autocomplete="new-password" minlength="8" required><button class="password-toggle" type="button" data-password-toggle="password" aria-controls="password" aria-label="Show password">Show</button></div></div>
                <div class="field"><label for="confirm_password">Confirm password</label><div class="password-wrap"><input id="confirm_password" name="confirm_password" type="password" autocomplete="new-password" minlength="8" required><button class="password-toggle" type="button" data-password-toggle="confirm_password" aria-controls="confirm_password" aria-label="Show confirm password">Show</button></div></div>
                <div class="field"><label for="phone">Phone (optional)</label><input id="phone" name="phone" autocomplete="tel" value="<?= e($data['phone']) ?>"></div>
                <div class="field"><label for="location">Location (optional)</label><input id="location" name="location" autocomplete="address-level2" value="<?= e($data['location']) ?>"></div>
                <fieldset class="field unstyled-fieldset">
                    <legend class="field-label">Interests</legend>
                    <div class="chip-group">
                        <?php foreach (['Digital Skills', 'Leadership', 'Health', 'Entrepreneurship', 'Financial Literacy', 'Faith and Service'] as $interest): ?>
                            <label class="chip-option"><input type="checkbox" name="interests[]" value="<?= e($interest) ?>" <?= in_array($interest, $data['interests'], true) ? 'checked' : '' ?>><span><?= e($interest) ?></span></label>
                        <?php endforeach; ?>
                    </div>
                </fieldset>
                <button class="button button-primary">Create member profile</button>
                <p class="form-foot">Already a member? <a href="<?= e(site_path('login.php')) ?>">Log in</a></p>
            </form>
        </div>
    </div>
    <div class="auth-photo"><?= site_image('auth') ?></div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
