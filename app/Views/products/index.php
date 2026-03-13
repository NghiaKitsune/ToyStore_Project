<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<h2>Our Products</h2>

<div style="display: flex; flex-wrap: wrap; gap: 20px;">
    <?php if (!empty($products)): ?>
        <?php foreach ($products as $p): ?>
            <div style="border: 1px solid #ccc; padding: 15px; width: 200px; text-align: center;">
                <?php $image = !empty($p['image_url']) ? $p['image_url'] : 'https://placehold.co/200x200?text=No+Image'; ?>
                <img src="<?php echo htmlspecialchars($image); ?>" alt="<?php echo htmlspecialchars($p['name']); ?>" style="width: 100%; height: 150px; object-fit: cover;">
                
                <h4><?php echo htmlspecialchars($p['name']); ?></h4>
                <p style="color: red; font-weight: bold;">$<?php echo number_format($p['price'], 2); ?></p>
                
                <a href="/ToyStore_Project/public/product?id=<?php echo $p['id']; ?>" style="display: inline-block; background: #333; color: #fff; padding: 5px 10px; text-decoration: none;">View Details</a>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>No products available right now.</p>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>