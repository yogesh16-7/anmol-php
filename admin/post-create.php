<?php include 'layouts/top.php'; ?>

<?php
if(isset($_POST['form1'])) {
    try {
        $tag_final = '';
        if(!empty($_POST['tags'])) {
        $i=0;
        foreach($_POST['tags' ] as $tag) {
            if($i == 0) {
            $tag_final .= $tag;
            } else {
            $tag_final .= ','.$tag;
            }
            $i++;
        }
        }

        if(empty($_POST['title'])) {
            throw new Exception('Title can not be empty');
        }
        if(empty($_POST['slug'])) {
            throw new Exception('Slug can not be empty');
        }
        if(empty($_POST['content'])) {
            throw new Exception('Content can not be empty');
        }
        if(empty($_POST['post_category_id'])) {
            throw new Exception('Please select a category');
        }

        $path = $_FILES['photo']['name'];
        $path_tmp = $_FILES['photo']['tmp_name'];

        if($path == '') {
            throw new Exception('Please select a photo');
        }

        $extension = pathinfo($path, PATHINFO_EXTENSION);
        $filename = "post_".time().".".$extension;

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $path_tmp);

        if($mime != 'image/jpeg' && $mime != 'image/png' && $mime != 'image/gif') {
            throw new Exception('Please upload a valid photo');
        }

        move_uploaded_file($path_tmp, '../uploads/'.$filename);

        $statement = $pdo->prepare("INSERT INTO posts (photo, title, slug, content, post_category_id, tags, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $statement->execute([$filename, $_POST['title'], $_POST['slug'], $_POST['content'], $_POST['post_category_id'], $tag_final, date('Y-m-d'), date('Y-m-d')]);

        $_SESSION['success_message'] = 'Post is added successfully.';
        header('location: ' . ADMIN_URL . '/post-view.php');
        exit;   

    } catch(Exception $e) {
        $error_message = $e->getMessage();
        $_SESSION['error_message'] = $error_message;
        header('location: ' . ADMIN_URL . '/post-create.php');
        exit; 
    }
}
?>

<div class="main-content">
    <section class="section">
        <div class="section-header justify-content-between">
            <h1>Create Post</h1>
            <div class="ml-auto">
                <a href="<?php echo ADMIN_URL; ?>/post-view.php" class="btn btn-primary"><i class="fas fa-eye"></i> View All</a>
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
                                            <label>Photo *</label>
                                            <div>
                                                <input type="file" name="photo" value="" id="photoInput">
                                                <img id="photoPreview" src="" alt="Photo Preview" style="max-width: 200px; margin-top: 10px; display: none;">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group mb-3">
                                            <label>Title *</label>
                                            <input type="text" class="form-control" name="title">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group mb-3">
                                            <label>Slug *</label>
                                            <input type="text" class="form-control" name="slug">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group mb-3">
                                            <label>Category *</label>
                                            <select name="post_category_id" id="" class="form-select">
                                                <option value="">Select a category</option>
                                                <?php
                                                    $statement = $pdo->prepare("SELECT * FROM post_categories");
                                                    $statement->execute();
                                                    $result = $statement->fetchAll(PDO :: FETCH_ASSOC);
                                                    foreach($result as $row) {
                                                        ?>
                                                        <option value="<?php echo $row['id']; ?>"><?php echo $row['name']; ?></option>
                                                        <?php
                                                    }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group mb-3">
                                            <label>Content *</label>
                                            <textarea class="form-control editor" name="content" id="content" rows="5"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group mb-3">
                                            <label>Tags</label>
                                            <select name="tags[]" class="form-select select_multiple" multiple="multiple">
                                                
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