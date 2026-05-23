<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, intial-scale=1.0">
        <title>Product View</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" 
        integrity="sha384-0evHe/X+R7YkIZDRvuzKMRqM+OrBnVFBL6DOitfPri4tjfHxaWutUpFmBp4vmVor" crossorigin="anonymous">
    </head>
    <body>
        <a href="Login.php">Login</a>
        <a href="Register.html">Register</a>

        <div class="container mt-5">
            <div class="card mb-5">
                <h5 class=card-header>Product Types</h5>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th>Product-Type ID</th>
                            <th>Product-Type</th>
                        </tr>
                        <?php foreach ($producttype as $type): ?>
                            <tr>
                                <td><?php echo $type['productTypeID']; ?></td>
                                <td><?php echo $type['productType']; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
            </div>

            <div class="card mb-5">
                <h5 class=card-header>Unit</h5>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th>Unit ID</th>
                            <th>Unit Entity</th>
                            <th>Unit Name</th>
                            <th>Unit Abbreviation</th>
                        </tr>
                        <?php foreach ($unit as $type): ?>
                            <tr>
                                <td><?php echo $type['unitID']; ?></td>
                                <td><?php echo $type['unitEntity']; ?></td>
                                <td><?php echo $type['unitName']; ?></td>
                                <td><?php echo $type['unitAbbreviation']; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
            </div>

            <div class="card mb-5">
                <h5 class=card-header>Part</h5>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th>Part ID</th>
                            <th>Part Name</th>
                            <th>Quantity</th>
                        </tr>
                        <?php foreach ($part as $type): ?>
                            <tr>
                                <td><?php echo $type['partID']; ?></td>
                                <td><?php echo $type['partName']; ?></td>
                                <td><?php echo $type['quantity']; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
            </div>

            <div class="card mb-5">
                <h5 class=card-header>Product</h5>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th>Product ID</th>
                            <th>Product Name</th>
                            <th>Product Description</th>
                            <th>Product-Type ID</th>
                            <th>Product-Image URL</th>
                            <th>Unit ID</th>
                            <th>Last Updated</th>
                        </tr>
                        <?php foreach ($product as $type): ?>
                            <tr>
                                <td><?php echo $type['productID']; ?></td>
                                <td><?php echo $type['productName']; ?></td>
                                <td><?php echo $type['productDescription']; ?></td>
                                <td><?php echo $type['productTypeID']; ?></td>
                                <td><?php echo $type['productImageURL']; ?></td>
                                <td><?php echo $type['unitID']; ?></td>
                                <td><?php echo $type['lastUpdated']; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
            </div>

            <div class="card mb-5">
                <h5 class=card-header>Product Part</h5>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th>Product ID</th>
                            <th>Part ID</th>
                        </tr>
                        <?php foreach ($productpart as $type): ?>
                            <tr>
                                <td><?php echo $type['productID']; ?></td>
                                <td><?php echo $type['partID']; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
            </div>   
        </div>
    </body>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/js/bootstrap.bundle.min.js"
integrity="sha384-pprn3073KE6tl6bjs2QrFaJGz5/SUsLqktiwsUTF55Jfv3qYSDhgCecCxMW52nD2"
crossorigin="anonymous">
</script>

</html>