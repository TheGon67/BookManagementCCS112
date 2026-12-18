<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/validation.php';

$pageTitle = 'Add Book';
$errors = [];
$old = [
    'title'          => '',
    'author'         => '',
    'isbn'           => '',
    'category_id'    => '',
    'year_published' => '',
    'quantity'       => '1',
];

$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name ASC')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        $errors['form'] = 'Your session expired. Please submit the form again.';
    } else {
        [$errors, $old] = validate_book($pdo, $_POST);
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$errors) {
    try {
        $stmt = $pdo->prepare(
            'INSERT INTO books (title, author, isbn, category_id, year_published, quantity)
             VALUES (:title, :author, :isbn, :category_id, :year_published, :quantity)'
        );
        $stmt->execute([
            ':title'          => $old['title'],
            ':author'         => $old['author'],
            ':isbn'           => $old['isbn'],
            ':category_id'    => (int) $old['category_id'],
            ':year_published' => (int) $old['year_published'],
            ':quantity'       => (int) $old['quantity'],
        ]);
        set_flash('success', 'Book "' . $old['title'] . '" was added successfully.');
        redirect('/books/list.php');
    } catch (PDOException $ex) {
        if ($ex->getCode() === '23000') { // duplicate ISBN (UNIQUE key)
            $errors['isbn'] = 'A book with this ISBN already exists.';
        } else {
            $errors['form'] = 'Could not save the book. Please try again.';
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>
<div class="page-head">
    <h1>Add Book</h1>
    <a class="btn btn-secondary" href="<?= BASE_URL ?>/books/list.php">&larr; Back to list</a>
</div>

<?php if ($errors): ?>
    <div class="alert alert-error" role="alert">
        <?= isset($errors['form']) ? e($errors['form']) : 'Please fix the highlighted fields and try again.' ?>
    </div>
<?php endif; ?>

<form method="post" action="<?= BASE_URL ?>/books/add.php" class="card form book-form">
    <?= csrf_field() ?>

    <div class="form-group">
        <label for="title">Title</label>
        <input type="text" id="title" name="title" maxlength="255" required
               value="<?= e($old['title']) ?>">
        <?php if (isset($errors['title'])): ?><span class="field-error"><?= e($errors['title']) ?></span><?php endif; ?>
    </div>

    <div class="form-group">
        <label for="author">Author</label>
        <input type="text" id="author" name="author" maxlength="255" required
               value="<?= e($old['author']) ?>">
        <?php if (isset($errors['author'])): ?><span class="field-error"><?= e($errors['author']) ?></span><?php endif; ?>
    </div>

    <div class="form-group">
        <label for="isbn">ISBN</label>
        <input type="text" id="isbn" name="isbn" maxlength="20" required placeholder="e.g. 978-0-13-235088-4"
               value="<?= e($old['isbn']) ?>">
        <?php if (isset($errors['isbn'])): ?><span class="field-error"><?= e($errors['isbn']) ?></span><?php endif; ?>
    </div>

    <div class="form-group">
        <label for="category_id">Category</label>
        <select id="category_id" name="category_id" required>
            <option value="">-- Choose a category --</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= (int) $cat['id'] ?>"
                    <?= (string) $cat['id'] === (string) $old['category_id'] ? 'selected' : '' ?>>
                    <?= e($cat['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php if (isset($errors['category_id'])): ?><span class="field-error"><?= e($errors['category_id']) ?></span><?php endif; ?>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label for="year_published">Year Published</label>
            <input type="number" id="year_published" name="year_published" min="1000" max="<?= (int) date('Y') + 1 ?>" required
                   value="<?= e($old['year_published']) ?>">
            <?php if (isset($errors['year_published'])): ?><span class="field-error"><?= e($errors['year_published']) ?></span><?php endif; ?>
        </div>

        <div class="form-group">
            <label for="quantity">Quantity</label>
            <input type="number" id="quantity" name="quantity" min="0" max="100000" required
                   value="<?= e($old['quantity']) ?>">
            <?php if (isset($errors['quantity'])): ?><span class="field-error"><?= e($errors['quantity']) ?></span><?php endif; ?>
        </div>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Save Book</button>
        <a class="btn btn-secondary" href="<?= BASE_URL ?>/books/list.php">Cancel</a>
    </div>
</form>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>