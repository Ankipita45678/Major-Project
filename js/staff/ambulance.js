document.addEventListener('DOMContentLoaded', () => {
    fetchAmbulances();
    populateAvailableCars();

    const addForm = document.getElementById('add-ambulance-form');
    const dispatchForm = document.getElementById('dispatch-form');
    const carSelect = document.getElementById('dispatch_car_number');
    const vehicleInput = document.getElementById('dispatch_vehicle_number');

    addForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const vehicle_number = document.getElementById('vehicle_number').value.trim();
        const status = document.getElementById('status').value;

        if (!vehicle_number) return showNotification("Enter vehicle number", 'error');

        fetch('../../backend/Staff/ambulance_backend.php?action=add', {
            method: 'POST',
            body: new URLSearchParams({ vehicle_number, status })
        })
        .then(res => res.json())
        .then(res => {
            if (res.success) {
                addForm.reset();
                fetchAmbulances();
                populateAvailableCars();
                showNotification("Ambulance added successfully", 'success');
            } else {
                showNotification(res.message || "Failed to add ambulance", 'error');
            }
        });
    });

    dispatchForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const car_number = carSelect.value;
        const dispatch_address = document.getElementById('dispatch_address').value.trim();
        if (!car_number || !dispatch_address) return showNotification("Fill all fields", 'error');

        fetch(`../../backend/Staff/ambulance_backend.php?action=dispatch`, {
            method: 'POST',
            body: new URLSearchParams({ car_number, dispatch_address })
        })
        .then(res => res.json())
        .then(res => {
            if (res.success) {
                dispatchForm.reset();
                fetchAmbulances();
                populateAvailableCars();
                showNotification("Ambulance dispatched successfully", 'success');
            } else {
                showNotification(res.message || "Dispatch failed", 'error');
            }
        });
    });

    carSelect.addEventListener('change', () => {
        const car_number = carSelect.value;
        if (!car_number) {
            vehicleInput.value = '';
            return;
        }

        fetch(`../../backend/Staff/ambulance_backend.php?action=get_by_car&car_number=${car_number}`)
        .then(res => res.json())
        .then(res => {
            if (res.success && res.data) {
                vehicleInput.value = res.data.vehicle_number || '';
            } else {
                vehicleInput.value = '';
                showNotification(res.message || "Vehicle not found", 'error');
            }
        });
    });
});

function fetchAmbulances() {
    fetch('../../backend/Staff/ambulance_backend.php?action=fetch')
        .then(res => res.json())
        .then(res => {
            if (res.success && Array.isArray(res.data)) {
                renderAmbulanceTable(res.data);
            } else {
                document.getElementById('ambulance-list').innerHTML = '<p>Failed to fetch ambulances</p>';
            }
        });
}

function renderAmbulanceTable(data) {
    const container = document.getElementById('ambulance-list');
    if (!data || data.length === 0) {
        container.innerHTML = '<p>No ambulances found.</p>';
        return;
    }

    let html = `<table><thead>
        <tr>
            <th>Car No.</th>
            <th>Vehicle Number</th>
            <th>Status</th>
            <th>Dispatch Address</th>
            <th>Actions</th>
        </tr></thead><tbody>`;

    data.forEach(row => {
        html += `<tr>
            <td>${row.car_number}</td>
            <td><input type="text" value="${row.vehicle_number}" id="vnum-${row.ambulance_id}"></td>
            <td>
                <select id="status-${row.ambulance_id}">
                    <option value="available" ${row.status === 'available' ? 'selected' : ''}>Available</option>
                    <option value="dispatched" ${row.status === 'dispatched' ? 'selected' : ''} disabled>Dispatched</option>
                    <option value="under_maintenance" ${row.status === 'under_maintenance' ? 'selected' : ''}>Under Maintenance</option>
                </select>
            </td>
            <td>${row.status === 'dispatched' && row.dispatch_address ? row.dispatch_address : ''}</td>
            <td>
                <button onclick="updateAmbulance('${row.ambulance_id}', '${row.status}')">Update</button>
                <button onclick="deleteAmbulance('${row.ambulance_id}')">Delete</button>
            </td>
        </tr>`;
    });

    html += '</tbody></table>';
    container.innerHTML = html;
}

function updateAmbulance(id, currentStatus) {
    const vehicle_number = document.getElementById(`vnum-${id}`).value.trim();
    const status = document.getElementById(`status-${id}`).value;

    if (!vehicle_number) {
        showNotification("Vehicle number cannot be empty", 'error');
        return;
    }

    if (status === 'dispatched') {
        showNotification("Use the Dispatch section to dispatch an ambulance.", 'error');
        fetchAmbulances();
        return;
    }

    const clear_dispatch_address = currentStatus === 'dispatched' ? '1' : '0';

    fetch('../../backend/Staff/ambulance_backend.php?action=update', {
        method: 'POST',
        body: new URLSearchParams({ 
            ambulance_id: id, 
            vehicle_number, 
            status, 
            clear_dispatch_address 
        })
    })
    .then(res => res.json())
    .then(res => {
        if (res.success) {
            fetchAmbulances();
            populateAvailableCars();
            showNotification("Ambulance updated successfully", 'success');
        } else {
            showNotification(res.message || "Update failed", 'error');
        }
    });
}

function deleteAmbulance(id) {
    if (!window.confirm("Are you sure to delete this ambulance?")) return;

    fetch('../../backend/Staff/ambulance_backend.php?action=delete', {
        method: 'POST',
        body: new URLSearchParams({ ambulance_id: id })
    })
    .then(res => res.json())
    .then(res => {
        if (res.success) {
            fetchAmbulances();
            populateAvailableCars();
            showNotification("Ambulance deleted", 'success');
        } else {
            showNotification(res.message || "Delete failed", 'error');
        }
    });
}

function populateAvailableCars() {
    const carSelect = document.getElementById('dispatch_car_number');
    carSelect.innerHTML = `<option value="">Select Car Number</option>`;

    fetch('../../backend/Staff/ambulance_backend.php?action=get_available')
        .then(res => res.json())
        .then(res => {
            if (res.success && Array.isArray(res.data)) {
                res.data.forEach(num => {
                    carSelect.innerHTML += `<option value="${num}">${num}</option>`;
                });
            } else {
                showNotification(res.message || "Could not load available cars", 'error');
            }
        });
}

function showNotification(message, type = 'error') {
    const notification = document.getElementById('notification');
    notification.className = `show ${type}`;
    notification.textContent = message;

    setTimeout(() => {
        notification.classList.remove('show');
        setTimeout(() => {
            notification.style.display = 'none';
        }, 300);
    }, 3000);

    notification.style.display = 'block';
}
