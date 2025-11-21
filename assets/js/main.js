document.addEventListener('DOMContentLoaded', function() {
    
    const galleryContainer = document.getElementById('featured-image');

    if (galleryContainer) {
        const storyLinks = document.querySelectorAll('.story-link');
        const featuredImage = document.getElementById('featured-image');
        const featuredTitle = document.getElementById('featured-title');
        const featuredTags = document.getElementById('featured-tags');
        const featuredDesc = document.getElementById('featured-description');
        const featuredLink = document.getElementById('featured-link');

        storyLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault(); 

                const data = this.dataset; 

                featuredImage.src = data.gambar;
                featuredImage.alt = data.judul;
                featuredTitle.innerHTML = data.judul;
                featuredDesc.innerHTML = data.deskripsi;
                featuredLink.href = data.link;

                featuredTags.innerHTML = ''; 
                const tagsArray = data.tag.split(', ');
                tagsArray.forEach(tag => {
                    const span = document.createElement('span');
                    span.className = 'badge bg-secondary me-1';
                    span.textContent = tag;
                    featuredTags.appendChild(span);
                });

                document.querySelectorAll('.story-tab').forEach(tab => {
                    tab.style.fontWeight = 'normal';
                });
                
                this.closest('.story-tab').style.fontWeight = 'bold';
            });
        });
    }
    
});