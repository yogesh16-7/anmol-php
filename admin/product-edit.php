<?php include 'layouts/top.php'; ?>

<?php
$statement = $pdo->prepare("SELECT * FROM products WHERE id =?");
$statement->execute([$_REQUEST['id']]);
$total = $statement->rowCount();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
if($total == 0) {
    header('location: '.ADMIN_URL.'product-view.php');
    exit;
}
?>

<?php
if(isset($_POST['form1'])) {
    try {
        if(empty($_POST['name'])) {
            throw new Exception('Name can not be empty');
        }
        if(empty($_POST['slug'])) {
            throw new Exception('Slug can not be empty');
        }
        //Slug Validation using regex
        if(!preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $_POST['slug'])) {
            throw new Exception('Slug can only contain lowercase letters, numbers, and hyphens.');
        }
        //Slug uniquenss using database
        $statement = $pdo->prepare("SELECT * FROM products WHERE slug = ? AND id != ?");
        $statement->execute([$_POST['slug'], $_REQUEST['id']]);
        $total = $statement->rowCount();
        if($total > 0) {
            throw new Exception('Slug already exists.');
        }
        if($_POST['quantity'] == ' ') {
            throw new Exception('Quantity can not be empty');
        }
        //numeric check for quantity
        if(!is_numeric($_POST['quantity'])) {
            throw new Exception('Quantity must be a number');
        }
        if($_POST['regular_price'] == ' ') {
            throw new Exception('Regular price can not be empty');
        }
        //numeric check for regular price
        if(!is_numeric($_POST['regular_price'])) {
            throw new Exception('Regular price must be a number');
        }
        if($_POST['sale_price'] == ' ') {
            throw new Exception('Sale price can not be empty');
        }
        //numeric check for sale price
        if(!is_numeric($_POST['sale_price'])) {
            throw new Exception('Sale price must be a number');
        }
        if($_POST['sale_price'] > $_POST['regular_price']) {
            throw new Exception('Sale price can not be greater than regular price');
        }
        if($_POST['short_description'] == ' ') {
            throw new Exception('Short description can not be empty');
        }
        if($_POST['description'] == ' ') {
            throw new Exception('Description can not be empty');
        }

        $statement = $pdo->prepare("UPDATE products SET name=?, slug=?, product_category_id=?, quantity=?, regular_price=?, sale_price=?, short_description=?, description=?, sku=?, size=?, color=?, capacity=?, weight=?, pocket=?, water_resistant=?, warranty=? WHERE id =? ");
        $statement->execute([$_POST['name'], $_POST['slug'], $_POST['product_category_id'], $_POST['quantity'], $_POST['regular_price'], $_POST['sale_price'], $_POST['short_description'], $_POST['description'], $_POST['sku'], $_POST['size'], $_POST['color'], $_POST['capacity'], $_POST['weight'], $_POST['pocket'], $_POST['water_resistant'], $_POST['warranty'], $_REQUEST['id']]);

        $path = $_FILES['featured_photo']['name'];
        $path_tmp = $_FILES['featured_photo']['tmp_name'];

        if($path != '') 
        {
            $extension = pathinfo($path, PATHINFO_EXTENSION);
            $filename = "product_".time().".".$extension;

            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $path_tmp);

            if($mime != 'image/jpeg' && $mime != 'image/png' && $mime != 'image/gif') {
                throw new Exception('Please upload a valid photo');
            }

            unlink('../uploads/'.$result[0]['featured_photo']);

            $source = $path_tmp;
            $destination = '../uploads/'.$filename;
            image_resize($source, $destination, 350, 400);

            $statement = $pdo->prepare("UPDATE products SET featured_photo =? WHERE id =? ");
            $statement->execute([$filename, $_REQUEST['id']]);
        }

        $_SESSION['success_message'] = 'Product is updated successfully.';
        header('location: ' . ADMIN_URL . '/product-view.php');
        exit;   

    } catch(Exception $e) {
        $error_message = $e->getMessage();
        $_SESSION['error_message'] = $error_message;
        header('location: ' . ADMIN_URL . '/product-edit.php?id=' . $_REQUEST['id']);
        exit; 
    }
}
?>

