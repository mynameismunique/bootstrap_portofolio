<?php
    $prefix = '../'; 
    $page_title = 'About';
    include '../component/header.php';
?>

<div class="row area-body" style="padding-top: 50px">
    <div class="col-12 text-center">
       <h2 class="section-title">HEY, KENALAN YUK!</h2>
    </div>
    <p class="text-center mb-4">Ada pepatah tak kenal maka tak sayang. Jadi, inilah segudang panggung biar bisa kenalan.
</p>
</div>


<div class="row" style="margin-bottom: 30px;">
    <div class="col-md-10 mx-auto">
        
        <div class="intro-box">
            <div class="row align-items-center">
                <div class="col-md-5 text-center">
                    <img src="<?php echo $prefix; ?>assets/images/profile.jpg" class="img-fluid rounded" alt="Foto Mugni Ramdani" style="max-width: 300px;">
                </div>
                
                <div class="col-md-7">
                    <h3 style="font-weight: bold; color: #000;">Mugni Ramdani</h3>
                    <p align="justify">Bagi saya, semuanya berawal dari sebuah cerita. Halo, saya Munique, seorang kreator digital dari Bandung yang menemukan cara untuk bercerita melalui <b>Desain</b> dan <b>Kode</b>. Kecintaan pada tulisan membawa saya ke dunia teknologi, tempat saya bisa membangun "panggung" digital untuk berbagai ide.</p>
                    <p align="justify">Dengan latar belakang desain produk, saya selalu berusaha menyeimbangkan fungsi dan keindahan dalam setiap proyek web yang saya kerjakan.</p>

                    <a href="https://www.linkedin.com/in/mugni-ramdani-b7435a23b/" class="btn btn-dark" target="_blank">Lihat LinkedIn</a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row area-body" style="padding-top: 20px; padding-bottom: 40px;">
    <div class="col-md-10 mx-auto">
        <div class="row">
            <div class="col-md-6">
                <h3 style="font-weight: bold; margin-bottom: 20px;">Keahlian</h3>
                <ul class="list-skill">
                    <li>
                        <strong>Bahasa Pemrograman</strong>
                        HTML, CSS, PHP, Python, Dart
                    </li>
                    <li>
                        <strong>JavaScript</strong>
                        Library: React, jQuery
                    </li>
                    <li>
                        <strong>Java</strong>
                        Platform: Android Development
                    </li>
                    <li>
                        <strong>Database</strong>
                        MySQL
                    </li>
                </ul>
            </div>
            
            <div class="col-md-6">
                <h3 style="font-weight: bold; margin-bottom: 20px;">Side Hustle</h3>
                <ul class="list-skill">
                    <li>
                        <strong>Kreator Konten</strong>
                        Mengelola channel YouTube Sarjana Wibu
                    </li>
                    <li>
                        <strong>Penulis</strong>
                        Menulis beberapa cerita fiksi di platform Fanfiction & Wattpad
                    </li>
                    <li>
                        <strong>Menggambar</strong>
                        Menggambar berbagai karakter dan ilustrasi digital
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php
    include '../component/footer.php';
?>