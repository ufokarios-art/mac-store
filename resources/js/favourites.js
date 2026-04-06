document.addEventListener('DOMContentLoaded', function() {
    const initialFavourites = window.initialFavourites || [];

    // Update heart icons
    document.querySelectorAll('.product-card').forEach(card => {
        const productId = parseInt(card.dataset.productId);
        const heartIcon = card.querySelector('.heart-icon');
        if (initialFavourites.includes(productId)) {
            heartIcon.classList.remove('text-gray-400');
            heartIcon.classList.add('text-red-500', 'fill-current');
        }
    });

    // Delegate click events
    document.addEventListener('click', async function(e) {
        const btn = e.target.closest('.favourite-btn');
        if (!btn) return;

        const card = btn.closest('.product-card');
        const productId = card.dataset.productId;
        const heartIcon = btn.querySelector('.heart-icon');

        const response = await fetch(`/favourite/toggle/${productId}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
            }
        });
        const data = await response.json();

        if (data.favourited) {
            heartIcon.classList.remove('text-gray-400');
            heartIcon.classList.add('text-red-500', 'fill-current');
        } else {
            heartIcon.classList.remove('text-red-500', 'fill-current');
            heartIcon.classList.add('text-gray-400');
        }
    });
});