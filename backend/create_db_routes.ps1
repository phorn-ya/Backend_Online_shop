Remove-Item -Path database\migrations\* -Force

$migrations = @(
    "2024_01_01_create_users_table",
    "2024_01_02_create_categories_table",
    "2024_01_03_create_products_table",
    "2024_01_04_create_orders_table",
    "2024_01_05_create_order_items_table",
    "2024_01_06_create_reviews_table",
    "2024_01_07_create_wishlists_table",
    "2024_01_08_create_carts_table"
)

foreach ($m in $migrations) {
    $content = "<?php`n`nuse Illuminate\Database\Migrations\Migration;`nuse Illuminate\Database\Schema\Blueprint;`nuse Illuminate\Support\Facades\Schema;`n`nreturn new class extends Migration`n{`n    public function up(): void`n    {`n        //`n    }`n`n    public function down(): void`n    {`n        //`n    }`n};`n"
    Set-Content -Path "database\migrations\$m.php" -Value $content
}

$seeders = @(
    "CategorySeeder", "ProductSeeder", "UserSeeder"
)

foreach ($s in $seeders) {
    php artisan make:seeder $s
}

Set-Content -Path "routes\api.php" -Value "<?php`n`nuse Illuminate\Support\Facades\Route;`n`nRoute::get('/user', function () {`n    return 'API';`n});`n"
Set-Content -Path "routes\web.php" -Value "<?php`n`nuse Illuminate\Support\Facades\Route;`n`nRoute::get('/', function () {`n    return view('welcome');`n});`n"
