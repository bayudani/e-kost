import Swal from 'sweetalert2'
window.Swal = Swal

const Toast = Swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 3000,
    timerProgressBar: true,
    didOpen: (toast) => {
        toast.addEventListener('mouseenter', Swal.stopTimer)
        toast.addEventListener('mouseleave', Swal.resumeTimer)
    }
})

document.addEventListener('alert', function(event) {
    const { type, message } = event.detail
    const iconMap = { success: 'success', error: 'error', warning: 'warning', info: 'info' }
    Toast.fire({ icon: iconMap[type] || 'info', title: message })
})

document.addEventListener('DOMContentLoaded', function() {
    const flashEl = document.getElementById('flash-message')
    if (flashEl) {
        const type = flashEl.dataset.type || 'success'
        const message = flashEl.dataset.message
        if (message) {
            Toast.fire({ icon: type, title: message })
        }
    }
})
