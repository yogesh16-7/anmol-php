<?php include 'layouts/top.php'; ?>

<div class="main-content">
    <section class="section">
        <div class="section-header justify-content-between">
            <h1>Customers</h1>
            <div class="ml-auto">
                <a href="<?php echo ADMIN_URL; ?>/customer-create.php" class="btn btn-primary"><i class="fas fa-plus"></i> Add New</a>
            </div>
        </div>
        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="example1">
                                    <thead>
                                        <tr>
                                            <th>SL</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Phone</th>
                                            <th>Address</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            $i=0;
                                            $statement = $pdo->prepare("SELECT * FROM customers ORDER BY name ASC");
                                            $statement->execute();
                                            $result = $statement->fetchAll(PDO :: FETCH_ASSOC);
                                            foreach($result as $row) {
                                                $i++;
                                                ?>
                                                <tr>
                                                    <td><?php echo $i; ?></td>
                                                    <td><?php echo $row['name']; ?></td>
                                                    <td><?php echo $row['email']; ?></td>
                                                    <td><?php echo $row['phone']; ?></td>
                                                    <td><?php echo $row['address']; ?></td>
                                                    <td>
                                                        <?php if($row['status'] == 'Active') { ?>
                                                            <span class="badge bg-success">Active</span>
                                                        <?php } else { ?>
                                                            <span class="badge bg-danger">Inactive</span>
                                                        <?php } ?>
                                                    </td>
                                                    <td class="pt_10_pb_10">
                                                        <a href="<?php echo ADMIN_URL; ?>/customer-edit.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm"><i class="fas
                                                        fa-edit"></i></a>
                                                        <a href="<?php echo ADMIN_URL; ?>/customer-delete.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onClick="return confirm
                                                        ('Are you sure?') ;"><i class="fas fa-trash"></i></a>
                                                    </td>
                                                </tr>
                                                <?php
                                            }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php include 'layouts/footer.php'; ?>