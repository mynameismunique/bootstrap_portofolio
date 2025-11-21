</div> <footer class="main-footer">
        <div class="container">
            <div class="row align-items-center">
                
                <div class="col-md-6">
                    <p class="footer-email-label">Send email for business:</p>
                    <h4 class="footer-email">kerjasama@munique.my.id</h4>
                    <div class="footer-social-icons">
                        <a href="#" class="social-icon youtube"><i class="fab fa-youtube"></i></a>
                        <a href="https://instagram.com/mynameismunique" class="social-icon instagram"><i class="fab fa-instagram"></i></a>
                        <a href="https://www.tiktok.com/@mynameismunique" class="social-icon tiktok"><i class="fab fa-tiktok"></i></a>
                        <a href="https://x.com/mynameismunique" class="social-icon twitter"><i class="fab fa-twitter"></i></a>
                    </div>
                </div>
                
                <div class="col-md-6 text-end">
                    <img src="<?php echo $prefix; ?>assets/images/footer_avatar.jpg" alt="Avatar" class="footer-avatar">
                </div>

            </div>
        </div>
    </footer>
    
    <div class="sub-footer">
        <p>Hak Cipta &copy; 2025 Munique – Mugni Ramdani</p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script src="<?php echo $prefix; ?>assets/js/main.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', (event) => {
            const toggleButton = document.getElementById('theme-toggle');
            const body = document.body;
            
            // Cek apakah tombol ada (biar ga error kalau script jalan tapi tombol belum load)
            if (toggleButton) {
                const icon = toggleButton.querySelector('i');

                // 1. Cek Memori (Local Storage) saat halaman dibuka
                // Kalau user sebelumnya udah pilih 'dark', kita setel langsung
                if (localStorage.getItem('theme') === 'dark') {
                    body.classList.add('dark-mode');
                    icon.classList.remove('fa-moon');
                    icon.classList.add('fa-sun'); // Ganti ikon jadi matahari
                }

                // 2. Saat Tombol Diklik
                toggleButton.addEventListener('click', () => {
                    body.classList.toggle('dark-mode'); // Pasang/Copot class dark-mode

                    // Simpan pilihan ke memori
                    if (body.classList.contains('dark-mode')) {
                        localStorage.setItem('theme', 'dark');
                        icon.classList.remove('fa-moon');
                        icon.classList.add('fa-sun');
                    } else {
                        localStorage.setItem('theme', 'light');
                        icon.classList.remove('fa-sun');
                        icon.classList.add('fa-moon');
                    }
                });
            }
        });
    </script>
    </body>
</html>