<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && request_exceeds_post_max_size()) {
    flash('error', 'The form is larger than the server allows. Choose a smaller file and try again.');
    redirect('resources.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        flash('error', 'Invalid security token.');
    } else {
        $action = $_POST['action'] ?? '';
        if ($action === 'delete') {
            $pdo->prepare('DELETE FROM resources WHERE id=?')->execute([(int)$_POST['id']]);
            flash('success', 'Resource deleted.');
        } elseif ($action === 'create') {
            $fileUrl = trim($_POST['file_or_url'] ?? '');
            $type = 'link';
            $uploadedFile = $_FILES['resource_file'] ?? null;

            if ($uploadedFile !== null && (int)($uploadedFile['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                $allowedTypes = [
                    'pdf' => ['application/pdf'],
                    'txt' => ['text/plain'],
                    'csv' => ['text/csv', 'text/plain', 'application/csv', 'application/vnd.ms-excel'],
                    'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/zip'],
                    'xlsx' => ['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/zip'],
                    'pptx' => ['application/vnd.openxmlformats-officedocument.presentationml.presentation', 'application/zip'],
                ];

                try {
                    $fileUrl = store_uploaded_file($uploadedFile, 'uploads/resources', $allowedTypes, 8 * 1024 * 1024);
                    $type = 'file';
                } catch (InvalidArgumentException | RuntimeException $exception) {
                    flash('error', $exception->getMessage());
                    redirect('resources.php');
                }
            }

            $pdo->prepare('INSERT INTO resources(title,description,category,file_or_url,type,uploaded_by) VALUES(?,?,?,?,?,?)')
                ->execute([
                    trim($_POST['title'] ?? ''),
                    trim($_POST['description'] ?? ''),
                    trim($_POST['category'] ?? ''),
                    $fileUrl,
                    $type,
                    (int)$_SESSION['user_id'],
                ]);
            flash('success', 'Resource added.');
        }
        redirect('resources.php');
    }
}

$resources = $pdo->query('SELECT * FROM resources ORDER BY created_at DESC')->fetchAll();
$pageTitle = 'Manage resources';
require __DIR__ . '/../includes/header.php';
?>
<h1>Manage resources</h1>
<section class="card">
    <h2>Add resource</h2>
    <form class="form-grid" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="create">
        <div class="field"><label>Title</label><input name="title" required></div>
        <div class="field"><label>Category</label><input name="category" required></div>
        <div class="field"><label>Description</label><textarea name="description"></textarea></div>
        <div class="field"><label>External URL</label><input name="file_or_url" type="url"></div>
        <div class="field"><label>Or upload file</label><input name="resource_file" type="file" accept=".pdf,.txt,.csv,.docx,.xlsx,.pptx"></div>
        <button class="button button-primary">Add resource</button>
    </form>
</section>
<section class="section">
    <?php foreach ($resources as $resource): ?>
        <article class="card">
            <h2><?= e($resource['title']) ?></h2>
            <p><?= e($resource['category']) ?></p>
            <form method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= (int)$resource['id'] ?>">
                <button class="button button-danger" onclick="return confirm('Delete this resource?')">Delete</button>
            </form>
        </article>
    <?php endforeach; ?>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
