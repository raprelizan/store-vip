<?php

return function (PDO $pdo): void {
    $pdo->exec("CREATE INDEX IF NOT EXISTS idx_orders_product ON orders (product_id)");
    $pdo->exec("CREATE INDEX IF NOT EXISTS idx_orders_wilaya ON orders (wilaya_id)");
    $pdo->exec("CREATE INDEX IF NOT EXISTS idx_product_images_product ON product_images (product_id)");
};
