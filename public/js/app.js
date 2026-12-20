document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-n][data-k]').forEach((button) => {
        button.addEventListener('click', () => {
            document.getElementById('total_students').value = button.dataset.n;
            document.getElementById('total_groups').value = button.dataset.k;
        });
    });
});
