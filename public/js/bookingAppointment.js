// Booking Appointment Page JavaScript
document.addEventListener('DOMContentLoaded', function() {
    // Initialize Flatpickr date picker
    flatpickr("#appointment_date", {
        minDate: "today",
        dateFormat: "Y-m-d",
        disableMobile: true
    });
}); 