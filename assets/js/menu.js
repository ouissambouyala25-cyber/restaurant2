/**
 * D04 (Benchinech) : Interaction légère de filtrage sur la page du menu.
 */
document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.querySelector('[data-menu-search]');
    const cards = document.querySelectorAll('[data-dish-card]');
    if (!searchInput || cards.length === 0) return;

    searchInput.addEventListener('input', () => {
        const q = searchInput.value.trim().toLowerCase();
        cards.forEach((card) => {
            const haystack = (card.getAttribute('data-search') || '').toLowerCase();
            card.style.display = q === '' || haystack.includes(q) ? '' : 'none';
        });

        // Masquer les titres de catégorie sans plat visible
        document.querySelectorAll('[data-category-block]').forEach((block) => {
            const visibleCards = block.querySelectorAll('[data-dish-card]:not([style*="display: none"])');
            block.style.display = visibleCards.length > 0 ? '' : 'none';
        });
    });
});
