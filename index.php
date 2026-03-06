<!DOCTYPE html>
<html lang="ru">
<head>

<meta charset="UTF-8">
<title>Coffee Shop</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link rel="stylesheet" href="style.css">

</head>

<body>

<header class="header">

<div class="container">

<h1 class="logo">Coffee Shop</h1>

<nav>
<a href="#menu">Меню</a>
<a href="#order">Заказать</a>
</nav>

</div>

</header>


<section class="hero">

<div class="hero-content">

<h2>Свежий кофе каждый день ☕️</h2>
<p>Закажите любимый кофе прямо с сайта</p>

<a href="#order" class="btn">Заказать кофе</a>

</div>

</section>


<section id="menu" class="menu">

<h2>Наше меню</h2>

<div class="menu-grid">

<div class="coffee-card">
<h3>Espresso</h3>
<p>Классический крепкий кофе</p>
</div>

<div class="coffee-card">
<h3>Americano</h3>
<p>Мягкий кофе с насыщенным вкусом</p>
</div>

<div class="coffee-card">
<h3>Cappuccino</h3>
<p>Кофе с молочной пенкой</p>
</div>

<div class="coffee-card">
<h3>Latte</h3>
<p>Нежный молочный кофе</p>
</div>

</div>

</section>


<section id="order" class="order">

<h2>Заказать кофе</h2>

<form action="order.php" method="POST" class="order-form">

<input type="text" name="name" placeholder="Ваше имя" required>

<input type="tel" name="phone" placeholder="Телефон" required>

<select name="coffee">

<option>Espresso</option>
<option>Americano</option>
<option>Cappuccino</option>
<option>Latte</option>

</select>

<input type="hidden" name="utm_source" id="utm_source">
<input type="hidden" name="utm_medium" id="utm_medium">
<input type="hidden" name="utm_campaign" id="utm_campaign">

<button type="submit">Оформить заказ</button>

</form>

</section>


<footer>

<p>© 2026 Coffee Shop</p>

</footer>

<script src="script.js"></script>

</body>
</html>