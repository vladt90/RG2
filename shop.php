<?php
$pageTitle = "Магазин";
require_once 'includes/header.php';

$conn = getDBConnection();
$viewMode = isset($_GET['view']) ? $_GET['view'] : 'grid';

$products = array();
$query = "SELECT p.*, c.name as category_name FROM products p 
          LEFT JOIN categories c ON p.category_id = c.id 
          ORDER BY p.id DESC";
$result = $conn->query($query);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}
$conn->close();
?>
<div class="container">
    <section class="section">
        <h2 class="section-title">Каталог диванов</h2>
        
        <div class="view-mode-toggle">
            <button class="<?php echo $viewMode === 'grid' ? 'active' : ''; ?>" onclick="changeViewMode('grid')">Сетка</button>
            <button class="<?php echo $viewMode === 'table' ? 'active' : ''; ?>" onclick="changeViewMode('table')">Таблица</button>
        </div>

        <!-- Режим сетки -->
        <div id="grid-view" style="display: <?php echo $viewMode === 'grid' ? 'block' : 'none'; ?>;">
            <div class="products-grid">
                <?php foreach ($products as $product): ?>
                    <div class="product-card" onclick="window.location.href='product.php?id=<?php echo $product['id']; ?>'">
                        <div class="product-image">
                            <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                        </div>
                        <div class="product-overlay">
                            <button>Подробнее</button>
                        </div>
                        <div class="product-info">
                            <div class="product-name"><?php echo htmlspecialchars($product['name']); ?></div>
                            <div class="product-description"><?php echo htmlspecialchars(mb_substr($product['description'], 0, 80)) . '...'; ?></div>
                            <div class="product-price"><?php echo number_format($product['price'], 2, '.', ' '); ?> ₽</div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Режим таблицы -->
        <div id="table-view" style="display: <?php echo $viewMode === 'table' ? 'block' : 'none'; ?>;">
            <table class="products-table">
                <thead>
                    <tr>
                        <th>Изображение</th>
                        <th>Название</th>
                        <th>Категория</th>
                        <th>Описание</th>
                        <th>Цена</th>
                        <th>Действие</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td><img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="table-image"></td>
                            <td><strong><?php echo htmlspecialchars($product['name']); ?></strong></td>
                            <td><?php echo htmlspecialchars(isset($product['category_name']) ? $product['category_name'] : 'Без категории'); ?></td>
                            <td><?php echo htmlspecialchars(mb_substr($product['description'], 0, 100)) . '...'; ?></td>
                            <td><strong class="price"><?php echo number_format($product['price'], 2, '.', ' '); ?> ₽</strong></td>
                            <td><a href="product.php?id=<?php echo $product['id']; ?>" class="btn-view">Подробнее</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
<?php require_once 'includes/footer.php'; ?>

