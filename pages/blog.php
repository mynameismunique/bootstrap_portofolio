<?php
    $prefix = '../';
    $page_title = 'Blog';
    include '../component/header.php';

    include '../component/posts-data.php';
?>

<div class="row area-body" style="padding-top: 50px">
    <div class="col-12 text-center">
       <h2 class="section-title">TULISAN DALAM BLOG</h2>
    </div>
    <p class="text-center mb-4">Kalau menurutmu tulisan saya bagus, mungkin itu ada hubungannya dengan jenis font yang saya pakai.</p>
</div>


<div class="row" style="padding: 0 40px 40px 40px;">
    
    <?php foreach ($posts_data as $tulisan) : ?>
    
    <div class="col-md-3">
        <a href="post.php?id=<?php echo $tulisan['id']; ?>" class="card-link-wrapper">
            <div class="card project-card mb-4">
                <img src="<?php echo $prefix . $tulisan['gambar']; ?>" class="card-img-top" alt="<?php echo $tulisan['judul']; ?>">
                <div class="card-body">
                    <h5 class="card-title"><?php echo htmlspecialchars($tulisan['judul']); ?></h5>
                </div>
            </div>
        </a>
    </div>

    <?php endforeach; ?>

</div>

<?php
    include '../component/footer.php';
?>