<?php
    $prefix = '../';
    $page_title = 'Detail Tulisan';
    include '../component/header.php';

    include '../component/posts-data.php';

    $post_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

    $found_post = null;
    foreach ($posts_data as $post) {
        if ($post['id'] == $post_id) {
            $found_post = $post;
            break;
        }
    }
?>

<div class="row area-body" style="padding-top: 40px; padding-bottom: 40px;">
    <div class="col-md-10 mx-auto"> 

        <?php if ($found_post): ?>
            
            <center><h2 class="section-title" style="display: block;"><?php echo htmlspecialchars($found_post['judul']); ?></h2></center>
            
            <br>
            
            <img src="<?php echo $prefix . $found_post['gambar']; ?>" class="img-fluid rounded mb-4 d-block mx-auto" alt="<?php echo htmlspecialchars($found_post['judul']); ?>">
            
            <div class="post-content">
                <?php echo $found_post['content']; ?>
            </div>

        <?php else: ?>
            
            <h2 class="section-title">Post Tidak Ditemukan</h2>
            <p>Maaf, tulisan yang kamu cari tidak ada. Silakan kembali ke halaman <a href="blog.php">Blog</a>.</p>

        <?php endif; ?>

    </div>
</div>

<?php
    include '../component/footer.php';
?>