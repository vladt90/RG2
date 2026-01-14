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
                    <h2>Добро пожаловать в SofaLine!</h2>
                    <p>Комфортные диваны для дома и офиса</p>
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
            SofaLine — магазин диванов, где уют и стиль идут вместе. Подбираем модели для гостиной, кухни и офиса:
            от компактных прямых диванов до просторных угловых и модульных решений. Поможем выбрать ткань, цвет и
            размеры под ваш интерьер.
        </p>
    </section>

    <!-- Популярные товары -->
    <section class="section">
        <h2 class="section-title">Популярные диваны</h2>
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
                <div class="feature-icon">🛋️</div>
                <h3>Комфорт и качество</h3>
                <p>Надежные каркасы и приятные материалы обивки</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">🚚</div>
                <h3>Доставка и подъем</h3>
                <p>Привезем и поднимем диван в удобное время</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">🧵</div>
                <h3>Большой выбор тканей</h3>
                <p>Подберем фактуру и цвет под ваш интерьер</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">🛠️</div>
                <h3>Сборка и гарантия</h3>
                <p>Соберем и проверим на месте, дадим гарантию</p>
            </div>
        </div>
    </section>

    <!-- Как выбрать диван -->
    <section class="section">
        <h2 class="section-title">Как выбрать диван</h2>
        <p class="section-text">
            Мы собрали краткие советы, которые помогут подобрать диван по размеру, назначению и стилю интерьера.
        </p>
        <div class="features-grid">
            <div class="feature-item">
                <div class="feature-icon">📏</div>
                <h3>Размер и планировка</h3>
                <p>Измерьте пространство и оставьте проходы не менее 60–80 см.</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">🧩</div>
                <h3>Механизм</h3>
                <p>Для сна подойдёт «еврокнижка» или «тик‑так», для гостей — компактные варианты.</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">🧵</div>
                <h3>Ткань и уход</h3>
                <p>Для семьи и питомцев выбирайте износостойкие и легко чистящиеся ткани.</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">🎨</div>
                <h3>Цвет и стиль</h3>
                <p>Нейтральные оттенки универсальны, акцентные — добавляют характер интерьеру.</p>
            </div>
        </div>
    </section>
</div>
<?php require_once 'includes/footer.php'; ?>