<?php
$statement = $pdo->prepare("SELECT * FROM products WHERE id =?");
$statement->execute([$_REQUEST['id']]);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="main-content">
    <section class="section">
        <div class="section-header justify-content-between">
            <h1>Edit Product</h1>
            <div class="ml-auto">
                <a href="<?php echo ADMIN_URL; ?>/product-view.php" class="btn btn-primary"><i class="fas fa-eye"></i> View All</a>
            </div>
        </div>
        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <form action="" method="post" enctype="multipart/form-data">

                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group mb-3">
                                            <label>Existing Featured Photo</label>
                                            <div>
                                                <img src="<?php echo BASE_URL; ?>uploads/<?php echo $result[0]['featured_photo']; ?>" alt=""
                                                style="width: 140px;">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group mb-3">
                                            <label>Change Featured Photo</label>
                                            <div>
                                                <input type="file" name="featured_photo" value="">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label>Name *</label>
                                            <input type="text" class="form-control" name="name" value="<?php echo $result[0]['name']; ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label>Slug *</label>
                                            <input type="text" class="form-control" name="slug" value="<?php echo $result[0]['slug']; ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label>Select Category *</label>
                                            <select name="product_category_id" class="form-select">
                                                <?php
                                                    $statement = $pdo->prepare("SELECT * FROM product_categories ORDER BY name ASC");
                                                    $statement->execute();
                                                    $product_categories = $statement->fetchAll(PDO :: FETCH_ASSOC);
                                                    foreach($product_categories as $row) {
                                                        ?>
                                                        <option value="<?php echo $row['id']; ?>" <?php if($row['id'] == $result[0]['product_category_id']) { echo 'selected'; } ?>><?php echo $row['name']; ?></option>
                                                        <?php
                                                    }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label>Quantity *</label>
                                            <input type="text" class="form-control" name="quantity" value="<?php echo $result[0]['quantity']; ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label>Regular Price *</label>
                                            <input type="text" class="form-control" name="regular_price" value="<?php echo $result[0]['regular_price']; ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label>Sale Price *</label>
                                            <input type="text" class="form-control" name="sale_price" value="<?php echo $result[0]['sale_price']; ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group mb-3">
                                            <label>Short Description *</label>
                                            <textarea name="short_description" class="form-control h_100"><?php echo $result[0]['short_description']; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group mb-3">
                                            <label>Description *</label>
                                            <textarea name="description" class="form-control editor"><?php echo $result[0]['description']; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label>SKU </label>
                                            <input type="text" class="form-control" name="sku" value="<?php echo $result[0]['sku']; ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label>Size</label>
                                            <input type="text" class="form-control" name="size" value="<?php echo $result[0]['size']; ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label>Color</label>
                                            <input type="text" class="form-control" name="color" value="<?php echo $result[0]['color']; ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label>Capacity</label>
                                            <input type="text" class="form-control" name="capacity" value="<?php echo $result[0]['capacity']; ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label>Weight</label>
                                            <input type="text" class="form-control" name="weight" value="<?php echo $result[0]['weight']; ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label>Pocket</label>
                                            <input type="text" class="form-control" name="pocket" value="<?php echo $result[0]['pocket']; ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label>Water Resistant</label>
                                            <select name="water_resistant" class="form-select">
                                                <option value="Yes" <?php echo $result[0]['water_resistant'] == 'Yes' ? 'selected' : ''; ?>>Yes</option>
                                                <option value="No" <?php echo $result[0]['water_resistant'] == 'No' ? 'selected' : ''; ?>>No</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label>Warranty</label>
                                            <input type="text" class="form-control" name="warranty" value="<?php echo $result[0]['warranty']; ?>">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <button type="submit" class="btn btn-primary" name="form1">Update</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php include 'layouts/footer.php'; ?>