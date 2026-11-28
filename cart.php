<?php
session_start();
include_once('./db.php');
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';
    if ($action == 'remove_selected') {
        foreach ((array) ($_POST['selected'] ?? []) as $selected_id) unset($_SESSION['cart'][(int)$selected_id]);
    } elseif ($action == 'remove') {
        unset($_SESSION['cart'][$id]);
    } else {
        $sql = "SELECT id,stock FROM products WHERE id=$id AND active=1";
        $res = mysqli_query($conn, $sql);
        $row = mysqli_fetch_array($res, MYSQLI_ASSOC);
        $quantity = filter_var($_POST['quantity'] ?? 0, FILTER_VALIDATE_INT);
        $new_quantity = in_array($action, ['add', 'buy']) ? ($_SESSION['cart'][$id] ?? 0) + $quantity : $quantity;
        if ($row && in_array($action, ['add', 'buy', 'update']) && $quantity && $new_quantity > 0 && $new_quantity <= $row['stock']) {
            $_SESSION['cart'][$id] = $new_quantity;
        } else {
            $_SESSION['msg'] = 'Choose a quantity within available stock.';
        }
    }
    header('Location: ' . ($action == 'buy' && !isset($_SESSION['msg']) ? './checkout.php' : './cart.php'));
    exit;
}
$cart_products = [];
$total = 0;
foreach ($_SESSION['cart'] as $id => $quantity) {
    $id = (int) $id;
    $res = mysqli_query($conn, "SELECT p.*,c.name AS category FROM products p JOIN categories c ON c.id=p.category_id WHERE p.id=$id");
    $row = mysqli_fetch_array($res, MYSQLI_ASSOC);
    if ($row) {
        $row['quantity'] = $quantity;
        $cart_products[] = $row;
        $total += $row['price'] * $quantity;
    }
}
$page_title = 'Shopping Cart';
$auth_page = false;
include('./header.php');
?>
<div class="shopping-layout">
    <section class="cart-items">
        <form method="POST" id="cart-selection" class="cart-toolbar"><label class="check-line"><input type="checkbox" id="select-all">Select All</label><button name="action" value="remove_selected" class="plain-button">▤ Delete Selected</button></form>
        <?php foreach ($cart_products as $row): ?>
            <article class="cart-item">
                <input type="checkbox" name="selected[]" value="<?php echo $row['id']; ?>" form="cart-selection" aria-label="Select <?php echo htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8'); ?>">
                <img src="<?php echo htmlspecialchars($row['image'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8'); ?>">
                <div class="cart-item-copy">
                    <h2 class="grey-line"><?php echo htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8'); ?></h2>
                    <p class="grey-line short"><?php echo htmlspecialchars($row['category'], ENT_QUOTES, 'UTF-8'); ?></p>
                    <p class="grey-line short">Price: Rs.<?php echo number_format($row['price'], 2); ?></p>
                </div>
                <form method="POST" class="quantity-form"><input type="hidden" name="id" value="<?php echo $row['id']; ?>"><label class="sr-only" for="quantity-<?php echo $row['id']; ?>">Quantity</label><input id="quantity-<?php echo $row['id']; ?>" type="number" name="quantity" min="1" max="<?php echo $row['stock']; ?>" value="<?php echo $row['quantity']; ?>" required><button name="action" value="update">Update</button><button name="action" value="remove" formnovalidate aria-label="Remove <?php echo htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8'); ?>">×</button></form>
            </article>
        <?php endforeach; ?>
        <?php if (!$cart_products): ?><p class="empty-state">Your cart is empty. <a href="./products.php">Browse Products</a></p><?php endif; ?>
    </section>
    <aside class="order-summary">
        <h1>Order Summary</h1>
        <?php include('./order-summary.php'); ?>
        <p class="summary-total">Total Rs.<?php echo number_format($total, 2); ?></p>
        <?php if ($cart_products): ?><a class="btn wide" href="./checkout.php">Proceed to Checkout</a><?php endif; ?>
    </aside>
</div>
<?php include('./footer.php'); ?>