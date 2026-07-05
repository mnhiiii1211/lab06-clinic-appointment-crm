<section class="panel narrow error-page">
    <h1>405 Method Not Allowed</h1>
    <p>Route này có tồn tại nhưng HTTP method không phù hợp.</p>
    <p>Method hiện tại: <b><?= e($method ?? '') ?></b> - Allowed: <b><?= e($allowed ?? '') ?></b></p>
    <a class="btn" href="/">Về trang chủ</a>
</section>
