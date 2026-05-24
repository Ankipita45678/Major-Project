document.addEventListener('DOMContentLoaded', () => {
    const departmentSelect = document.getElementById('department');
    const doctorSelect = document.getElementById('doctor');
    const slotDateInput = document.getElementById('slot_date');
    const startTimeSelect = document.getElementById('start_time');
    const endTimeSelect = document.getElementById('end_time');
    const slotCountDisplay = document.getElementById('slotCountDisplay');
    const slotForm = document.getElementById('slotForm');
    const slotOverview = document.getElementById('slotOverview');

    function showNotification(message, type = 'info') {
        const existing = document.querySelector('.notification');
        if (existing) existing.remove();

        const notif = document.createElement('div');
        notif.className = `notification ${type}`;
        notif.textContent = message;
        document.body.appendChild(notif);

        setTimeout(() => notif.remove(), 4000);
    }

    function populateTimeSelect(selectElement) {
        selectElement.innerHTML = '<option value="">Select Time</option>';
        for (let hour = 7; hour <= 19; hour++) {
            ["00", "30"].forEach(min => {
                if (hour === 19 && min === "30") return;
                const time = `${hour.toString().padStart(2, '0')}:${min}`;
                const option = document.createElement('option');
                option.value = time;
                option.textContent = time;
                selectElement.appendChild(option);
            });
        }
    }

    populateTimeSelect(startTimeSelect);
    populateTimeSelect(endTimeSelect);

    fetch('../../backend/Staff/set_appoin_backend.php?action=getDepartments')
        .then(res => res.json())
        .then(data => {
            data.forEach(dept => {
                const option = document.createElement('option');
                option.value = dept.department_id;
                option.textContent = dept.department_name;
                departmentSelect.appendChild(option);
            });
        });

    departmentSelect.addEventListener('change', () => {
        const deptId = departmentSelect.value;
        doctorSelect.innerHTML = '<option value="">Select Doctor</option>';
        if (deptId) {
            fetch(`../../backend/Staff/set_appoin_backend.php?action=getDoctors&department_id=${deptId}`)
                .then(res => res.json())
                .then(data => {
                    data.forEach(doc => {
                        const option = document.createElement('option');
                        option.value = doc.doctor_id;
                        option.textContent = `${doc.first_name} ${doc.last_name}`;
                        doctorSelect.appendChild(option);
                    });
                });
        }
    });

    const today = new Date();
    const maxDate = new Date();
    maxDate.setDate(today.getDate() + 6);
    slotDateInput.min = today.toISOString().split('T')[0];
    slotDateInput.max = maxDate.toISOString().split('T')[0];

    function updateSlotCount() {
        const start = startTimeSelect.value;
        const end = endTimeSelect.value;
        if (start && end) {
            const [sh, sm] = start.split(':').map(Number);
            const [eh, em] = end.split(':').map(Number);
            const startMinutes = sh * 60 + sm;
            const endMinutes = eh * 60 + em;
            const duration = endMinutes - startMinutes;

            if (duration <= 0 || duration % 30 !== 0) {
                slotCountDisplay.textContent = "Invalid time range!";
                return;
            }

            const totalSlots = duration / 30;
            slotCountDisplay.textContent = totalSlots > 6 ? "Max 6 slots allowed!" : `Total Slots: ${totalSlots}`;
        }
    }

    startTimeSelect.addEventListener('change', updateSlotCount);
    endTimeSelect.addEventListener('change', updateSlotCount);

    function resetButtons() {
        document.querySelectorAll('.edit-btn, .delete-btn').forEach(btn => btn.style.display = 'inline-block');
        document.querySelectorAll('.save-btn, .cancel-btn').forEach(btn => btn.style.display = 'none');
    }

    function fetchSlots(doctorId, date) {
        fetch(`../../backend/Staff/set_appoin_backend.php?action=getSlots&doctor_id=${doctorId}&slot_date=${date}`)
            .then(res => res.json())
            .then(data => {
                const tableBody = document.querySelector('#slotTable tbody');
                tableBody.innerHTML = '';
    
                if (data.length === 0) {
                    tableBody.innerHTML = '<tr><td colspan="4">No slots created yet.</td></tr>';
                    return;
                }
    
// Sort: parent slot first (slot_number === null), then the rest
data.sort((a, b) => {
    if (a.slot_number === null) return -1;
    if (b.slot_number === null) return 1;
    return a.slot_number - b.slot_number; // optional: sort child slots by number
});

                
                data.forEach(slot => {
                    const row = document.createElement('tr');
                    row.dataset.slotId = slot.slot_id;
                
                    const isParent = slot.slot_number === null;
                    if (isParent) row.classList.add('parent-slot');
                
                    const totalSlots = isParent ? slot.total_slots : '-';
                
                    row.innerHTML = `
                        <td>
                            ${isParent ? '📌 ' : ''}
                            ${slot.start_time.slice(0, 5)} - ${slot.end_time.slice(0, 5)}
                        </td>
                        <td>${slot.slot_number ?? '-'}</td>
                        <td>${!isParent ? (slot.is_booked == 1 ? '✔️' : '❌') : slot.is_booked}</td>
                        <td>${totalSlots}</td> <!-- ✅ New Total Slots column -->
                        <td>
                        ${!isParent ? `<button class="delete-btn" data-id="${slot.slot_id}">Delete</button>` : ''}
                        <button class="cancel-btn" data-id="${slot.slot_id}" style="display:none;">Cancel</button>
                    </td>
                    
                    
                    `;
                    tableBody.appendChild(row);
                });
                

// Danger// Danger// Danger/
                

        // Handle edit
                document.querySelectorAll('.edit-btn').forEach(btn => {
                    btn.addEventListener('click', () => {
                        const id = btn.dataset.id;
                        const row = btn.closest('tr');
    
                        fetch(`../../backend/Staff/set_appoin_backend.php?action=getSingleSlot&slot_id=${id}`)
                            .then(res => res.json())
                            .then(slot => {
                                startTimeSelect.value = slot.start_time;
                                endTimeSelect.value = slot.end_time;
                                slotDateInput.value = slot.slot_date;
                                departmentSelect.value = slot.department_id;
                                departmentSelect.dispatchEvent(new Event('change'));
    
                                setTimeout(() => {
                                    doctorSelect.value = slot.doctor_id;
                                }, 300);
    
                                slotForm.dataset.editing = slot.slot_id;
                                updateSlotCount();
    
                                // Show Save/Cancel in this row only
                                row.querySelector('.edit-btn').style.display = 'none';
                                row.querySelector('.delete-btn').style.display = 'none';
                                row.querySelector('.save-btn').style.display = 'inline-block';
                                row.querySelector('.cancel-btn').style.display = 'inline-block';
                            });
                    });
                });
    
                // Handle save
                document.querySelectorAll('.save-btn').forEach(btn => {
                    btn.addEventListener('click', () => {
                        const slot_id = btn.dataset.id;
    
                        const start = startTimeSelect.value;
                        const end = endTimeSelect.value;
                        const department_id = departmentSelect.value;
                        const doctor_id = doctorSelect.value;
                        const slot_date = slotDateInput.value;
    
                        const [sh, sm] = start.split(':').map(Number);
                        const [eh, em] = end.split(':').map(Number);
                        const duration = (eh * 60 + em) - (sh * 60 + sm);
    
                        if (duration <= 0 || duration % 30 !== 0) {
                            showNotification('Invalid time range. Must be 30-minute intervals.', 'error');
                            return;
                        }
    
                        const slots = duration / 30;
                        if (slots > 6) {
                            showNotification('You can create a maximum of 6 slots.', 'error');
                            return;
                        }
    
                        const formData = new FormData();
                        formData.append('action', 'updateSlot');
                        formData.append('slot_id', slot_id);
                        formData.append('start_time', start);
                        formData.append('end_time', end);
                        formData.append('department_id', department_id);
                        formData.append('doctor_id', doctor_id);
                        formData.append('slot_date', slot_date);
                        formData.append('slot_number', slots);
    
                        fetch('../../backend/Staff/set_appoin_backend.php', {
                            method: 'POST',
                            body: formData
                        })
                            .then(res => res.json())
                            .then(data => {
                                showNotification(data.message, data.success ? 'success' : 'error');
                                if (data.success) {
                                    slotForm.reset();
                                    slotForm.removeAttribute('data-editing');
                                    slotCountDisplay.textContent = 'Total Slots: 0';
                                    fetchSlots(doctor_id, slot_date);
                                }
                            });
                    });
                });
    
                // Handle cancel
                document.querySelectorAll('.cancel-btn').forEach(btn => {
                    btn.addEventListener('click', () => {
                        slotForm.reset();
                        slotForm.removeAttribute('data-editing');
                        slotCountDisplay.textContent = 'Total Slots: 0';
    
                        const row = btn.closest('tr');
                        row.querySelector('.edit-btn').style.display = 'inline-block';
                        row.querySelector('.delete-btn').style.display = 'inline-block';
                        row.querySelector('.save-btn').style.display = 'none';
                        row.querySelector('.cancel-btn').style.display = 'none';
                    });
                });
    
                // Handle delete (unchanged)
                document.querySelectorAll('.delete-btn').forEach(btn => {
                    btn.addEventListener('click', () => {
                        const id = btn.dataset.id;
                        if (confirm("Are you sure you want to delete this slot?")) {
                            fetch(`../../backend/Staff/set_appoin_backend.php`, {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/json' },
                                body: JSON.stringify({ action: 'deleteSlot', slot_id: id })
                            })
                                .then(res => res.json())
                                .then(data => {
                                    showNotification(data.message, data.success ? 'success' : 'error');
                                    if (data.success && doctorSelect.value && slotDateInput.value) {
                                        fetchSlots(doctorSelect.value, slotDateInput.value);
                                    }
                                });
                        }
                    });
                });
            });
    }
    

    doctorSelect.addEventListener('change', () => {
        if (doctorSelect.value && slotDateInput.value) {
            fetchSlots(doctorSelect.value, slotDateInput.value);
        }
    });

    slotDateInput.addEventListener('change', () => {
        if (doctorSelect.value && slotDateInput.value) {
            fetchSlots(doctorSelect.value, slotDateInput.value);
        }
    });

    slotForm.addEventListener('submit', e => {
        e.preventDefault();

        const formData = new FormData(slotForm);
        const start = formData.get('start_time');
        const end = formData.get('end_time');
        const [sh, sm] = start.split(':').map(Number);
        const [eh, em] = end.split(':').map(Number);
        const duration = (eh * 60 + em) - (sh * 60 + sm);

        if (duration <= 0 || duration % 30 !== 0) {
            showNotification('Invalid time range. Must be 30-minute intervals.', 'error');
            return;
        }

        const slots = duration / 30;
        if (slots > 6) {
            showNotification('You can create a maximum of 6 slots.', 'error');
            return;
        }

        formData.append('slot_number', slots);

        if (slotForm.dataset.editing) {
            formData.append('action', 'updateSlot');
            formData.append('slot_id', slotForm.dataset.editing);
        } else {
            formData.append('action', 'createSlot');
        }

        fetch('../../backend/Staff/set_appoin_backend.php', {
            method: 'POST',
            body: formData
        })
            .then(res => res.json())
            .then(data => {
                showNotification(data.message, data.success ? 'success' : 'error');
                if (data.success) {
                    slotForm.reset();
                    slotForm.removeAttribute('data-editing');
                    slotCountDisplay.textContent = 'Total Slots: 0';
                    resetButtons();
                    if (doctorSelect.value && slotDateInput.value) {
                        fetchSlots(doctorSelect.value, slotDateInput.value);
                    }
                }
            });
    });
});
