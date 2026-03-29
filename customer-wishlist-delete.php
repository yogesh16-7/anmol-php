<?php include 'header.php'; ?>

<?php
$statement = $pdo->prepare("SELECT * FROM wishlists WHERE id =?");
$statement->execute([$_REQUEST['id']]);
$total = $statement->rowCount();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
if($total == 0) {
    header('location: '.BASE_URL.'customer-wishlist.php');
    exit;
}

unlink('../uploads/'.$result[0]['photo']);

$statement = $pdo->prepare("DELETE FROM wishlists WHERE id =? ");
$statement->execute([$_REQUEST['id']]);
$_SESSION['success_message' ] = 'Wishlist item has been deleted successfully.';
header('location: '.BASE_URL.'customer-wishlist.php');
exit;

