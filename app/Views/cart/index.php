<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<h2>Your Shopping Cart</h2>

<?php if (empty($cartItems)): ?>
    <p>Your cart is currently empty.</p>
    <a href="/ToyStore_Project/public/products" style="text-decoration: none; color: blue;">&larr; Continue Shopping</a>
<?php else: ?>
    <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
        <thead>
            <tr style="background-color: #f1f1f1; text-align: left;">
                <th style="padding: 10px; border: 1px solid #ccc;">Product</th>
                <th style="padding: 10px; border: 1px solid #ccc;">Price</th>
                <th style="padding: 10px; border: 1px solid #ccc;">Quantity</th>
                <th style="padding: 10px; border: 1px solid #ccc;">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($cartItems as $item): ?>
                <tr>
                    <td style="padding: 10px; border: 1px solid #ccc;">
                        <strong><?php echo htmlspecialchars($item['name']); ?></strong>
                    </td>
                    <td style="padding: 10px; border: 1px solid #ccc;">
                        $<?php echo number_format($item['price'], 2); ?>
                    </td>
                    <td style="padding: 10px; border: 1px solid #ccc;">
                        <?php echo $item['cart_qty']; ?>
                    </td>
                    <td style="padding: 10px; border: 1px solid #ccc; color: red; font-weight: bold;">
                        $<?php echo number_format($item['subtotal'], 2); ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div style="text-align: right;">
        <h3>Total: <span style="color: red;">$<?php echo number_format($totalPrice, 2); ?></span></h3>
        <a href="/ToyStore_Project/public/checkout" style="background: #333; color: white; padding: 10px 20px; text-decoration: none; display: inline-block;">
            Proceed to Checkout
        </a>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>