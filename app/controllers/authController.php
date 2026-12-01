<?php
declare(strict_types=1);
class AuthController{
    public function login(): void{
        require_once __DIR__ . '/../view/auth/login.php';

    }

    public function authenticate(): void{
        require_once __DIR__ . '/../models/user.php';

        // Mengambil data dari form login
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        // Validasi Input
        if($email === '' || $password === ''){
            http_response_code(400);
            exit('Username dan password wajib diisi.');
        }

        // Mencari pengguna berdasarkan email
        $userModel = new User();
        $user = $userModel->findByemail($email);

        //mencari akun da password
        if($user === null || !password_verify($password, $user['password']) || (int) $user['is_active'] !== 1){
            http_response_code(401);
            exit('Username atau password salah.');
        }

        // Membuat session pengguna
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => $user['id'],
            'name' => $user['name'],
            'username' => $user['username'],
            'email' => $user['email']
        ];
        echo "Login berhasil!!!";

    }
}