
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Prototype Home</title>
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

    <?php if ($userIsLoggedIn && $userType === 'Employee'): ?>
        <div class="mt-3 text-center">
            <a href="<?= site_url('addItem') ?>" class="btn btn-success">Add New Item</a>
        </div>

        <div class="container-fluid">
            <div class="col-md-3">
                <div class="mb-3">
                    <label for="itemTypeFilter" class="form-label">Filter by Type:</label>
                    <select class="form-select" id="itemTypeFilter" onchange="location = this.value;">
                    <option value="<?= site_url('HomePG/showHomePG?type=HiddenType') ?>" style="display: none;">Choose a type</option>
                    <option value="<?= site_url('HomePG?type=AllTypes') ?>">All Types</option>
                    <option value="<?= site_url('HomePG?type=Computer') ?>">Computer</option>
                    <option value="<?= site_url('HomePG?type=Keyboard') ?>">Keyboard</option>
                    <option value="<?= site_url('HomePG?type=Monitor') ?>">Monitor</option>
                    <option value="<?= site_url('HomePG?type=PC') ?>">PC</option>
                    <option value="<?= site_url('HomePG?type=Phone') ?>">Phone</option>
                    <option value="<?= site_url('HomePG?type=Ram') ?>">Ram</option>
                    <option value="<?= site_url('HomePG?type=SSD') ?>">SSD</option>
                    <option value="<?= site_url('HomePG?type=Tablet') ?>">Tablet</option>
                    </select>
                </div>
            </div>

            <div class="col-md-9">
                <div class="mb-3">
                    <label for="itemNameSearch" class="form-label">Search by Name:</label>
                    <form action="<?= site_url('HomePG/') ?>" method="get">
                    <div class="input-group">
                        <input type="text" class="form-control" id="itemNameSearch" name="search" placeholder="Enter item name">
                        <button type="submit" class="btn btn-primary">Search</button>
                    </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Bar Code</th>
                        <th>Type</th>
                        <th>Product Image(s)</th>
                        <th>Description</th>
                        <th>Quantity</th>
                        <th>Unit</th>
                        <th>Price</th>
                        <th>Last Updated</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td><?= $item['name'] ?></td>
                            <td><img src="<?= base_url("public/temp/" . $item['bar_code'] . ".jpg") ?>" alt="Barcode Image"></td>
                            <td><?= $item['type'] ?></td>
                            <td><img src="<?= base_url("public/photos/" . $item['image_url']) ?>" height="100px" width="100px" alt="Product Image"></td>
                            <td><?= $item['description'] ?></td>
                            <td><?= $item['quantity'] ?></td>
                            <td><?= $item['unit'] ?></td>
                            <td><?= '$' . $item['price'] ?></td>
                            <td><?= $item['updated_at'] ?></td>
                            <td><a href="<?= site_url('editItem/' . $item['id']) ?>" class="btn btn-primary">Edit</a></td>
                            <td><a href="<?= site_url('deleteItem/' . $item['id']) ?>" class="btn btn-danger">Delete</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?php if (!empty($noItemsMessage)): ?>
            <div class="alert alert-info mt-3" role="alert">
                <?= $noItemsMessage ?>
            </div>
        <?php endif; ?>

        <?php elseif ($userIsLoggedIn && $userType === 'Customer'): ?>
            <div class="row ms-3 me-3 mt-3">
            <div class="col-sm-6 mb-3">
                <div class="card">
                    <img class="card-img-top" src="<?= base_url("public/photos/Computer.jpg") ?>" height="400px" width="200px" alt="Card image cap">
                    <div class="card-body">
                        <h5 class="card-title">Computer</h5>
                        <p class="card-text">Check out these deals on all things Computer related</p>
                        <a href="<?= site_url('HomePG/Deals?type=Computer') ?>" class="btn btn-primary">See deals</a>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 mb-3">
                <div class="card">
                    <img class="card-img-top" src="<?= base_url("public/photos/Phone.png") ?>" height="400px" width="200px" alt="Card image cap">
                    <div class="card-body">
                        <h5 class="card-title">Phones</h5>
                        <p class="card-text">Check out these deals on Phones</p>
                        <a href="<?= site_url('HomePG/Deals?type=Phone') ?>" class="btn btn-primary">See deals</a>
                    </div>
                </div>
            </div>
        </div>

            <div class="container-fluid">
                <div class="col-md-3">
                    <div class="mb-3 mt-3">
                        <label for="itemTypeFilter" class="form-label">Filter by Type:</label>
                        <select class="form-select" id="itemTypeFilter" onchange="location = this.value;">
                        <option value="<?= site_url('HomePG/showHomePG?type=HiddenType') ?>" style="display: none;">Choose a type</option>
                        <option value="<?= site_url('HomePG?type=AllTypes') ?>">All Types</option>
                        <option value="<?= site_url('HomePG?type=Computer') ?>">Computer</option>
                        <option value="<?= site_url('HomePG?type=Keyboard') ?>">Keyboard</option>
                        <option value="<?= site_url('HomePG?type=Monitor') ?>">Monitor</option>
                        <option value="<?= site_url('HomePG?type=PC') ?>">PC</option>
                        <option value="<?= site_url('HomePG?type=Phone') ?>">Phone</option>
                        <option value="<?= site_url('HomePG?type=Ram') ?>">Ram</option>
                        <option value="<?= site_url('HomePG?type=SSD') ?>">SSD</option>
                        <option value="<?= site_url('HomePG?type=Tablet') ?>">Tablet</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-9">
                    <div class="mb-3">
                        <label for="itemNameSearch" class="form-label">Search by Name:</label>
                        <form action="<?= site_url('HomePG') ?>" method="get">
                        <div class="input-group">
                            <input type="text" class="form-control" id="itemNameSearch" name="search" placeholder="Enter item name">
                            <button type="submit" class="btn btn-primary">Search</button>
                        </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Product Image(s)</th>
                            <th>Name</th>
                            <th>Type</th>
                            <th>Description</th>
                            <th>Price</th>
                            <th>BarCode</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $item): ?>
                            <tr>
                                <td><img src="<?= base_url("public/photos/" . $item['image_url']) ?>" height="100px" width="100px" alt="Product Image"></td>
                                <td><a href="<?= site_url('itemDetails/' . $item['id']) ?>"><?= $item['name'] ?></a></td>
                                <td><?= $item['type'] ?></td>
                                <td><?= $item['description'] ?></td>
                                <td><?= '$' . $item['price'] ?></td>
                                <td><img src="<?= base_url("public/temp/" . $item['bar_code'] . ".jpg") ?>" alt="Barcode Image"></td>
                                <td></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <?php if (!empty($noItemsMessage)): ?>
                <div class="alert alert-info mt-3" role="alert">
                    <?= $noItemsMessage ?>
                </div>
            <?php endif; ?>

    <?php else: ?>
        <div class="row ms-3 me-3 mt-3">
            <div class="col-sm-6 mb-3">
                <div class="card">
                    <img class="card-img-top" src="<?= base_url("public/photos/Computer.jpg") ?>" height="400px" width="200px" alt="Card image cap">
                    <div class="card-body">
                        <h5 class="card-title">Computer</h5>
                        <p class="card-text">Check out these deals on all things Computer related</p>
                        <a href="<?= site_url('HomePG/Deals?type=Computer') ?>" class="btn btn-primary">See deals</a>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 mb-3">
                <div class="card">
                    <img class="card-img-top" src="<?= base_url("public/photos/Phone.png") ?>" height="400px" width="200px" alt="Card image cap">
                    <div class="card-body">
                        <h5 class="card-title">Phones</h5>
                        <p class="card-text">Check out these deals on Phones</p>
                        <a href="<?= site_url('HomePG/Deals?type=Phone') ?>" class="btn btn-primary">See deals</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="container-fluid">
                <div class="col-md-3">
                    <div class="mb-3 mt-3">
                        <label for="itemTypeFilter" class="form-label">Filter by Type:</label>
                        <select class="form-select" id="itemTypeFilter" onchange="location = this.value;">
                        <option value="<?= site_url('HomePG/showHomePG?type=HiddenType') ?>" style="display: none;">Choose a type</option>
                        <option value="<?= site_url('HomePG?type=AllTypes') ?>">All Types</option>
                        <option value="<?= site_url('HomePG?type=Computer') ?>">Computer</option>
                        <option value="<?= site_url('HomePG?type=Keyboard') ?>">Keyboard</option>
                        <option value="<?= site_url('HomePG?type=Monitor') ?>">Monitor</option>
                        <option value="<?= site_url('HomePG?type=PC') ?>">PC</option>
                        <option value="<?= site_url('HomePG?type=Phone') ?>">Phone</option>
                        <option value="<?= site_url('HomePG?type=Ram') ?>">Ram</option>
                        <option value="<?= site_url('HomePG?type=SSD') ?>">SSD</option>
                        <option value="<?= site_url('HomePG?type=Tablet') ?>">Tablet</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-9">
                    <div class="mb-3">
                        <label for="itemNameSearch" class="form-label">Search by Name:</label>
                        <form action="<?= site_url('HomePG') ?>" method="get">
                        <div class="input-group">
                            <input type="text" class="form-control" id="itemNameSearch" name="search" placeholder="Enter item name">
                            <button type="submit" class="btn btn-primary">Search</button>
                        </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Product Image(s)</th>
                            <th>Name</th>
                            <th>Type</th>
                            <th>Description</th>
                            <th>Price</th>
                            <th>BarCode</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $item): ?>
                            <tr>
                                <td><img src="<?= base_url("public/photos/" . $item['image_url']) ?>" height="100px" width="100px" alt="Product Image"></td>
                                <td><a href="<?= site_url('itemDetails/' . $item['id']) ?>"><?= $item['name'] ?></a></td>
                                <td><?= $item['type'] ?></td>
                                <td><?= $item['description'] ?></td>
                                <td><?= '$' . $item['price'] ?></td>
                                <td><img src="<?= base_url("public/temp/" . $item['bar_code'] . ".jpg") ?>" alt="Barcode Image"></td>
                                <td></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <?php if (!empty($noItemsMessage)): ?>
                <div class="alert alert-info mt-3" role="alert">
                    <?= $noItemsMessage ?>
                </div>
            <?php endif; ?>

    <?php endif; ?>

    <div class="mt-3 text-center text-light bg-secondary p-2">
        Copyright &copy; 2023-2023, C-corp. All rights reserved.
    </div>

</body>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/js/bootstrap.bundle.min.js"
integrity="sha384-pprn3073KE6tl6bjs2QrFaJGz5/SUsLqktiwsUTF55Jfv3qYSDhgCecCxMW52nD2"
crossorigin="anonymous">
</script>

</html>