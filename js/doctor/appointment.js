document.addEventListener("DOMContentLoaded", function () {
    const dateInput = document.getElementById("appointment-date");
    const tableBody = document.querySelector("#appointments-table tbody");
    const doctorIdInput = document.getElementById("doctor-id");

    const doctorId = doctorIdInput ? parseInt(doctorIdInput.value, 10) : null;


    
    if (!doctorId || isNaN(doctorId)) {
        console.error("Invalid or missing doctor ID.");
        tableBody.innerHTML = "<tr><td colspan='8'>Doctor ID not found</td></tr>";
        return;
    }

    dateInput.addEventListener("change", function () {
        const selectedDate = dateInput.value;
        if (selectedDate) {
            fetchAppointments(doctorId, selectedDate);
        }
    });

    async function fetchAppointments(doctorId, date) {
        try {
            const response = await fetch('../../backend/Doctor/appointment_backend.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ doctor_id: doctorId, date: date }),
            });

            const data = await response.json();
            console.log("API Response:", data);

            if (data.status && Array.isArray(data.appointments)) {
                populateAppointments(data.appointments);
            } else {
                tableBody.innerHTML = "<tr><td colspan='8'>No appointments found</td></tr>";
            }
        } catch (error) {
            console.error("Error fetching appointments:", error);
            tableBody.innerHTML = "<tr><td colspan='8'>Error fetching data</td></tr>";
        }
    }


    function formatTimeTo12HourFormat(time) {
        const date = new Date(`1970-01-01T${time}Z`);
        let hours = date.getHours();
        let minutes = date.getMinutes();
        const ampm = hours >= 12 ? 'PM' : 'AM';
    
        // Convert to 12-hour format
        hours = hours % 12;
        hours = hours ? hours : 12;  // '0' becomes '12'
        minutes = minutes < 10 ? '0' + minutes : minutes;
    
        return `${hours}:${minutes} ${ampm}`;
    }
    


    function populateAppointments(appointments) {
        tableBody.innerHTML = '';
    
        if (appointments.length === 0) {
            tableBody.innerHTML = "<tr><td colspan='8'>No appointments available</td></tr>";
            return;
        }
    
        appointments.forEach(appointment => {
            // Initialize roomId variable
            let roomId = '-';  // Default value for Room ID
            
            // Check if the appointment type is 'online'
            if (appointment.type === 'Online') {
                // Calculate roomId only if the type is 'online'
                roomId = appointment.appointment_id + appointment.slot_id;
                console.log("Generated Room ID:", roomId);  // Log the generated Room ID
            }
    

            const formattedSlotTime = formatTimeTo12HourFormat(appointment.slot_time);
            const row = document.createElement('tr');
            
            row.innerHTML = `
              <td data-label="Appointment ID">${appointment.appointment_id}</td>
              <td data-label="Appointment Date">${appointment.appointment_date}</td>
              <td data-label="Slot ID">${appointment.slot_id}</td>
              <td data-label="Slot Number">${appointment.slot_number}</td>
              <td data-label="Slot Time">${formattedSlotTime}</td>
              <td data-label="Type">${appointment.type}</td>
              <td data-label="Room ID" class="room-id">
                ${appointment.type.toLowerCase() === 'online'
                    ? `<button class="join-button" onclick="window.location.href='/major-project/html/Doctor/Econsult.php?room=${roomId}'">Join</button>`
                    : '-'}
                </td>

              <td data-label="Patient Name">${appointment.patient_name}</td>
              <td data-label="Patient Photo">
                  <img src="/major-project/uploads/${appointment.profile_photo || 'default.jpg'}" 
                      alt="${appointment.patient_name}" class="profile-photo" />
              </td>
              <td data-label="Status">
                  <select class="status-dropdown" 
                          data-appointment-id="${appointment.appointment_id}" 
                          data-slot-id="${appointment.slot_id}">
                      <option value="Booked" ${appointment.status === 'Booked' ? 'selected' : ''}>Booked</option>
                      <option value="Completed" ${appointment.status === 'Completed' ? 'selected' : ''}>Completed</option>
                      <option value="Cancelled" ${appointment.status === 'Cancelled' ? 'selected' : ''}>Cancelled</option>
                  </select>
              </td>
            `;
            
            tableBody.appendChild(row);
            
        });
    
        attachStatusChangeListeners();
    }
    
        
    function attachStatusChangeListeners() {
        const statusDropdowns = document.querySelectorAll('.status-dropdown');
        statusDropdowns.forEach(select => {
            select.addEventListener('change', function () {
                const appointmentId = this.getAttribute('data-appointment-id');
                const slotId = this.getAttribute('data-slot-id');
                const newStatus = this.value;
                updateAppointmentStatus(appointmentId, slotId, newStatus);
            });
        });
    }

    async function updateAppointmentStatus(appointmentId, slotId, newStatus) {
        try {
            const response = await fetch('../../backend/Doctor/appointment_backend.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    appointment_id: appointmentId,
                    slot_id: slotId,
                    status: newStatus,
                }),
            });
    
            const data = await response.json();
    
            if (data.status) {
                console.log("Status updated successfully");
                await fetchAppointments(doctorId, dateInput.value); // ✅ refresh UI
            } else {
                console.error("Failed to update status:", data.message);
            }
        } catch (error) {
            console.error("Error updating status:", error);
        }
    }
    
    
});


