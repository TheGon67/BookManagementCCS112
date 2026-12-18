<?php
declare(strict_types=1);
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/helpers.php';
$pageTitle = 'Home';
$totalTitles = (int) $pdo->query('SELECT COUNT(*) FROM books')->fetchColumn();
$totalCopies = (int) $pdo->query('SELECT COALESCE(SUM(quantity), 0) FROM books')->fetchColumn();
$totalCategories = (int) $pdo->query('SELECT COUNT(*) FROM categories')->fetchColumn();
$recent = $pdo->query(
 'SELECT b.id, b.title, b.author, c.name AS category_name
 FROM books b
 LEFT JOIN categories c ON c.id = b.category_id
 ORDER BY b.created_at DESC, b.id DESC
 LIMIT 5'
)->fetchAll();
require_once __DIR__ . '/includes/header.php';
?>
<h1>Welcome to the Library Book Management System</h1>
<p class="muted">Keep track of every book in the library: add, search, update and remove records.</p>
<div class="stats">
 <div class="card stat">
 <span class="stat-number"><?= $totalTitles ?></span>
 <span class="stat-label">Book titles</span>
 </div>
 <div class="card stat">
 <span class="stat-number"><?= $totalCopies ?></span>
 <span class="stat-label">Total copies</span>
 </div>
 <div class="card stat">
 <span class="stat-number"><?= $totalCategories ?></span>
 <span class="stat-label">Categories</span>
 </div>
</div>
<div class="page-head">
 <h2>Recently added</h2>
 <a class="btn btn-primary" href="<?= BASE_URL ?>/books/add.php">+ Add Book</a>
</div>
<div class="table-wrap">
 <table class="table">
 <thead>
 <tr><th>Title</th><th>Author</th><th>Category</th></tr>
 </thead>
 <tbody>
 <?php foreach ($recent as $book): ?>
 <tr>
 <td><?= e($book['title']) ?></td>
 <td><?= e($book['author']) ?></td>
 <td><?= e($book['category_name'] ?? 'Uncategorized') ?></td>
 </tr>
 <?php endforeach; ?>
 <?php if (count($recent) === 0): ?>
 <tr><td colspan="3" class="empty">No books yet.</td></tr>
 <?php endif; ?>
 </tbody>
 </table>
</div>
<p><a href="<?= BASE_URL ?>/books/list.php">View all books &rarr;</a></p>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
