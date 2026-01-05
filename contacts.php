<?php
$pageTitle = "Контакты";
require_once 'includes/header.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $message = isset($_POST['message']) ? trim($_POST['message']) : '';
    
    if (empty($name) || empty($email) || empty($message)) {
        $error = 'Заполните все поля';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Некорректный email';
    } else {
        $conn = getDBConnection();
        $user_id = $_SESSION['user_id'];
        $stmt = $conn->prepare("INSERT INTO feedback (user_id, name, email, message) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isss", $user_id, $name, $email, $message);
        
        if ($stmt->execute()) {
            $success = 'Сообщение успешно отправлено! Мы свяжемся с вами в ближайшее время.';
        } else {
            $error = 'Ошибка при отправке сообщения';
        }
        
        $stmt->close();
        $conn->close();
    }
}
?>
<div class="container">
    <section class="section">
        <h2 class="section-title">Контакты</h2>
        
        <div class="contacts-layout">
            <div class="contacts-info">
                <h3>Свяжитесь с нами</h3>
                <div class="contact-item">
                    <strong>📧 Email:</strong> info@techstore.ru
                </div>
                <div class="contact-item">
                    <strong>📞 Телефон:</strong> +7 (495) 123-45-67
                </div>
                <div class="contact-item">
                    <strong>📍 Адрес:</strong> г. Москва, ул. Техническая, д. 10
                </div>
                
                <h3 style="margin-top: 30px;">Режим работы:</h3>
                <p>Понедельник - Пятница: 9:00 - 21:00</p>
                <p>Суббота - Воскресенье: 10:00 - 20:00</p>
            </div>
            
            <div class="contacts-form">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <h3>Форма обратной связи</h3>
                    
                    <?php if ($error): ?>
                        <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
                    <?php endif; ?>
                    
                    <?php if ($success): ?>
                        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="form-group">
                            <label for="name">Ваше имя:</label>
                            <input type="text" id="name" name="name" required value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : (isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : ''); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="email">Email:</label>
                            <input type="email" id="email" name="email" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="message">Сообщение:</label>
                            <textarea id="message" name="message" required><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                        </div>
                        
                        <button type="submit" class="btn-primary">Отправить</button>
                    </form>
                <?php else: ?>
                    <div class="login-prompt-box">
                        <h3>Форма обратной связи</h3>
                        <p>Для отправки сообщения необходимо <a href="login.php">войти</a> в систему</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
</div>
<?php require_once 'includes/footer.php'; ?>

