/**
 * D13 / D14 (Benchinech & Bouyala) : Calcul automatique du panier et bascule retrait/livraison.
 */
document.addEventListener('DOMContentLoaded', () => {
    const formatEuro = (val) => val.toFixed(2).replace('.', ',') + ' €';

    // 1. Boutons +/- quantité dans le panier avec recalcul immédiat du total
    const recalcCart = () => {
        let total = 0;
        document.querySelectorAll('[data-cart-row]').forEach((row) => {
            const unit = parseFloat(row.getAttribute('data-unit-price') || '0');
            const input = row.querySelector('[data-qty-input]');
            const lineEl = row.querySelector('[data-line-total]');
            const qty = Math.max(0, parseInt(input ? input.value : '0', 10) || 0);
            const sub = unit * qty;
            if (lineEl) lineEl.textContent = formatEuro(sub);
            total += sub;
        });

        const subtotalEl = document.querySelector('[data-cart-subtotal]');
        if (subtotalEl) subtotalEl.textContent = formatEuro(total);
    };

    document.querySelectorAll('[data-qty-minus]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const input = btn.parentElement.querySelector('[data-qty-input]');
            if (!input) return;
            input.value = Math.max(0, (parseInt(input.value, 10) || 0) - 1);
            recalcCart();
        });
    });

    document.querySelectorAll('[data-qty-plus]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const input = btn.parentElement.querySelector('[data-qty-input]');
            if (!input) return;
            input.value = Math.min(30, (parseInt(input.value, 10) || 0) + 1);
            recalcCart();
        });
    });

    document.querySelectorAll('[data-qty-input]').forEach((input) => {
        input.addEventListener('input', recalcCart);
    });

    // 2. Bascule retrait / livraison sur la page de validation commande (D14)
    const modeRadios = document.querySelectorAll('input[name="mode_reception"]');
    const adresseBlock = document.getElementById('adresse-livraison-group');
    const adresseInput = document.getElementById('adresse_livraison');
    const fraisEl = document.getElementById('checkout-frais');
    const totalEl = document.getElementById('checkout-total');

    if (modeRadios.length > 0 && adresseBlock && totalEl) {
        const sousTotal = parseFloat(totalEl.getAttribute('data-sous-total') || '0');
        const fraisConfig = parseFloat(totalEl.getAttribute('data-frais-config') || '0');

        const updateMode = () => {
            const checked = document.querySelector('input[name="mode_reception"]:checked');
            const isLivraison = checked && checked.value === 'livraison';
            adresseBlock.style.display = isLivraison ? '' : 'none';
            if (adresseInput) adresseInput.required = !!isLivraison;
            const frais = isLivraison ? fraisConfig : 0;
            if (fraisEl) fraisEl.textContent = isLivraison ? formatEuro(frais) : 'Offert';
            totalEl.textContent = formatEuro(sousTotal + frais);
        };

        modeRadios.forEach((r) => r.addEventListener('change', updateMode));
        updateMode();
    }
});
