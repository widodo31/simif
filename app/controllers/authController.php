<?php
declare(strict_types=1);
class AuthController{
    public function login(): void{
        // Pemeriksaan apakah pengguna sudah login
        if(isset($_SESSION['user'])){
            header('Location: /dashboard');
            exit;
        }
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
        //echo "Login berhasil!!!";
        header("Location: /dashboard");

    }

    public function logout():void{
        // Menghapus seluruh data session
        $_SESSION = [];

        // Menghapus cookie session
        if(ini_get('session.use_cookies')){
            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        // Mengakhiri session
        session_destroy();

        // Kembali ke halaman login
        header('Location: /login');
        exit;
    }
}