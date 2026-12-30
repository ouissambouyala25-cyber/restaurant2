/**
 * D10 / D11 (Bouyala & Benchinech) : Vérification AJAX en temps réel de la disponibilité des tables.
 */
document.addEventListener('DOMContentLoaded', () => {
    const dateInput = document.getElementById('date_reservation');
    const nbInput = document.getElementById('nb_personnes');
    const hiddenTime = document.getElementById('heure_reservation');
    const container = document.getElementById('slots-container');
    const statusBox = document.getElementById('availability-status');

    if (!dateInput || !nbInput || !hiddenTime || !container || !statusBox) return;

    const bindSlotButtons = () => {
        container.querySelectorAll('.slot-btn:not(:disabled)').forEach((btn) => {
            btn.addEventListener('click', () => {
                container.querySelectorAll('.slot-btn').forEach((b) => b.classList.remove('selected'));
                btn.classList.add('selected');
                hiddenTime.value = btn.getAttribute('data-time') || '';
            });
        });
    };

    const renderSlots = (creneaux) => {
        const midi = creneaux.filter((c) => c.service === 'midi');
        const soir = creneaux.filter((c) => c.service === 'soir');
        const selected = hiddenTime.value;
        let html = '';

        const renderGroup = (label, list) => {
            if (list.length === 0) return '';
            let out = `<div class="slots-group-label">${label}</div><div class="slots-grid">`;
            list.forEach((c) => {
                const disabled = c.disponible ? '' : 'disabled';
                const isSelected = c.disponible && selected === c.heure ? ' selected' : '';
                const title = c.passe
                    ? 'Créneau passé'
                    : (c.disponible ? `${c.tables_libres} table(s) disponible(s)` : 'Complet');
                out += `<button type="button" class="slot-btn${isSelected}" data-time="${c.heure}" title="${title}" ${disabled}>${c.heure}</button>`;
            });
            out += '</div>';
            return out;
        };

        html += renderGroup('Service du midi', midi);
        html += renderGroup('Service du soir', soir);
        container.innerHTML = html;

        // Si le créneau sélectionné n'est plus dispo, le réinitialiser
        const stillValid = creneaux.some((c) => c.heure === selected && c.disponible);
        if (!stillValid) {
            hiddenTime.value = '';
        }
        bindSlotButtons();
    };

    const refresh = async () => {
        const date = dateInput.value;
        const nb = nbInput.value;
        if (!date || !nb) return;

        statusBox.className = 'availability-status';
        statusBox.textContent = 'Vérification des disponibilités…';

        try {
            const resp = await fetch(
                `index.php?page=api-disponibilites&date=${encodeURIComponent(date)}&personnes=${encodeURIComponent(nb)}`,
                { headers: { 'Accept': 'application/json' } }
            );
            const data = await resp.json();
            if (!data.ok) {
                statusBox.className = 'availability-status closed';
                statusBox.textContent = data.message || 'Impossible de vérifier les disponibilités.';
                container.innerHTML = '';
                return;
            }
            if (!data.ouvert) {
                statusBox.className = 'availability-status closed';
                statusBox.textContent = data.message;
                container.innerHTML = '';
                hiddenTime.value = '';
                return;
            }

            const hasAvailable = (data.creneaux || []).some((c) => c.disponible);
            statusBox.className = hasAvailable ? 'availability-status' : 'availability-status full';
            statusBox.textContent = data.message;
            renderSlots(data.creneaux || []);
        } catch {
            statusBox.className = 'availability-status closed';
            statusBox.textContent = 'Erreur réseau lors de la vérification. Réessayez.';
        }
    };

    bindSlotButtons();
    dateInput.addEventListener('change', refresh);
    nbInput.addEventListener('change', refresh);
});
