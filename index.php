<?php
$pageTitle = "Главная";
require_once 'includes/header.php';

$conn = getDBConnection();
$products = array();
$result = $conn->query("SELECT * FROM products ORDER BY id DESC LIMIT 6");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}

// Получаем товары для слайд-шоу (первые 3)
$slideshow_products = array();
$slideshow_result = $conn->query("SELECT * FROM products ORDER BY id DESC LIMIT 3");
if ($slideshow_result) {
    while ($row = $slideshow_result->fetch_assoc()) {
        $slideshow_products[] = $row;
    }
}
$conn->close();
?>
<div class="container">
    <!-- Слайд-шоу -->
    <div class="slideshow-container">
        <?php if (!empty($slideshow_products)): ?>
            <?php foreach ($slideshow_products as $index => $slide_product): ?>
                <div class="slide <?php echo $index === 0 ? 'active' : ''; ?>" data-slide="<?php echo $index; ?>">
                    <img src="<?php echo htmlspecialchars($slide_product['image']); ?>" alt="<?php echo htmlspecialchars($slide_product['name']); ?>" class="slide-image">
                    <div class="slide-title-top">
                        <h2><?php echo htmlspecialchars($slide_product['name']); ?></h2>
                    </div>
                    <div class="slide-content">
                        <p><?php echo htmlspecialchars(mb_substr($slide_product['description'], 0, 100)); ?>...</p>
                        <a href="product.php?id=<?php echo $slide_product['id']; ?>" class="slide-button">Подробнее</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="slide active">
                <div class="slide-fallback">
                    <h2>Добро пожаловать в TechStore!</h2>
                    <p>Лучшая электроника по выгодным ценам</p>
                </div>
            </div>
        <?php endif; ?>
        <button class="slideshow-nav prev" onclick="changeSlide(-1)">❮</button>
        <button class="slideshow-nav next" onclick="changeSlide(1)">❯</button>
        <div class="slideshow-dots">
            <?php for ($i = 0; $i < count($slideshow_products); $i++): ?>
                <span class="dot <?php echo $i === 0 ? 'active' : ''; ?>" onclick="currentSlide(<?php echo $i + 1; ?>)"></span>
            <?php endfor; ?>
        </div>
    </div>

    <!-- О магазине -->
    <section class="section">
        <h2 class="section-title">О нашем магазине</h2>
        <p class="section-text">
            Добро пожаловать в TechStore - ведущий интернет-магазин электроники! Мы предлагаем широкий ассортимент 
            качественной техники от проверенных производителей. У нас вы найдете смартфоны, ноутбуки, планшеты, 
            наушники и многое другое. Мы гарантируем оригинальность товаров, быструю доставку и отличный сервис.
        </p>
    </section>

    <!-- Популярные товары -->
    <section class="section">
        <h2 class="section-title">Популярные товары</h2>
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
    </section>

    <!-- Преимущества -->
    <section class="section">
        <h2 class="section-title">Почему выбирают нас?</h2>
        <div class="features-grid">
            <div class="feature-item">
                <div class="feature-icon">✅</div>
                <h3>Гарантия качества</h3>
                <p>Все товары оригинальные с официальной гарантией</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">🚚</div>
                <h3>Быстрая доставка</h3>
                <p>Доставка по всей России в течение 1-3 дней</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">💰</div>
                <h3>Лучшие цены</h3>
                <p>Конкурентные цены и регулярные акции</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">🎧</div>
                <h3>Поддержка 24/7</h3>
                <p>Круглосуточная поддержка клиентов</p>
            </div>
        </div>
    </section>
</div>
<?php require_once 'includes/footer.php'; ?>

