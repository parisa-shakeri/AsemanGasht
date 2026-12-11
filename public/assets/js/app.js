import DatePicker from "modern-jalali-datepicker";
import "modern-jalali-datepicker/style.css";
function showToast(message) {
    const toast = document.createElement('div');
    toast.className = 'toast';
    toast.textContent = message;
    document.body.appendChild(toast);
    window.setTimeout(() => toast.remove(), 3000)
}

document.addEventListener('submit', event => {
    const form = event.target;
    if (form.matches('[data-demo-form]')) {
        event.preventDefault();
        showToast('این فرم هنوز به بک‌اند متصل نشده است.')
    }
});
document.addEventListener('DOMContentLoaded', () => {
    const departurePicker = new DatePicker({
        element: '#departure_datetime',
        time: true,
        hourFormat: 24,
        showSeconds: false,
        format: 'YYYY/MM/DD HH:mm'
    });

    const arrivalPicker = new DatePicker({
        element: '#arrival_datetime',
        time: true,
        hourFormat: 24,
        showSeconds: false,
        format: 'YYYY/MM/DD HH:mm'
    });
});
