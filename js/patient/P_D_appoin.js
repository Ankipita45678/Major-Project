document.addEventListener('DOMContentLoaded', () => {
    const departmentSelect = document.getElementById('department');
    const doctorSelect = document.getElementById('doctor');
    const dateInput = document.getElementById('appointment_date');
    const slotSelect = document.getElementById('slot_id');
    const slotNumberSelect = document.getElementById('slot_number');
    const slotTimeDisplay = document.getElementById('slot_time_display');
    const appointmentForm = document.getElementById('appointmentForm');
    const bookingStatus = document.getElementById('bookingStatus');
    const patientId = document.getElementById('patient_id')?.value;
    const typeSelect = document.getElementById('type');
    const patientName = "<?= $first_name ?>";
    const patientEmail = "<?= $email ?>";
    const patientContact = "<?= $contact ?>";
    const today = new Date();
    const maxDate = new Date();
    maxDate.setDate(today.getDate() + 6);
    
    const toDateString = (d) => d.toLocaleDateString('en-CA');  // Fix: local date string
    
    dateInput.min = toDateString(today);
    dateInput.max = toDateString(maxDate);
    
    let selectedDepartmentId = null;
    let selectedSlotStartTime = "";
    let subSlotIdMap = {};

    // Fetch departments when the page loads
    fetch('../../backend/Patient/P_D_appoin_backend.php?action=getDepartments')
        .then(res => res.json())
        .then(departments => {
            departments.forEach(dept => {
                const opt = document.createElement('option');
                opt.value = dept.department_id;
                opt.textContent = dept.department_name;
                departmentSelect.appendChild(opt);
            });
        });

    // Event listener for department change
    departmentSelect.addEventListener('change', () => {
        selectedDepartmentId = departmentSelect.value;
        doctorSelect.innerHTML = '<option value="">-- Choose Doctor --</option>';
        if (!selectedDepartmentId) return;

        fetch(`../../backend/Patient/P_D_appoin_backend.php?action=getDoctors&department_id=${selectedDepartmentId}`)
            .then(res => res.json())
            .then(doctors => {
                doctors.forEach(doc => {
                    const opt = document.createElement('option');
                    opt.value = doc.doctor_id;
                    opt.textContent = `${doc.first_name} ${doc.last_name}`;
                    doctorSelect.appendChild(opt);
                });
            });
    });

    // Event listener for doctor and date change
    [doctorSelect, dateInput].forEach(el => {
        el.addEventListener('change', () => {
            slotSelect.innerHTML = '<option value="">-- Choose Slot --</option>';
            slotNumberSelect.innerHTML = '<option value="">-- Choose --</option>';
            slotTimeDisplay.value = "";
            subSlotIdMap = {};

            if (!doctorSelect.value || !dateInput.value) return;

            fetch(`../../backend/Patient/P_D_appoin_backend.php?action=getParentSlots&doctor_id=${doctorSelect.value}&date=${dateInput.value}`)
                .then(res => res.json())
                .then(parentSlots => {
                    parentSlots.forEach(slot => {
                        const opt = document.createElement('option');
                        opt.value = slot.slot_id;
                        opt.textContent = `${slot.start_time} - ${slot.end_time}`;
                        opt.dataset.startTime = slot.start_time;
                        slotSelect.appendChild(opt);
                    });
                });
        });
    });

    // Event listener for slot selection
    slotSelect.addEventListener('change', () => {
        const slotId = slotSelect.value;
        selectedSlotStartTime = slotSelect.options[slotSelect.selectedIndex]?.dataset?.startTime || "";

        if (!slotId || !doctorSelect.value || !dateInput.value) return;

        slotNumberSelect.innerHTML = '<option value="">-- Choose --</option>';
        slotTimeDisplay.value = "";
        subSlotIdMap = {};

        fetch(`../../backend/Patient/P_D_appoin_backend.php?action=getSubSlots&parent_slot_id=${slotId}&doctor_id=${doctorSelect.value}&date=${dateInput.value}`)
            .then(res => res.json())
            .then(subslots => {
                subslots
                .sort((a, b) => a.slot_number - b.slot_number)  // ✅ Sort ascending by slot_number
                .forEach(subslot => {
                    const opt = document.createElement('option');
                    opt.value = subslot.slot_number;
                    opt.textContent = `Slot ${subslot.slot_number}`;
                    if (subslot.is_booked == 1) opt.disabled = true;
                    slotNumberSelect.appendChild(opt);
            
                    subSlotIdMap[subslot.slot_number] = subslot.slot_id;
                });
            
            });
    });

    // Event listener for slot number change
    slotNumberSelect.addEventListener('change', () => {
        const slotNumber = parseInt(slotNumberSelect.value);
        if (!selectedSlotStartTime || isNaN(slotNumber)) {
            slotTimeDisplay.value = "";
            return;
        }

        const [hour, min] = selectedSlotStartTime.split(":").map(Number);
        const base = new Date();
        base.setHours(hour, min, 0);

        const slotStart = new Date(base);
        slotStart.setMinutes(slotStart.getMinutes() + (slotNumber - 1) * 30);
        const slotEnd = new Date(slotStart);
        slotEnd.setMinutes(slotEnd.getMinutes() + 30);

        const fmt = d => `${d.getHours().toString().padStart(2, '0')}:${d.getMinutes().toString().padStart(2, '0')}`;
        slotTimeDisplay.value = `${fmt(slotStart)} - ${fmt(slotEnd)}`;
    });

    // Form submission event handler
    appointmentForm.addEventListener('submit', (e) => {
        e.preventDefault();
    
        const slotNumber = parseInt(slotNumberSelect.value);
        const subSlotId = subSlotIdMap[slotNumber];
    
        // Validate form data
        const formData = {
            patient_id: patientId,
            department_id: selectedDepartmentId,
            doctor_id: doctorSelect.value,
            appointment_date: dateInput.value,
            slot_id: subSlotId,
            slot_number: slotNumber,
            type: typeSelect.value
        };
    
        for (const [key, val] of Object.entries(formData)) {
            if (!val) {
                bookingStatus.innerHTML = `<p class="error">Missing: ${key}</p>`;
                return;
            }
        }
    

        // Initialize Razorpay payment
        const options = {
            key: "rzp_test_IzBKT6beSQGqNg",  // Your Razorpay key
            amount: "5000",  // Amount in paise (₹500)
            currency: "INR",
            name: "Medisphere Pvt Ltd",
            description: "Doctor Appointment Payment",
            handler: function(response) {
                formData.payment_id = response.razorpay_payment_id;
                formData.payment_status = 'paid'; // you can also verify on server if needed
                formData.amount_paid = options.amount / 100; // ✅ FIXED: Use correct variable

                bookAppointmentAfterPayment(formData);
            },
            theme: {
                color: "#3399cc"
            }
        };

        const rzp = new Razorpay(options);
        rzp.open();

    });

    // Function to book appointment after payment
    function bookAppointmentAfterPayment(formData) {
        fetch('../../backend/Patient/P_D_appoin_backend.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(formData)
        })
        .then(res => res.json())
        .then(data => {
            bookingStatus.innerHTML = `<p class="${data.success ? 'success' : 'error'}">${data.message}</p>`;
            
            if (data.success) {
                // Redirect to receipt page with appointment_id
                window.location.href = `recipt.php?appointment_id=${data.appointment_id}`;
            } else {
                // Optional: Show error message
                alert("Booking failed");
            }
        })
        .catch(err => {
            bookingStatus.innerHTML = `<p class="error">Booking failed: ${err}</p>`;
        });
    }


    // Function to load appointments
    function loadAppointments() {
        fetch(`../../backend/Patient/get_appointments.php?patient_id=${patientId}`)
            .then(res => res.json())
            .then(data => populateTables(data.upcoming || [], data.past || [], data.cancelled || []));
    }

    // Function to populate the tables with appointments
    function populateTables(upcoming, past, cancelled) {
        const upcomingTableBody = document.querySelector('#upcomingTable tbody');
        const pastTableBody = document.querySelector('#pastTable tbody');
        const cancelledTableBody = document.querySelector('#cancelledTable tbody');
    
        upcomingTableBody.innerHTML = '';
        pastTableBody.innerHTML = '';
        cancelledTableBody.innerHTML = '';
    
        const createRow = (row, includeActions = false, isUpcoming = false) => {
            const tr = document.createElement('tr');
            tr.dataset.id = row.appointment_id;
            tr.innerHTML = `
                <td>${row.appointment_id}</td>
                <td>${row.appointment_date}</td>
                <td>${row.slot_time}</td>
                <td>${row.doctor_name}</td>
                <td>${row.slot_number}</td>
                <td>${row.type}</td>
                <td>${row.status}</td>
                <td>
                    ${
                        isUpcoming && row.type.toLowerCase() === 'online'
                        ? `<a class="join-link" href="chat.php?room=${row.appointment_id + row.slot_id}" target="_blank">Join</a>`
                        : '-'
                    }
                </td>
                ${includeActions ? `
                <td>
                    <button class="cancel-btn" data-id="${row.appointment_id}" data-slot="${row.slot_id}">Cancel</button>
                </td>` : ''}
            `;
            return tr;
        };
        
    
        // Populate tables
// Populate tables
upcoming.forEach(row => {
    const tr = createRow(row, true, true);  // ✅ upcoming = true
    upcomingTableBody.appendChild(tr);
});

past.forEach(row => {
    const tr = createRow(row, false, false);
    pastTableBody.appendChild(tr);
});

cancelled.forEach(row => {
    const tr = createRow(row, false, false);
    cancelledTableBody.appendChild(tr);
});

    
        // Add event listeners to cancel and edit buttons
        document.querySelectorAll('.cancel-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const appointmentId = btn.dataset.id;
                const slotId = btn.dataset.slot;
                cancelAppointment(appointmentId, slotId);
            });
        });
    
        document.querySelectorAll('.edit-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const appointmentId = btn.dataset.id;
                editAppointment(appointmentId); // Placeholder for edit functionality
            });
        });
    }
    

// Function to cancel an appointment
function cancelAppointment(appointmentId, slotId) {
    if (!confirm("Are you sure you want to cancel this appointment?")) return;

    fetch('../../backend/Patient/get_appointments.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            action: 'cancel',
            appointment_id: appointmentId, // Only the specific appointment ID should be passed
            slot_id: slotId
        })
    })
    .then(res => res.json())
    .then(data => {
        alert(data.message);
        if (data.success) loadAppointments();
    })
    .catch(err => {
        alert("Error cancelling appointment: " + err);
    });
}


    // Load appointments when the page loads
    loadAppointments();
});
