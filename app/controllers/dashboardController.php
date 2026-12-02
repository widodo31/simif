<?php
declare(strict_types=1);
require_once __DIR__ . '/../middleware/authMiddleware.php';
class DashboardController{
    public function index(){
        AuthMiddleware::handle();

        echo "selamat datang di dashboard admin";
        echo "<br>";
        echo "Nama : " . htmlspecialchars($_SESSION['user']['name']);
        echo "<br><br>";
        echo '<form action="/logout" method="POST">
                <button type="submit">Logout</button>
            </form>';
    }
}