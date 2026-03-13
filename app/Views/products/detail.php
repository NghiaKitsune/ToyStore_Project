<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div style="display: flex; gap: 30px;">
    <div style="width: 40%;">
        <?php $image = !empty($product['image_url']) ? $product['image_url'] : 'https://placehold.co/400x400?text=No+Image'; ?>
        <img src="<?php echo htmlspecialchars($image); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" style="width: 100%; border: 1px solid #ccc;">
    </div>
    
    <div style="width: 60%;">
        <h2><?php echo htmlspecialchars($product['name']); ?></h2>
        <h3 style="color: red;">$<?php echo number_format($product['price'], 2); ?></h3>
        
        <p><strong>Stock:</strong> <?php echo $product['stock_qty']; ?> items</p>
        <p><strong>Description:</strong></p>
        <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
        
        <form action="/ToyStore_Project/public/cart/add" method="POST" style="margin-top: 20px;">
            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
            <label for="qty">Quantity:</label>
            <input type="number" id="qty" name="qty" value="1" min="1" max="<?php echo $product['stock_qty']; ?>" style="width: 60px; padding: 5px;">
            <button type="submit" style="background: green; color: white; border: none; padding: 10px 20px; cursor: pointer; margin-left: 10px;">
                Add to Cart
            </button>
        </form>
        
        <br>
        <a href="/ToyStore_Project/public/products" style="text-decoration: none; color: blue;">&larr; Back to Products</a>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>