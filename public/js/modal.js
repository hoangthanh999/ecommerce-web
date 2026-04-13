// modal.js

function setupConfirmModal() {
    const confirmModal = document.getElementById('confirmdelete');

    if (confirmModal) {
        // Để tránh gắn nhiều lần listener khi gọi lại setupConfirmModal, 
        // ta nên xóa listener cũ trước (nếu có)
        confirmModal.removeEventListener('show.bs.modal', onShowModal);

        confirmModal.addEventListener('show.bs.modal', onShowModal);
    }
}

function onShowModal(event) {
    const modal = event.target;
    const button = event.relatedTarget;
    if (!button) return; // phòng trường hợp không có nút gọi modal

    const name = button.getAttribute('data-info');
    const action = button.getAttribute('data-action');

    const deleteForm = modal.querySelector('#delete-form-modal');
    const infoContainer = modal.querySelector('.modal-body.info');

    infoContainer.textContent = `Bạn có chắc chắn muốn xóa "${name}" không?`;
    deleteForm.setAttribute('action', action);
}

// Khởi tạo khi DOM sẵn sàng
document.addEventListener('DOMContentLoaded', function () {
    setupConfirmModal();
});

// Nếu bạn dùng ajax để load lại phần #cate-list, gọi lại setupConfirmModal()
// Ví dụ dùng jQuery ajaxComplete:
if (window.jQuery) {
    $(document).ajaxComplete(function () {
        setupConfirmModal();
    });
}
