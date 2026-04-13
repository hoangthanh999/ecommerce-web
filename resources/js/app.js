// Nếu bạn đang xài Vite hoặc Mix, ở đầu file:
import * as bootstrap from 'bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    const flash = document.getElementById('flash-message');
    if (flash) {
        setTimeout(() => {
            // Đóng alert bằng API của bootstrap
            const bsAlert = bootstrap.Alert.getOrCreateInstance(flash);
            bsAlert.close();
        }, 100);
    }
});
