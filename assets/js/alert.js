/**
 * SweetAlert2 Helper Functions
 * Standardized notifications for ShoppingShoes
 */

const showSuccess = (title, text) => {
    return Swal.fire({
        icon: 'success',
        title: title,
        text: text,
        showConfirmButton: false,
        timer: 2000,
        timerProgressBar: true
    });
};

const showError = (title, text) => {
    return Swal.fire({
        icon: 'error',
        title: title,
        text: text,
        confirmButtonColor: '#4e73df'
    });
};

const showWarning = (title, text) => {
    return Swal.fire({
        icon: 'warning',
        title: title,
        text: text,
        confirmButtonColor: '#4e73df'
    });
};

const showConfirm = (title, text, confirmButtonText = 'Ya, Lanjutkan!') => {
    return Swal.fire({
        title: title,
        text: text,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#4e73df',
        cancelButtonColor: '#858796',
        confirmButtonText: confirmButtonText,
        cancelButtonText: 'Batal'
    });
};

const confirmLogout = (logoutUrl) => {
    return showConfirm('Logout?', 'Apakah Anda yakin ingin keluar dari sistem?').then((result) => {
        if (result.isConfirmed) {
            window.location.href = logoutUrl;
        }
    });
};
