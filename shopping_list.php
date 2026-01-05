<?php
$pageTitle = "Список покупок";
require_once 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$conn = getDBConnection();

$shopping_list = array();
$query = "SELECT sl.*, p.name, p.price, p.image, p.stock_quantity 
          FROM shopping_lists sl 
          JOIN products p ON sl.product_id = p.id 
          WHERE sl.user_id = ? 
          ORDER BY sl.added_at DESC";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $shopping_list[] = $row;
}
$stmt->close();
$conn->close();

$total = 0;
foreach ($shopping_list as $item) {
    $total += $item['price'] * $item['quantity'];
}
?>
<div class="container">
    <section class="section">
        <h2 class="section-title">Мой список покупок</h2>
        
        <?php if (empty($shopping_list)): ?>
            <div class="empty-list">
                <p>Ваш список покупок пуст</p>
                <a href="shop.php" class="btn-primary">Перейти в магазин</a>
            </div>
        <?php else: ?>
            <div class="shopping-list">
                <?php foreach ($shopping_list as $item): ?>
                    <div class="shopping-list-item">
                        <div class="item-image">
                            <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                        </div>
                        <div class="item-info">
                            <h3><a href="product.php?id=<?php echo $item['product_id']; ?>"><?php echo htmlspecialchars($item['name']); ?></a></h3>
                            <p>Количество: <?php echo $item['quantity']; ?> шт.</p>
                            <p class="item-price"><?php echo number_format($item['price'] * $item['quantity'], 2, '.', ' '); ?> ₽</p>
                        </div>
                        <button class="btn-remove" onclick="removeFromShoppingList(<?php echo $item['product_id']; ?>)">Удалить</button>
                    </div>
                <?php endforeach; ?>
                
                <div class="shopping-total">
                    <h3>Итого: <span><?php echo number_format($total, 2, '.', ' '); ?> ₽</span></h3>
                </div>
            </div>
        <?php endif; ?>
    </section>
</div>
<?php require_once 'includes/footer.php'; ?>

