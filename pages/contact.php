<?php
    $prefix = '../'; 
    $page_title = 'Kontak';
    include '../component/header.php';
?>
    
<div class="row area-body" style="padding-top: 50px; padding-bottom: 50px;">
    <div class="col-12 text-center">
       <h2 class="section-title">HUBUNGI SAYA</h2>
    </div>
    <p class="text-center mb-4">Punya pertanyaan, kritik, saran, atau ingin bekerja sama? Jangan ragu hubungi aku!.</p>
</div>
    <div class="col-md-10 mx-auto">
        <div class="row">

            <div class="col-md-7">
                <h3 class="h4 mb-3">Kirim Pesan Langsung</h3>

                <form id="contactForm" action="proses-kontak.php" method="POST">
                    
                    <div class="mb-3">
                        <label for="inputNama" class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" id="inputNama" name="nama" required>
                    </div>

                    <div class="mb-3">
                        <label for="inputEmail" class="form-label">Alamat Email</label>
                        <input type="email" class="form-control" id="inputEmail" name="email" required>
                    </div>

                    <div class="mb-3">
                        <label for="inputSubjek" class="form-label">Subjek</label>
                        <input type="text" class="form-control" id="inputSubjek" name="subjek">
                    </div>

                    <div class="mb-3">
                        <label for="inputPesan" class="form-label">Pesan</label>
                        <textarea class="form-control" id="inputPesan" name="pesan" rows="5" required></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">Kirim Pesan</button>

                </form>
            </div>
            <div class="col-md-5">
                <h3 class="h4 mb-3">Info Kontak Lainnya</h3>
                <p>Kamu juga bisa menghubungiku langsung melalui:</p>
                
                <ul class="list-unstyled" style="line-height: 2.2;">
                    <li>
                        <strong><i class="fas fa-envelope"></i> Email:</strong><br>
                        <a href="mailto:kerjasama@munique.my.id">kerjasama@munique.my.id</a>
                    </li>
                    <li>
                        <strong><i class="fab fa-linkedin"></i> LinkedIn:</strong><br>
                        <a href="https://linkedin.com/in/mugniramdani" target="_blank">Mugni Ramdani</a>
                    </li>
                    <li>
                        <strong><i class="fab fa-github"></i> GitHub:</strong><br>
                        <a href="https://github.com/mynameismunique" target="_blank">mynameismunique</a>
                    </li>
                    </ul>
            </div>
            </div>
    </div>
</div>


<?php
    include $prefix . 'component/footer.php';
?>