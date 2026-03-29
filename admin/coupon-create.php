<?php include 'layouts/top.php'; ?>

<?php
if(isset($_POST['form1'])) {
    try {
        if(empty($_POST['code'])) {
            throw new Exception('Code can not be empty');
        }
        //Check if code already exists
        $statement = $pdo->prepare("SELECT * FROM coupons WHERE code = ?");
        $statement->execute([$_POST['code']]);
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

        $statement = $pdo->prepare("INSERT INTO coupons (code, discount, type, start_date, end_date, maximum_use, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $statement->execute([$_POST['code'], $_POST['discount'], $_POST['type'], $_POST['start_date'], $_POST['end_date'], $_POST['maximum_use'], $_POST['status']]);

        $_SESSION['success_message'] = 'Coupon is added successfully.';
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

<div class="main-content">
    <section class="section">
        <div class="section-header justify-content-between">
            <h1>Create Coupon</h1>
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
                                            <input type="text" class="form-control" name="code">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group mb-3">
                                            <label>Discount</label>
                                            <input type="text" class="form-control" name="discount">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group mb-3">
                                            <label>Type</label>
                                            <select name="type" class="form-select">
                                                <option value="Fixed">Fixed</option>
                                                <option value="Percentage">Percentage</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group mb-3">
                                            <label>Start Date</label>
                                            <input type="text" class="form-control" name="start_date" id="datepicker">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group mb-3">
                                            <label>End Date</label>
                                            <input type="text" class="form-control" name="end_date" id="datepicker1">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group mb-3">
                                            <label>Maximum Use</label>
                                            <input type="text" class="form-control" name="maximum_use">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group mb-3">
                                            <label>Status</label>
                                            <select name="status" class="form-select">
                                                <option value="Active">Active</option>
                                                <option value="Inactive">Inactive</option>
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