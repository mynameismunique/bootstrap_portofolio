<?php
    $prefix = '';
    $page_title = 'Home';
    include 'component/header.php';

    include 'component/posts-data.php';

    $projects = [
        [
            'gambar' => $prefix . 'assets/images/foodinaja.jpg',
            'judul' => 'Food\'in Aja',
            'deskripsi' => 'Aplikasi menu digital interaktif berbasis Android.'
        ],
        [
            'gambar' => $prefix . 'assets/images/portofolio.jpg',
            'judul' => 'Website Portofolio',
            'deskripsi' => 'Merancang dan membangun website portofolio ini dari awal.'
        ],
        [
            'gambar' => $prefix . 'assets/images/podcast.jpg',
            'judul' => 'Podcast Opinique',
            'deskripsi' => 'Siniar pribadi yang dikelola untuk berbagi opini.'
        ]
    ];

    $tulisan_terbaru = array_slice($posts_data, 0, 4); 
?>

<div class="row">
    <div class="col-12 area-hero p-0"> 
        <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
            </div>
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="<?php echo $prefix; ?>assets/images/slide1.jpg" class="d-block w-100" alt="Slide 1">
                </div>
                <div class="carousel-item">
                    <img src="<?php echo $prefix; ?>assets/images/slide2.jpg" class="d-block w-100" alt="Slide 2">
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>
</div>

<div class="row area-body" style="padding-top: 50px">
    <div class="col-12 text-center">
       <h2 class="section-title">PROJECT</h2>
    </div>
    <p class="text-center mb-4">Beberapa project yang pernah saya kerjakan.</p>
</div>

<div class="row" style="padding: 0 40px 20px 40px;">
    <?php foreach ($projects as $project) : ?>
    <div class="col-md-4">
        <div class="card project-card mb-4">
            <img src="<?php echo $project['gambar']; ?>" class="card-img-top" alt="<?php echo $project['judul']; ?>">
            <div class="card-body">
                <h5 class="card-title"><?php echo htmlspecialchars($project['judul']); ?></h5>
                <p class="card-text"><?php echo htmlspecialchars($project['deskripsi']); ?></p>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<div class="row area-body" style="padding-top: 50px">
    <div class="col-12 text-center">
       <h2 class="section-title">TULISAN TERBARU</h2>
    </div>
    <p class="text-center mb-4">Beberapa tulisan terbaru dari blog saya.</p>
</div>

<div class="row" style="padding: 0 40px 40px 40px;">
    <?php foreach ($tulisan_terbaru as $tulisan) : ?>
    <div class="col-md-3">
        <a href="pages/post.php?id=<?php echo $tulisan['id']; ?>" class="card-link-wrapper">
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
    include 'component/footer.php';
?>