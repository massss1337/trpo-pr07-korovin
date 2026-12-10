<h1>Каталог</h1>
<section class="products">
    <?php foreach ($data['products'] as $product): ?>
        <article class="card">
            <h2><?= e($product['name']) ?></h2>
            <p><?= e(money($product['price'])) ?></p>
        </article>
    <?php endforeach; ?>
</section>
