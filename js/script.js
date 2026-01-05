// Слайд-шоу
var currentSlideIndex = 0;
var slides = document.getElementsByClassName('slide');
var dots = document.getElementsByClassName('dot');

function showSlide(n) {
    if (slides.length === 0) return;
    
    if (n >= slides.length) {
        currentSlideIndex = 0;
    } else if (n < 0) {
        currentSlideIndex = slides.length - 1;
    } else {
        currentSlideIndex = n;
    }
    
    for (var i = 0; i < slides.length; i++) {
        slides[i].classList.remove('active');
        slides[i].style.display = 'none';
        if (dots[i]) {
            dots[i].classList.remove('active');
        }
    }
    
    if (slides[currentSlideIndex]) {
        slides[currentSlideIndex].classList.add('active');
        slides[currentSlideIndex].style.display = 'block';
    }
    if (dots[currentSlideIndex]) {
        dots[currentSlideIndex].classList.add('active');
    }
}

function changeSlide(n) {
    showSlide(currentSlideIndex + n);
}

function currentSlide(n) {
    showSlide(n - 1);
}

// Автоматическая смена слайдов
if (slides.length > 0) {
    setInterval(function() {
        changeSlide(1);
    }, 5000);
}

// Переключение режима просмотра товаров
function changeViewMode(mode) {
    var gridView = document.getElementById('grid-view');
    var tableView = document.getElementById('table-view');
    var buttons = document.querySelectorAll('.view-mode-toggle button');
    
    if (mode === 'grid') {
        gridView.style.display = 'block';
        tableView.style.display = 'none';
        buttons[0].classList.add('active');
        buttons[1].classList.remove('active');
        window.location.href = 'shop.php?view=grid';
    } else {
        gridView.style.display = 'none';
        tableView.style.display = 'block';
        buttons[0].classList.remove('active');
        buttons[1].classList.add('active');
        window.location.href = 'shop.php?view=table';
    }
}

// Добавление товара в список покупок
function addToShoppingList(productId) {
    var xhr = new XMLHttpRequest();
    xhr.open('POST', 'api/shopping_list.php', true);
    xhr.setRequestHeader('Content-Type', 'application/json');
    
    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4) {
            if (xhr.status === 200) {
                var response = JSON.parse(xhr.responseText);
                if (response.success) {
                    alert('Товар добавлен в список покупок!');
                } else {
                    alert('Ошибка: ' + (response.message || 'Не удалось добавить товар'));
                }
            } else {
                alert('Произошла ошибка при добавлении товара');
            }
        }
    };
    
    xhr.send(JSON.stringify({
        action: 'add',
        product_id: productId
    }));
}

// Удаление товара из списка покупок
function removeFromShoppingList(productId) {
    if (!confirm('Удалить товар из списка покупок?')) {
        return;
    }
    
    var xhr = new XMLHttpRequest();
    xhr.open('POST', 'api/shopping_list.php', true);
    xhr.setRequestHeader('Content-Type', 'application/json');
    
    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4) {
            if (xhr.status === 200) {
                var response = JSON.parse(xhr.responseText);
                if (response.success) {
                    location.reload();
                } else {
                    alert('Ошибка: ' + (response.message || 'Не удалось удалить товар'));
                }
            } else {
                alert('Произошла ошибка при удалении товара');
            }
        }
    };
    
    xhr.send(JSON.stringify({
        action: 'remove',
        product_id: productId
    }));
}

