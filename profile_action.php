<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
require_login();

$id = (int)$_SESSION['user_id'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (request_exceeds_post_max_size()) {
        $errors[] = 'The form is larger than the server allows. Choose a smaller picture and try again.';
    } elseif (!verify_csrf()) {
        $errors[] = 'Invalid security token.';
    } else {
        $fullName = trim($_POST['full_name'] ?? '');
        $bio = trim($_POST['bio'] ?? '');
        $interests = trim($_POST['interests'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $location = trim($_POST['location'] ?? '');

        if ($fullName === '') {
            $errors[] = 'Full name is required.';
        }

        $pictureFile = $_FILES['profile_picture'] ?? null;
        if ($pictureFile !== null && (int)($pictureFile['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            try {
                $profilePicture = store_uploaded_file(
                    $pictureFile,
                    'uploads/profiles',
                    [
                        'jpg' => ['image/jpeg'],
                        'jpeg' => ['image/jpeg'],
                        'png' => ['image/png'],
                        'webp' => ['image/webp'],
                    ],
                    2 * 1024 * 1024
                );

                $statement = $pdo->prepare('SELECT profile_picture FROM users WHERE id=?');
                $statement->execute([$id]);
                $oldPicture = $statement->fetchColumn();

                if (is_string($oldPicture) && str_starts_with($oldPicture, 'uploads/profiles/')) {
                    $oldPicturePath = __DIR__ . '/uploads/profiles/' . basename($oldPicture);
                    if (is_file($oldPicturePath) && !unlink($oldPicturePath)) {
                        error_log('Unable to remove the previous profile picture.');
                    }
                }

                $pdo->prepare('UPDATE users SET profile_picture=? WHERE id=?')->execute([$profilePicture, $id]);
            } catch (InvalidArgumentException | RuntimeException $exception) {
                $errors[] = $exception->getMessage();
            }
        }

        if (!$errors) {
            $pdo->prepare('UPDATE users SET full_name=?,bio=?,interests=?,phone=?,location=? WHERE id=?')
                ->execute([$fullName, $bio, $interests, $phone, $location, $id]);

            if (!empty($_POST['new_password'])) {
                if (!password_verify($_POST['current_password'] ?? '', $_SESSION['user']['password_hash'] ?? '')) {
                    $errors[] = 'Current password is incorrect.';
                } elseif (strlen($_POST['new_password']) < 8) {
                    $errors[] = 'New password must be at least 8 characters.';
                } else {
                    $pdo->prepare('UPDATE users SET password_hash=? WHERE id=?')
                        ->execute([password_hash($_POST['new_password'], PASSWORD_DEFAULT), $id]);
                }
            }

            if (!$errors) {
                $_SESSION['user'] = $pdo->query('SELECT * FROM users WHERE id=' . $id)->fetch();
                flash('success', 'Profile updated.');
                redirect('profile.php');
            }
        }
    }
}

$statement = $pdo->prepare('SELECT * FROM users WHERE id=?');
$statement->execute([$id]);
$user = $statement->fetch();
$pageTitle = 'My profile | YMCA Sierra Leone';
require __DIR__ . '/includes/header.php';
?>
<section class="card">
    <h1>My profile</h1>
    <?php if ($errors): ?>
        <div class="form-error">
            <ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul>
        </div>
    <?php endif; ?>
    <div class="form-grid">
        <?php if (!empty($user['profile_picture'])): ?>
            <img class="avatar" src="<?= e($user['profile_picture']) ?>" alt="Profile photo of <?= e($user['full_name']) ?>" width="96" height="96" loading="lazy" decoding="async" onerror="this.onerror=null;this.src='<?= e(site_path('assets/brand/logo-icon.svg')) ?>'">
        <?php else: ?>
            <div class="profile-avatar profile-avatar--image"><?= site_image('auth-logo') ?></div>
        <?php endif; ?>
        <form class="form-stack" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="field"><label for="full_name">Full name</label><input id="full_name" name="full_name" value="<?= e($user['full_name']) ?>" required></div>
            <div class="field"><label for="bio">Bio</label><textarea id="bio" name="bio"><?= e($user['bio']) ?></textarea></div>
            <div class="field"><label for="interests">Interests</label><input id="interests" name="interests" value="<?= e($user['interests']) ?>"></div>
            <div class="field"><label for="phone">Phone</label><input id="phone" name="phone" value="<?= e($user['phone']) ?>"></div>
            <div class="field"><label for="location">Location</label><input id="location" name="location" value="<?= e($user['location']) ?>"></div>
            <div class="field"><label for="profile_picture">Profile picture</label><input id="profile_picture" name="profile_picture" type="file" accept="image/jpeg,image/png,image/webp,.jpg,.jpeg,.png,.webp"></div>
            <div class="field"><label for="current_password">Current password (only when changing password)</label><input id="current_password" name="current_password" type="password"></div>
            <div class="field"><label for="new_password">New password</label><input id="new_password" name="new_password" type="password" minlength="8"></div>
            <button class="button button-primary">Save changes</button>
        </form>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
