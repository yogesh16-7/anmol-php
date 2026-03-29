<?php include "header.php"; ?>

<?php
$statement = $pdo->prepare("SELECT p .* , pc.name AS post_category_name
                                FROM posts p
                                JOIN post_categories pc
                                ON p.post_category_id = pc.id
                                WHERE p.slug =? ");
$statement->execute([$_REQUEST['slug']]);
$post_data = $statement->fetch(PDO :: FETCH_ASSOC);
$total = $statement->rowCount();
if ($total == 0) {
    header("location: ".BASE_URL."blog.php");
    exit();
}
?>

<!-- breadcrumb start -->
<div class="breadcrumb">
    <div class="container">
        <ul class="list-unstyled d-flex align-items-center m-0">
            <li><a href="<?php echo BASE_URL; ?>">Home</a></li>
            <li class="ml_10 mr_10">
                <i class="fas fa-chevron-right"></i>
            </li>
            <li>Blog Details</li>
        </ul>
    </div>
</div>
<!-- breadcrumb end -->

<main id="MainContent" class="content-for-layout">
    <div class="article-page mt-100">
        <div class="container">
            <div class="row">
                <div class="col-lg-9 col-md-12 col-12">
                    <div class="article-rte">
                        <div class="article-img">
                            <img src="<?php echo BASE_URL; ?>uploads/<?php echo $post_data['photo']; ?>" alt="img">
                        </div>
                        <div class="article-meta">
                            <h2 class="article-title"><?php echo $post_data['title']; ?></h2>
                            <div class="article-card-published text_14 d-flex align-items-center">
                                <span class="article-author d-flex align-items-center">
                                    <i class="far fa-user" style="font-size:16px;"></i>
                                    <span class="ms-2">Admin</span>
                                </span>
                                <span class="article-separator mx-3">|</span>
                                <a href="" class="article-date d-flex align-items-center">
                                    <span class="icon-publish">
                                        <i class="far fa-comment-alt"></i>
                                    </span>
                                    <span class="ms-2">3 Comments</span>
                                </a>
                                <span class="article-separator mx-3 d-none d-sm-block">|</span>
                                <a href="post.php" class="article-date d-none d-sm-flex align-items-center">
                                    <span class="icon-tag">
                                        <i class="fas fa-th-large"></i>
                                    </span>
                                    <span class="ms-2"><?php echo $post_data['post_category_name']; ?></span>
                                </a>
                            </div>
                        </div>

                        <div class="article-content">
                            <?php echo $post_data['content']; ?>
                        </div>

                        <?php if($post_data['tags'] != ''): ?>
                        <div class="post_tags">
                            <ul>
                                <?php
                                $tags = explode(',', $post_data['tags']);                            
                                foreach ($tags as $tag) {
                                    ?>
                                    <li><a href=" <?php echo BASE_URL; ?>tag.php?name=<?php echo $tag; ?>"><?php echo trim($tag); ?></a></li>
                                    <?php
                                }
                                ?>
                            </ul>
                        </div>
                        <?php endif; ?>

                        <?php
                        $statement = $pdo->prepare("SELECT * FROM posts WHERE id < ? ORDER BY id DESC LIMIT 1");
                        $statement->execute([$post_data['id']]);
                        $prev_article_data = $statement->fetch(PDO::FETCH_ASSOC);
                        if($prev_article_data) {
                            $prev_anchor = BASE_URL. 'post.php?slug='.$prev_article_data['slug' ];
                        } else {
                            $prev_anchor = 'javascript: void(0);';
                        }

                        $statement = $pdo->prepare("SELECT * FROM posts WHERE id > ? ORDER BY id ASC LIMIT 1");
                        $statement->execute([$post_data['id']]);
                        $next_article_data = $statement->fetch(PDO::FETCH_ASSOC);
                        if($next_article_data) {
                            $next_anchor = BASE_URL. 'post.php?slug='.$next_article_data['slug'];
                        } else {
                            $next_anchor = 'javascript: void(0);';
                        }
                        ?>

                        <div class="next-prev-article mt-5 d-flex align-items-center justify-content-between">
                            <a href="<?php echo $prev_anchor; ?>" class="article-btn prev-article-btn mt-2">PREV ARTICLE</a>
                            <a href="<?php echo $next_anchor; ?>" class="article-btn next-article-btn active mt-2">NEXT ARTICLE</a>
                        </div>

                        

                    </div>
                </div>
                <div class="col-lg-3 col-md-12 col-12">
                    <div class="filter-drawer blog-sidebar">



                        <div class="filter-widget">
                            <div class="filter-header faq-heading heading_18 d-flex align-items-center justify-content-between border-bottom">
                                Search
                            </div>
                            <div class="accordion-collapse">
                                <form action=" <?php echo BASE_URL; ?>search.php" method="get" class="search-form d-flex align-items-center mt_10">
                                    <input type="text" class="form-control" name="q" placeholder="Title or Content" required>
                                    <button type="submit"><i class="fas fa-search"></i></button>
                                </form>
                            </div>
                        </div>

                            
                        
                        <div class="filter-widget">
                            <div class="filter-header faq-heading heading_18 d-flex align-items-center justify-content-between border-bottom">
                                Categories
                            </div>
                            <div class="accordion-collapse">
                                <ul class="filter-lists list-unstyled mb-0">

                                    <?php
                                    $statement = $pdo->prepare("SELECT * FROM post_categories ORDER BY name ASC");
                                    $statement->execute();
                                    $result = $statement->fetchAll(PDO :: FETCH_ASSOC);
                                    foreach ($result as $row) {
                                        ?>
                                            <li class="filter-item">
                                                <a class="filter-label" href="<?php echo BASE_URL; ?>category.php?slug=<?php echo $row['slug']; ?>">
                                                    <i class="fas fa-chevron-right mr_10"></i>
                                                    <?php echo $row['name']; ?>
                                                </a>
                                            </li>
                                        <?php
                                    }
                                    ?>
                                </ul>
                            </div>
                        </div>



                        <div class="filter-widget">
                            <div class="filter-header faq-heading heading_18 d-flex align-items-center border-bottom">
                                Latest Post
                            </div>
                            <div class="filter-related">

                                <?php
                                $statement = $pdo->prepare("SELECT * FROM posts ORDER BY id DESC LIMIT 3");
                                $statement->execute();
                                $result = $statement->fetchAll(PDO::FETCH_ASSOC);
                                foreach ($result as $row) {
                                    ?>
                                        <div class="related-item related-item-article d-flex">
                                            <div class="related-img-wrapper">
                                                <img class="related-img" src="<?php echo BASE_URL; ?>uploads/<?php echo $row['photo']; ?>" alt="img">
                                            </div>
                                            <div class="related-product-info">
                                                <h2 class="related-heading text_14">
                                                    <a href="<?php echo BASE_URL; ?>post.php?slug=<?php echo $row['slug']; ?>"><?php echo $row['title']; ?></a>
                                                </h2>
                                                <p class="article-card-published text_12 d-flex align-items-center mt-2">
                                                    <span class="article-date d-flex align-items-center">
                                                        <span class="icon-publish">
                                                            <i class="far fa-calendar-alt" style="font-size:16px;"></i>
                                                        </span>
                                                        <span class="ms-2"><?php echo date("d F, Y", strtotime($row['updated_at'])); ?></span>
                                                    </span>
                                                </p>
                                            </div>
                                        </div>
                                    <?php
                                }
                                ?>
                                
                            </div>
                        </div>




                        <div class="filter-widget">
                            <div class="filter-header faq-heading heading_18 d-flex align-items-center justify-content-between border-bottom">
                                Popular Tags
                            </div>
                            <ul class="filter-tags list-unstyled">
                                
                                <?php
                                $all_tags = [];
                                $statement = $pdo->prepare("SELECT * FROM posts");
                                $statement->execute();
                                $post_all = $statement->fetchAll(PDO :: FETCH_ASSOC);
                                foreach ($post_all as $row) {
                                    if($row['tags' ] == '') {
                                        continue;
                                    }
                                    $tags = explode(',', $row['tags']);
                                    foreach ($tags as $tag) {
                                        $tag = trim($tag);
                                        if(!in_array($tag, $all_tags)) {
                                        $all_tags[] = $tag;
                                        }
                                    }
                                }
                                ?>

                                <?php
                                for($i=0;$i<count($all_tags); $i++) {
                                    ?>
                                    <li class="tag-item"><a href=" <?php echo BASE_URL; ?>tag.php?name=<?php echo $all_tags[$i]; ?>"><?php echo $all_tags[$i]; ?></a></li>
                                    <?php
                                }
                                ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>            
</main>

<?php include "footer.php"; ?>