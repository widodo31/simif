<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIMIF</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="/assets/vendor/bootstrap/css/bootstrap.min.css">

    <!--  -->
</head>
<body>
    <section class="vh-100">
        <div class="container py-5 h-100">
            <div class="row d-flex justify-content-center align-items-center h-100">
                <div class="col-12 cool-md-8 col-lg-6 col-xl-5">
                    <div class="card shadow-lg border-0 rounded-4">
                        <div class="card-body p-5 text-center">
                            <h3 class="mb-2 fw-bold">SIMIF</h3>
                            <p class="text-secondary mb-4">
                                Sistem Informasi Manajemen Instalasi Farmasi
                            </p>
                            <h5 class="mb-4">Silakan Login</h5>
                            
                            <form action="/login" method="post">
                                <!-- Email -->
                                <div class="form-floating mb-3">
                                    <input type="email" name="email" id="email" class="form-control">
                                    <label for="email">Email</label>
                                </div>

                                <!-- Password -->
                                <div class="form-floating mb-3">
                                    <input type="password" name="password" id="password" class="form-control">
                                    <label for="password">password</label>
                                </div>

                                <!-- Remember me -->
                                <div class="form-check text-start mb-4">
                                    <input type="checkbox" name="remember" id="remember" class="form-check-input">
                                    <label for="remember" class="form-check-label">Ingatkan saya</label>
                                </div>

                                <!-- button -->
                                <button type="submit" class="btn btn-primary btn-lg w-100">Login</button>

                            </form>
                            
                             <hr class="my-4">
                             <p class="text-secondary small mb-0">
                                &copy; 2026 SIMIF
                                <br>
                                Instalasi Farmasi
                             </p>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
</body>
</html>