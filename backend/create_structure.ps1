$controllers = @(
    "Admin/AdminAuthController",
    "Admin/CategoryController",
    "Admin/DashboardController",
    "Admin/OrderController",
    "Admin/ProductController",
    "Admin/UserController",
    "Api/Auth/LoginController",
    "Api/Auth/LogoutController",
    "Api/Auth/RegisterController",
    "Api/CartController",
    "Api/CategoryController",
    "Api/CheckoutController",
    "Api/OrderController",
    "Api/ProductController",
    "Api/ProfileController",
    "Api/ReviewController",
    "Api/WishlistController"
)

foreach ($c in $controllers) {
    php artisan make:controller $c
}

php artisan make:middleware AdminMiddleware

$requests = @(
    "Auth/LoginRequest",
    "Auth/RegisterRequest",
    "CartRequest",
    "CheckoutRequest",
    "ProductRequest",
    "ReviewRequest"
)

foreach ($r in $requests) {
    php artisan make:request $r
}

$models = @(
    "Cart", "Category", "Order", "OrderItem", "Product", "Review", "Wishlist"
)

foreach ($m in $models) {
    php artisan make:model $m
}

$resources = @(
    "CartResource", "CategoryResource", "OrderResource", "ProductResource", "UserResource"
)

foreach ($r in $resources) {
    php artisan make:resource $r
}

New-Item -ItemType Directory -Force -Path app\Services

$services = @(
    "CartService", "CheckoutService", "OrderService", "ProductService"
)

foreach ($s in $services) {
    $path = "app\Services\$s.php"
    $content = "<?php`n`nnamespace App\Services;`n`nclass $s`n{`n    //`n}`n"
    Set-Content -Path $path -Value $content
}

New-Item -ItemType Directory -Force -Path resources\views\admin\categories
New-Item -ItemType Directory -Force -Path resources\views\admin\orders
New-Item -ItemType Directory -Force -Path resources\views\admin\products
New-Item -ItemType Directory -Force -Path resources\views\admin\users
New-Item -ItemType Directory -Force -Path resources\views\auth
New-Item -ItemType Directory -Force -Path resources\views\layouts\partials
New-Item -ItemType Directory -Force -Path storage\app\public\products

$views = @(
    "admin\categories\create.blade.php",
    "admin\categories\edit.blade.php",
    "admin\categories\index.blade.php",
    "admin\orders\index.blade.php",
    "admin\orders\show.blade.php",
    "admin\products\create.blade.php",
    "admin\products\edit.blade.php",
    "admin\products\index.blade.php",
    "admin\users\index.blade.php",
    "admin\dashboard.blade.php",
    "auth\login.blade.php",
    "layouts\admin.blade.php",
    "layouts\partials\navbar.blade.php",
    "layouts\partials\sidebar.blade.php"
)

foreach ($v in $views) {
    $path = "resources\views\$v"
    Set-Content -Path $path -Value "<!-- $v -->"
}
