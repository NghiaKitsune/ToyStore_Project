<?php require_once 'layouts/header.php'; ?>

<h1>Welcome to our ToyStore!</h1>
<p>Find the best toys for your kids.</p>

<h3>Our Categories:</h3>
<ul>
    <?php if (!empty($categories)): ?>
        <?php foreach ($categories as $cat): ?>
            <li><?php echo htmlspecialchars($cat['name']); ?></li>
        <?php endforeach; ?>
    <?php else: ?>
        <li>No categories available at the moment.</li>
    <?php endif; ?>
</ul>

<?php require_once 'layouts/footer.php'; ?>