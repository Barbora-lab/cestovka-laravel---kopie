// Jediné JS v projektu: otevření / zavření okna "Správa rozpočtu".
const dlg = document.getElementById('budgetModal');
if (dlg) {
    document.querySelectorAll('[data-modal-open]').forEach(b => b.addEventListener('click', () => dlg.showModal()));
    document.querySelectorAll('[data-modal-close]').forEach(b => b.addEventListener('click', () => dlg.close()));
    if (dlg.hasAttribute('data-open')) dlg.showModal();
}
