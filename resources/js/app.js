const openDialog = (id) => {
    const dialog = document.getElementById(id);

    if (dialog && typeof dialog.showModal === 'function' && !dialog.open) {
        dialog.showModal();
    }
};

document.addEventListener('click', (event) => {
    const opener = event.target.closest('[data-dialog-open]');

    if (opener) {
        event.preventDefault();
        openDialog(opener.dataset.dialogOpen);
        return;
    }

    const closer = event.target.closest('[data-dialog-close]');

    if (closer) {
        event.preventDefault();
        closer.closest('dialog')?.close();
    }
});

document.querySelectorAll('dialog').forEach((dialog) => {
    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) {
            dialog.close();
        }
    });
});

document.addEventListener('DOMContentLoaded', () => {
    const openOnLoad = document.body.dataset.openDialog;

    if (openOnLoad) {
        openDialog(openOnLoad);
    }
});
