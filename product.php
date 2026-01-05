<?php
$pageTitle = "Товар";
require_once 'includes/header.php';

$productId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($productId <= 0) {
    header('Location: shop.php');
    exit;
}

$conn = getDBConnection();
$stmt = $conn->prepare("SELECT p.*, c.name as category_name FROM products p 
                        LEFT JOIN categories c ON p.category_id = c.id 
                        WHERE p.id = ?");
$stmt->bind_param("i", $productId);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();
$stmt->close();
$conn->close();

if (!$product) {
    header('Location: shop.php');
    exit;
}

$characteristics = !empty($product['characteristics']) ? explode("\n", $product['characteristics']) : array();
?>
<div class="container">
    <section class="section">
        <div class="product-detail">
            <div class="product-image-large">
                <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
            </div>
            <div class="product-info-large">
                <h1><?php echo htmlspecialchars($product['name']); ?></h1>
                <p class="product-category">Категория: <strong><?php echo htmlspecialchars(isset($product['category_name']) ? $product['category_name'] : 'Без категории'); ?></strong></p>
                <div class="product-price-large"><?php echo number_format($product['price'], 2, '.', ' '); ?> ₽</div>
                
                <div class="stock-info <?php echo $product['stock_quantity'] < 5 ? 'low' : ''; ?>">
                    <?php if ($product['stock_quantity'] > 0): ?>
                        В наличии: <?php echo $product['stock_quantity']; ?> шт.
                    <?php else: ?>
                        Нет в наличии
                    <?php endif; ?>
                </div>

                <div class="product-description-full">
                    <h3>Описание</h3>
                    <p><?php echo nl2br(htmlspecialchars($product['full_description'] ? $product['full_description'] : $product['description'])); ?></p>
                </div>

                <?php if (!empty($characteristics)): ?>
                    <div class="product-characteristics">
                        <h3>Характеристики</h3>
                        <ul>
                            <?php foreach ($characteristics as $char): ?>
                                <?php if (!empty(trim($char))): ?>
                                    <li><?php echo htmlspecialchars(trim($char)); ?></li>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <?php if (isset($_SESSION['user_id'])): ?>
                    <button class="btn-add-to-list" onclick="addToShoppingList(<?php echo $product['id']; ?>)">
                        Добавить в список покупок
                    </button>
                <?php else: ?>
                    <p class="login-prompt">
                        <a href="login.php">Войдите</a>, чтобы добавить товар в список покупок
                    </p>
                <?php endif; ?>
            </div>
        </div>
    </section>
</div>
<?php require_once 'includes/footer.php'; ?>

