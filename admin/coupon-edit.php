<?php include 'layouts/top.php'; ?>

<?php
$statement = $pdo->prepare("SELECT * FROM coupons WHERE id =?");
$statement->execute([$_REQUEST['id']]);
$total = $statement->rowCount();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
if($total == 0) {
    header('location: '.ADMIN_URL.'coupon-view.php');
    exit;
}
?>

<?php
if(isset($_POST['form1'])) {
    try {
        if(empty($_POST['code'])) {
            throw new Exception('Code can not be empty');
        }
        //Check if code already exists
        $statement = $pdo->prepare("SELECT * FROM coupons WHERE code = ? AND id != ?");
        $statement->execute([$_POST['code'], $_REQUEST['id']]);
        $total = $statement->rowCount();
        if($total > 0) {
            throw new Exception('Code already exists');
        }
        if(empty($_POST['discount'])) {
            throw new Exception('Discount can not be empty');
        }
        //Check if discount is numeric
        if(!is_numeric($_POST['discount'])) {
            throw new Exception('Discount must be numeric');
        }
        if(empty($_POST['type'])) {
            throw new Exception('Type can not be empty');
        }
        if(empty($_POST['start_date'])) {
            throw new Exception('Start date can not be empty');
        }
        if(empty($_POST['end_date'])) {
            throw new Exception('End date can not be empty');
        }
        if(empty($_POST['maximum_use'])) {
            throw new Exception('Maximum use can not be empty');
        }
        //Check if maximum use is numeric
        if(!is_numeric($_POST['maximum_use'])) {
            throw new Exception('Maximum use must be numeric');
        }
        if(empty($_POST['status'])) {
            throw new Exception('Status can not be empty');
        }

        $statement = $pdo->prepare("UPDATE coupons SET code=?, discount=?, type=?, start_date=?, end_date=?, maximum_use=?, status=? WHERE id=?");
        $statement->execute([$_POST['code'], $_POST['discount'], $_POST['type'], $_POST['start_date'], $_POST['end_date'], $_POST['maximum_use'], $_POST['status'], $_REQUEST['id']]);

        $_SESSION['success_message'] = 'Coupon has been updated successfully.';
        header('location: ' . ADMIN_URL . '/coupon-view.php');
        exit;   

    } catch(Exception $e) {
        $error_message = $e->getMessage();
        $_SESSION['error_message'] = $error_message;
        header('location: ' . ADMIN_URL . '/coupon-create.php');
        exit; 
    }
}
?>

<?php
$statement = $pdo->prepare("SELECT * FROM coupons WHERE id =?");
$statement->execute([$_REQUEST['id']]);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="main-content">
    <section class="section">
        <div class="section-header justify-content-between">
            <h1>Edit Coupon</h1>
            <div class="ml-auto">
                <a href="<?php echo ADMIN_URL; ?>/coupon-view.php" class="btn btn-primary"><i class="fas fa-eye"></i> View All</a>
            </div>
        </div>
        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <form action="" method="post">

                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group mb-3">
                                            <label>Code</label>
                                            <input type="text" class="form-control" name="code" value="<?php echo $result[0]['code']; ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group mb-3">
                                            <label>Discount</label>
                                            <input type="text" class="form-control" name="discount" value="<?php echo $result[0]['discount']; ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group mb-3">
                                            <label>Type</label>
                                            <select name="type" class="form-select">
                                                <option value="Fixed" <?php if($result[0]['type'] == 'Fixed') { echo 'selected'; } ?>>Fixed</option>
                                                <option value="Percentage" <?php if($result[0]['type'] == 'Percentage') { echo 'selected'; } ?>>Percentage</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group mb-3">
                                            <label>Start Date</label>
                                            <input type="text" class="form-control" name="start_date" id="datepicker" value="<?php echo $result[0]['start_date']; ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group mb-3">
                                            <label>End Date</label>
                                            <input type="text" class="form-control" name="end_date" id="datepicker1" value="<?php echo $result[0]['end_date']; ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group mb-3">
                                            <label>Maximum Use</label>
                                            <input type="text" class="form-control" name="maximum_use" value="<?php echo $result[0]['maximum_use']; ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group mb-3">
                                            <label>Status</label>
                                            <select name="status" class="form-select">
                                                <option value="Active" <?php if($result[0]['status'] == 'Active') { echo 'selected'; } ?>>Active</option>
                                                <option value="Inactive" <?php if($result[0]['status'] == 'Inactive') { echo 'selected'; } ?>>Inactive</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <button type="submit" class="btn btn-primary" name="form1">Submit</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
document.getElementById('photoInput').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if(file) {
        const reader = new FileReader();
        reader.onload = function(event) {
            const preview = document.getElementById('photoPreview');
            preview.src = event.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(file);
    }
});
</script>

<?php include 'layouts/footer.php'; ?>