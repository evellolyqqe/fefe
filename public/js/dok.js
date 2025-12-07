
document.addEventListener('DOMContentLoaded', () => {
    let selectedItem = null;

    document.querySelectorAll('.viewBtn').forEach(btn => {
        btn.addEventListener('click', () => {
            selectedItem = JSON.parse(btn.dataset.item);

            document.getElementById('viewName').textContent = selectedItem.nama;
            document.getElementById('viewMedicine').textContent = selectedItem.nama;
            document.getElementById('viewPatient').textContent = selectedItem.MC ?? 'None';
            document.getElementById('viewCaretaker').textContent = selectedItem.ML ?? 'None';
            document.getElementById('viewType').textContent = selectedItem.Website ?? 'None';
            document.getElementById('viewRating').textContent = selectedItem.personal_rating ?? 'None';
            document.getElementById('viewAmount').textContent = selectedItem.Safeness ?? 'None';

            const deleteLink = document.getElementById('deleteLink');
            if (deleteLink) deleteLink.href = `/delete/${selectedItem.id}`;

            const viewModal = new bootstrap.Modal(document.getElementById('viewModal'));
            viewModal.show();
        });
    });

    document.getElementById('openEditBtn')?.addEventListener('click', () => {
        if (!selectedItem) return;

        document.getElementById('editName').value = selectedItem.nama;
        document.getElementById('editPatient').value = selectedItem.MC ?? '';
        document.getElementById('editCaretaker').value = selectedItem.ML ?? '';
        document.getElementById('editType').value = selectedItem.Website ?? '';
        document.getElementById('editRating').value = selectedItem.personal_rating ?? '';
        document.getElementById('editAmount').value = selectedItem.Safeness ?? '';
        

        document.getElementById('editForm').action = `/update/${selectedItem.id}`;

        const viewModal = bootstrap.Modal.getInstance(document.getElementById('viewModal'));
        viewModal.hide();

        const editModal = new bootstrap.Modal(document.getElementById('editModal'));
        editModal.show();
    });
});
document.getElementById('deleteLink').href = "/dok/hapus/" + data.id;
