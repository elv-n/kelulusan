<main class="flex-grow flex items-center justify-center">
    <?php if ($showTimer): ?>
        <?php include BASE_PATH . '/resources/pages/timer.php'; ?>
    <?php elseif ($isPost && $data): ?>
        <?php include BASE_PATH . '/resources/pages/hasil-cek.php'; ?>
    <?php else: ?>
        <?php include BASE_PATH . '/resources/pages/form-cek.php'; ?>
    <?php endif; ?>
</main>

<?php if (!($isPost && $data)): ?>
    <?php
    // Jangan buka otomatis modal himbauan saat POST error agar pesan error form terlihat jelas
    $autoOpenHimbauan = !$isPost;
    include BASE_PATH . '/resources/pages/himbauan.php';
    ?>
<?php endif; ?>
