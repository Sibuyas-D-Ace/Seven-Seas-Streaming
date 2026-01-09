document.addEventListener("DOMContentLoaded", function() {
    const navbar = document.getElementById('navbar');
    const trailerModal = document.getElementById('trailerModal');
    const trailerFrame = document.getElementById('trailerFrame');
    let autoCloseTimer;

    // 1. Navbar Scroll effect
    window.addEventListener('scroll', () => {
        navbar.style.backgroundColor = window.scrollY > 50 ? '#111' : 'transparent';
    });

    // 2. Modal Logic
    if (trailerModal && trailerFrame) {
        trailerModal.addEventListener('show.bs.modal', (event) => {
            const button = event.relatedTarget; 
            let url = button.getAttribute('data-trailer');

            // Force Embed and Add Autoplay + Mute
            // Mute=1 is the most important part to avoid a black screen
            const cleanUrl = url.split('?')[0]; 
            const finalSrc = `${cleanUrl}?autoplay=1&mute=1&rel=0&enablejsapi=1`;
            
            console.log("Loading Video:", finalSrc);
            trailerFrame.src = finalSrc;

            // 1 Minute Timer
            clearTimeout(autoCloseTimer);
            autoCloseTimer = setTimeout(() => {
                const modalInstance = bootstrap.Modal.getInstance(trailerModal);
                if (modalInstance) {
                    modalInstance.hide();
                }
            }, 60000); 
        });

        // 3. Cleanup on Close
        trailerModal.addEventListener('hidden.bs.modal', () => {
            trailerFrame.src = ""; // Stops the video
            clearTimeout(autoCloseTimer);
        });
    }
});