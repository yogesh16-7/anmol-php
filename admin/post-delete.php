<?php include 'layouts/top.php'; ?>

<?php
$statement = $pdo->prepare("SELECT * FROM posts WHERE id =?");
$statement->execute([$_REQUEST['id']]);
$total = $statement->rowCount();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
if($total == 0) {
    header('location: '.ADMIN_URL.'post-view.php');
    exit;
}

unlink('../uploads/'.$result[0]['photo']);

$statement = $pdo->prepare("DELETE FROM posts WHERE id =? ");
$statement->execute([$_REQUEST['id']]);
$_SESSION['success_message' ] = 'Post has been deleted successfully.';
header('location: '.ADMIN_URL.'post-view.php');
exit;

