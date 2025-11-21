<?php
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - Portofolio Saya</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <link rel="stylesheet" href="<?php echo $prefix; ?>assets/css/style.css">
</head>
<body class="area-background">

    <header class="header-wrapper">
        <div class="container">
            <div class="header-container">
                
                <div class="area-logo">
                    <h1><a href="<?php echo $prefix; ?>index.php">MUNIQUE.</a></h1>
                </div>
                
                <div class="area-navigasi">
                    <nav>
                        <a href="<?php echo $prefix; ?>index.php" class="<?php echo ($page_title == 'Home') ? 'nav-active' : ''; ?>">Home</a>
                        <a href="<?php echo $prefix; ?>pages/about.php" class="<?php echo ($page_title == 'About') ? 'nav-active' : ''; ?>">About</a>
                        <a href="<?php echo $prefix; ?>pages/blog.php" class="<?php echo ($page_title == 'Blog') ? 'nav-active' : ''; ?>">Blog</a>
                        <a href="<?php echo $prefix; ?>pages/gallery.php" class="<?php echo ($page_title == 'Galeri') ? 'nav-active' : ''; ?>">Galeri</a>

                        <button id="theme-toggle" title="Ganti Tema" style="background: transparent; border: none; color: inherit; margin-left: 15px; font-size: 1.1rem; cursor: pointer; padding: 5px;">
                            <i class="fas fa-moon"></i>
                        </button>
                        <a href="<?php echo $prefix; ?>pages/contact.php" class="nav-button <?php echo ($page_title == 'Kontak') ? 'nav-active' : ''; ?>">Kontak</a>
                    </nav>
                </div>

            </div>
        </div>
    </header>

    <div class="container area-konten-utama">