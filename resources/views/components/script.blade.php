<script>
    document.getElementById('show-done')?.addEventListener('change', (e) => {
        document.querySelectorAll('[data-status="done"]').forEach((card) => {
            card.hidden = !e.target.checked;
        });

        document.querySelectorAll('[data-group]').forEach((group) => {
            group.hidden = !group.querySelector('article:not([hidden])');
        });
    });

    document.querySelectorAll('[data-remind-title]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const title = btn.dataset.remindTitle || 'Task';
            const toast = document.querySelector('.toast');
            if (toast) {
                toast.textContent = `Reminder set later for "${title}"`;
                toast.classList.add('is-on');
                clearTimeout(window.__taskToastTimer);
                window.__taskToastTimer = setTimeout(() => toast.classList.remove('is-on'), 2400);
            }
        });
    });
</script>