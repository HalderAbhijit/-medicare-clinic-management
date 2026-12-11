
import './bootstrap';
import '../css/app.css';

import 'bootstrap/dist/css/bootstrap.min.css';
import 'bootstrap-icons/font/bootstrap-icons.css';

import * as bootstrap from 'bootstrap';

window.bootstrap = bootstrap;

console.log('MediCare frontend initialized');


/* =========================================
   MEDICARE APPOINTMENT FORM
   SERVICE-BASED DOCTOR FILTERING
========================================= */

document.addEventListener('DOMContentLoaded', function () {

    const serviceSelect = document.getElementById('service_id');
    const doctorSelect = document.getElementById('doctor_id');
    const dateInput = document.getElementById('appointment_date');
    const timeSelect = document.getElementById('appointment_time');
    const availabilityMessage = document.getElementById('availability-message');

    if (!serviceSelect || !doctorSelect) return;

    // Save original doctor options.
    const originalDoctorOptions = Array.from(doctorSelect.options)
        .slice(1)
        .map(option => ({
            value: option.value,
            text: option.textContent,
            services: (option.dataset.services || '')
                .split(',')
                .filter(Boolean)
        }));

    function resetAvailability(message = 'Select a doctor and date to check availability.') {

        if (dateInput) {
            dateInput.value = '';
        }

        if (timeSelect) {
            timeSelect.innerHTML =
                '<option value="">Select a doctor and date first</option>';
            timeSelect.disabled = true;
        }

        if (availabilityMessage) {
            availabilityMessage.textContent = message;
        }
    }

    // Filter doctors when service changes.
    serviceSelect.addEventListener('change', function () {

        const selectedService = this.value;

        doctorSelect.innerHTML = '';

        const placeholder = document.createElement('option');
        placeholder.value = '';

        if (!selectedService) {

            placeholder.textContent = 'Select a service first';
            doctorSelect.appendChild(placeholder);
            doctorSelect.disabled = true;

        } else {

            placeholder.textContent = 'Select a doctor';
            doctorSelect.appendChild(placeholder);

            const matchingDoctors = originalDoctorOptions.filter(doctor =>
                doctor.services.includes(selectedService)
            );

            matchingDoctors.forEach(doctor => {

                const option = document.createElement('option');

                option.value = doctor.value;
                option.textContent = doctor.text;

                doctorSelect.appendChild(option);

            });

            doctorSelect.disabled = matchingDoctors.length === 0;

            if (matchingDoctors.length === 0) {
                placeholder.textContent =
                    'No doctors available for this service';
            }
        }

        resetAvailability();
    });


    /* =========================================
       APPOINTMENT SLOT AVAILABILITY
    ========================================= */

    async function loadAvailableSlots() {

        const serviceId = serviceSelect.value;
        const doctorId = doctorSelect.value;
        const date = dateInput.value;

        timeSelect.innerHTML =
            '<option value="">Loading available slots...</option>';

        timeSelect.disabled = true;

        if (!serviceId || !doctorId || !date) {

            timeSelect.innerHTML =
                '<option value="">Select a doctor and date first</option>';

            availabilityMessage.textContent =
                'Select a service, doctor and date to check availability.';

            return;
        }

        availabilityMessage.textContent =
            'Checking appointment availability...';

        try {

            // Parameter names must match backend validation.
            const params = new URLSearchParams({
                service_id: serviceId,
                doctor_id: doctorId,
                appointment_date: date
            });

            const response = await fetch(
                `/appointments/available-slots?${params.toString()}`,
                {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                }
            );

            const data = await response.json();

            if (!response.ok) {

                const validationErrors = data.errors
                    ? Object.values(data.errors).flat().join(' ')
                    : '';

                throw new Error(
                    validationErrors ||
                    data.message ||
                    'Unable to load appointment slots.'
                );
            }

            timeSelect.innerHTML = '';

            const placeholder = document.createElement('option');
            placeholder.value = '';
            placeholder.textContent = 'Select an appointment time';

            timeSelect.appendChild(placeholder);

            if (data.slots && data.slots.length > 0) {

                data.slots.forEach(slot => {

                    const option = document.createElement('option');

                    option.value = slot.value;
                    option.textContent = slot.label;

                    timeSelect.appendChild(option);

                });

                timeSelect.disabled = false;

                availabilityMessage.textContent =
                    `${data.slots.length} appointment slots available.`;

            } else {

                placeholder.textContent = 'No available slots';

                availabilityMessage.textContent =
                    data.message || 'No appointment slots are available.';

            }

        } catch (error) {

            console.error('Appointment availability error:', error);

            timeSelect.innerHTML =
                '<option value="">Unable to load slots</option>';

            availabilityMessage.textContent =
                error.message ||
                'Something went wrong. Please try again.';

        }
    }

    // Reset and reload when doctor changes.
    doctorSelect.addEventListener('change', function () {

        if (timeSelect) {
            timeSelect.innerHTML =
                '<option value="">Select a date first</option>';
            timeSelect.disabled = true;
        }

        if (availabilityMessage) {
            availabilityMessage.textContent =
                'Select a date to check availability.';
        }
    });

    // Load slots when date changes.
    doctorSelect.addEventListener('change', loadAvailableSlots);
    dateInput.addEventListener('change', loadAvailableSlots);

});


/* =========================================
   ADMIN SIDEBAR MOBILE TOGGLE
========================================= */

document.addEventListener('DOMContentLoaded', function () {

    const toggle = document.getElementById('adminMenuToggle');
    const sidebar = document.getElementById('adminSidebar');

    if (toggle && sidebar) {

        toggle.addEventListener('click', function () {
            sidebar.classList.toggle('show');
        });

    }

});


/* =========================================
   DOCTOR PROFILE PHOTO PREVIEW
========================================= */

document.addEventListener('DOMContentLoaded', function () {

    const input = document.getElementById('doctorPhoto');
    const preview = document.getElementById('doctorPhotoPreview');

    if (!input || !preview) return;

    input.addEventListener('change', function () {

        const file = this.files[0];

        if (!file) return;

        if (!file.type.startsWith('image/')) {

            alert('Please select an image file.');
            this.value = '';

            return;
        }

        const reader = new FileReader();

        reader.onload = function (event) {

            preview.innerHTML = '';

            const img = document.createElement('img');
            img.src = event.target.result;

            preview.appendChild(img);

        };

        reader.readAsDataURL(file);

    });

});


/* =========================================
   SERVICE IMAGE PREVIEW
========================================= */

document.addEventListener('DOMContentLoaded', function () {

    const imageInput = document.getElementById('serviceImage');
    const imagePreview = document.getElementById('serviceImagePreview');

    if (!imageInput || !imagePreview) return;

    imageInput.addEventListener('change', function () {

        const file = this.files[0];

        if (file) {

            imagePreview.src = URL.createObjectURL(file);
            imagePreview.style.display = 'block';

        } else {

            imagePreview.src = '';
            imagePreview.style.display = 'none';

        }

    });

});
