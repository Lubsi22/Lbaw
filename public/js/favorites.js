async function toggleFavorite(element) {

    const jobId = element.getAttribute('data-id');
    const isNowFavorite = element.classList.toggle('fav');

    if (window.location.pathname.includes('/favorites') && !isNowFavorite) {
        
        const card = element.closest('.job-card');
        
        if (card) {
            card.style.transition = "all 0.5s ease";
            card.style.opacity = "0";
            card.style.transform = "translateX(50px)"; 
            setTimeout(() => {
                card.remove();
                if (document.querySelectorAll('.job-card').length === 0) {
                    location.reload();
                }
            }, 500);
        }
    }
    
    try {
        const response = await fetch(`/job-offers/${jobId}/favorite`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });

        if (!response.ok) {
            throw new Error('Failed to save');
        }

    } catch (error) {
        console.error('Error:', error);
        element.classList.toggle('fav');
    }
}