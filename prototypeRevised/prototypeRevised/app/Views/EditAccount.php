<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Prototype Edit Account</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" 
    integrity="sha384-0evHe/X+R7YkIZDRvuzKMRqM+OrBnVFBL6DOitfPri4tjfHxaWutUpFmBp4vmVor" crossorigin="anonymous">
</head>

<body>

    <nav class="navbar navbar-expand-lg bg-info">
        <div class="container-fluid">

            <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor" class="bi bi-c-circle" viewBox="0 0 16 16">
                <path d="M1 8a7 7 0 1 0 14 0A7 7 0 0 0 1 8Zm15 0A8 8 0 1 1 0 8a8 8 0 0 1 16 0ZM8.146 4.992c-1.212 0-1.927.92-1.927 2.502v1.06c0 1.571.703 2.462 1.927 2.462.979 0 1.641-.586 1.729-1.418h1.295v.093c-.1 1.448-1.354 2.467-3.03 2.467-2.091 0-3.269-1.336-3.269-3.603V7.482c0-2.261 1.201-3.638 3.27-3.638 1.681 0 2.935 1.054 3.029 2.572v.088H9.875c-.088-.879-.768-1.512-1.729-1.512Z"/>
            </svg>

            <a class="navbar-brand" href="<?= site_url('HomePG/cCorp') ?>">C-corp</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-lebel="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        
                  <li class="nav-item">
                    <a class="nav-link active" href="#">Computers</a>
                  </li>
        
                  <li class="nav-item">
                    <a class="nav-link active" href="#">Phones</a>
                  </li>
        
                  <li class="nav-item">
                    <a class="nav-link active" href="#">Electronics</a>
                  </li>
        
                  <li class="nav-item">
                    <a class="nav-link active" href="#">Stores</a>
                  </li>
                </ul>
                <ul class="navbar-nav ml-auto mb-2 mb-lg-0">
                <?php if ($userIsLoggedIn): ?> 
                    <ul class="navbar-nav ml-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link active" href="<?= site_url('AccountInfo') ?>"> <?= $user['username'] ?> </a>
                        </li>
                        <?php if ($userIsLoggedIn && $userType == 'Customer'): ?>
                            <li class="nav-item">
                                <a class="nav-link active" href="<?= site_url('shoppingCart') ?>">Shopping Cart</a>
                            </li>
                        <?php endif; ?>
                        <li class="nav-item">
                            <a class="nav-link active" href="<?= site_url('Logout') ?>">Sign Out</a>
                        </li>
                    </ul>
                <?php else: ?>
                    <ul class="navbar-nav ml-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link active" href="<?= site_url('LoginPG') ?>">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="<?= site_url('SignUpPG') ?>">Sign Up</a>
                        </li>
                    </ul>
                <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">Account Information</div>
                    <div class="card-body">
                        <form method="post" action="<?= site_url('updateAccount') ?>">
                            <div class="mb-3">
                                <label for="username" class="form-label">Username</label>
                                <?php if ($userType === 'Customer'): ?>
                                    <input type="text" name="username" value="<?= esc($user['username']) ?>" class="form-control" required>
                                <?php else: ?>
                                    <input type="text" value="<?= esc($user['username']) ?>" class="form-control" readonly>
                                <?php endif; ?>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <?php if ($userType === 'Customer'): ?>
                                    <input type="email" name="email" value="<?= esc($user['email']) ?>" class="form-control" required>
                                <?php else: ?>
                                    <input type="email" value="<?= esc($user['email']) ?>" class="form-control" readonly>
                                <?php endif; ?>
                            </div>
                            <div class="mb-3">
                                <label for="first_name" class="form-label">First Name</label>
                                <input type="text" name="first_name" value="<?= $user['first_name'] ?>" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="last_name" class="form-label">Last Name</label>
                                <input type="text" name="last_name" value="<?= $user['last_name'] ?>" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="date_of_birth" class="form-label">Date of Birth</label>
                                <input type="date" name="date_of_birth" value="<?= $user['date_of_birth'] ?>" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="gendeer" class="form-label">Gender</label>
                                <select class="form-select" name="gender" id="gender" required>
                                    <option value="male" <?= ($user['gender'] == 'male') ? 'selected' : '' ?>>Male</option>
                                    <option value="female"<?= ($user['gender'] == 'female') ? 'selected' : '' ?>>Female</option>
                                    <option value="other"<?= ($user['gender'] == 'other') ? 'selected' : '' ?>>Other</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">New Password</label>
                                <input type="password" name="password" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label for="password_confirm" class="form-label">Confirm Password</label>
                                <input type="password" class="form-control" name="password_confirm" id="password_confirm">
                            </div>

                            <button type="submit" class="btn btn-primary">Update Account</button>
                        </form>
                    </div>
                </div>
            </div>     
        </div>
    </div>


    <div class="mt-3 text-center text-light bg-secondary p-2">
        Copyright &copy; 2023-2023, C-corp. All rights reserved.
    </div>

</body>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/js/bootstrap.bundle.min.js"
integrity="sha384-pprn3073KE6tl6bjs2QrFaJGz5/SUsLqktiwsUTF55Jfv3qYSDhgCecCxMW52nD2"
crossorigin="anonymous">
</script>

</html>