<?php
    $prefix = '../';
    $page_title = 'Galeri';
    include '../component/header.php';

    $karya_tulisan = [
        [
            'id' => 'karya1',
            'judul' => 'Two Hearts, One Enternity',
            'tanggal' => '25 Juli 2020',
            'gambar' => $prefix . 'assets/images/story1.jpg',
            'tag' => 'Drama, Fantasy, Romance',
            'deskripsi' => 'Renée Hana, seorang elf berusia 800 tahun,ia menjalani kehidupan tenang dengan menyamar sebagai guru di sebuah SMA di kota Karuizawa.',
            'link' => '#' 
        ],
        [
            'id' => 'karya2',
            'judul' => 'Love Datta',
            'tanggal' => '16 Juni 2020',
            'gambar' => $prefix . 'assets/images/story2.jpg', 
            'tag' => 'Romance, Fanfiction',
            'deskripsi' => 'Naruko kadang memikirkan, bagaimana sih rasanya memiliki kekasih? Lalu bagaimana rasanya ciuman pertama.',
            'link' => '#'
        ],
        [
            'id' => 'karya3',
            'judul' => 'Unfinished Sentences',
            'tanggal' => '10 Mei 2020',
            'gambar' => $prefix . 'assets/images/story3.jpg',
            'tag' => 'Drama, Hurt/Comfort',
            'deskripsi' => 'Mengisahkan seorang guru, Naruto Uzumaki, yang berusaha menulis babak baru dalam hidupnya setelah lari dari masa lalu yang tragis.',
            'link' => '#'
        ]
    ];

    $karya_visual = [
        [
            'gambar' => $prefix . 'assets/images/visual1.jpg',
            'judul' => 'Ilustrasi OC'
        ],
        [
            'gambar' => $prefix . 'assets/images/visual2.jpeg',
            'judul' => 'Ilustrasi OC Full Body'
        ],
        [
            'gambar' => $prefix . 'assets/images/visual3.jpg',
            'judul' => 'Ilustrasi Sillhouette'
        ]
    ];

    $featured_karya = $karya_tulisan[0];
?>

<style>
    .list-group-item.active {
        background-color: #f8f9fa;
        color: #000;
        border-color: #dee2e6;
        border-left: 4px solid #F9D74C;
        font-weight: bold;
    }
    .list-group-item {
        border: none;
        border-bottom: 1px solid #f0f0f0;
        padding: 15px;
        transition: all 0.2s;
    }
    .list-group-item:hover {
        background-color: #fafafa;
        padding-left: 20px;
    }
</style>

<div class="row area-body" style="padding-top: 50px">
    <div class="col-12 text-center">
       <h2 class="section-title">GALERI KARYA</h2>
    </div>
    <p class="text-center mb-4">Kumpulan video, tulisan, dan karya lainnya yang pernah saya buat.</p>
</div>

<div class="row" style="margin-bottom: 20px;">
    <div class="col-11 mx-auto" style="background-color: #ffffff; padding: 30px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
        <div class="row">
            
            <div class="col-md-4 order-md-1 order-3 mb-4 mb-md-0">
                <div class="list-group list-group-flush">
                    <?php foreach ($karya_tulisan as $karya) : ?>
                        <?php $isActive = ($karya['id'] == $featured_karya['id']); ?>
                        <a href="#" class="list-group-item list-group-item-action story-link <?php echo $isActive ? 'active' : ''; ?>"
                           data-id="<?php echo $karya['id']; ?>"
                           data-judul="<?php echo htmlspecialchars($karya['judul']); ?>"
                           data-gambar="<?php echo $karya['gambar']; ?>"
                           data-tag="<?php echo htmlspecialchars($karya['tag']); ?>"
                           data-deskripsi="<?php echo htmlspecialchars($karya['deskripsi']); ?>"
                           data-link="<?php echo $karya['link']; ?>">
                            <div class="d-flex w-100 justify-content-between align-items-center">
                                <h6 class="mb-1"><?php echo $karya['judul']; ?></h6>
                            </div>
                            <small class="text-muted"><?php echo $karya['tanggal']; ?></small>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="col-md-8 order-md-2 order-1">
                <div class="row">
                    <div class="col-md-5 mb-3">
                        <img src="<?php echo $featured_karya['gambar']; ?>" class="img-fluid rounded shadow-sm w-100" alt="<?php echo $featured_karya['judul']; ?>" id="featured-image" style="object-fit: cover; height: 100%; min-height: 300px;">
                    </div>
                    <div class="col-md-7">
                        <h3 id="featured-title" class="mb-2"><?php echo $featured_karya['judul']; ?></h3>
                        <div id="featured-tags" class="mb-3">
                            <?php 
                            $tags = explode(', ', $featured_karya['tag']);
                            foreach ($tags as $tag) {
                                echo '<span class="badge bg-secondary me-1" style="font-weight:normal; font-size: 0.8em;">' . htmlspecialchars($tag) . '</span>';
                            }
                            ?>
                        </div>
                        <p id="featured-description" class="text-muted" style="line-height: 1.8;"><?php echo htmlspecialchars($featured_karya['deskripsi']); ?></p>
                        <a href="<?php echo $featured_karya['link']; ?>" class="btn btn-dark mt-3" target="_blank" id="featured-link">Baca di Wattpad</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<div class="row area-body" style="padding-top: 40px;">
    <div class="col-12 text-center">
        <h2 style="font-weight: bold; color: #000; text-transform: uppercase;">Karya Visual</h2>
        <p>Galeri ilustrasi, hasil cosplay, atau jepretan fotografi.</p>
    </div>
</div>

<div class="col-11 mx-auto" style="margin-bottom: 40px;">
    <div class="row">
        <?php foreach ($karya_visual as $karya) : ?>
            <div class="col-12 col-sm-6 col-md-4">
                <div class="card mb-4 shadow-sm project-card">
                    <img src="<?php echo $karya['gambar']; ?>" class="card-img-top" alt="<?php echo $karya['judul']; ?>" 
                         style="border-radius: 8px 8px 0 0; height: 350px; object-fit: cover; object-position: top;">
                    
                    <div class="card-body text-center">
                        <p class="card-text" style="font-weight: 500;"><?php echo htmlspecialchars($karya['judul']); ?></p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const storyLinks = document.querySelectorAll('.story-link');
    const featuredImage = document.getElementById('featured-image');
    const featuredTitle = document.getElementById('featured-title');
    const featuredTags = document.getElementById('featured-tags');
    const featuredDescription = document.getElementById('featured-description');
    const featuredLink = document.getElementById('featured-link');

    storyLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();

            storyLinks.forEach(l => l.classList.remove('active'));
            this.classList.add('active');

            featuredImage.src = this.dataset.gambar;
            featuredImage.alt = this.dataset.judul;
            featuredTitle.innerText = this.dataset.judul;
            featuredDescription.innerText = this.dataset.deskripsi;
            featuredLink.href = this.dataset.link;

            featuredTags.innerHTML = '';
            const tagsArray = this.dataset.tag.split(', ');
            tagsArray.forEach(tag => {
                const span = document.createElement('span');
                span.className = 'badge bg-secondary me-1';
                span.style.fontWeight = 'normal';
                span.style.fontSize = '0.8em';
                span.innerText = tag;
                featuredTags.appendChild(span);
            });
        });
    });
});
</script>

<?php
    include '../component/footer.php';
?>