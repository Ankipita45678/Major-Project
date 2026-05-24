document.addEventListener('DOMContentLoaded', () => {
    loadInventory();
    loadRequests();

    const addBloodForm = document.getElementById('add-blood-form');
    addBloodForm.addEventListener('submit', async (e) => {
        e.preventDefault();

        const formData = new FormData(addBloodForm);
        formData.append('action', 'add_blood');

        const res = await fetch('../../backend/Admin/Blood_bank_records_backend.php', {
            method: 'POST',
            body: formData
        });

        const result = await res.json();
        if (result.success) {
            alert("Blood record added!");
            addBloodForm.reset();
            loadInventory();
        } else {
            showError(result.error);
        }
        
    });
});
function showError(message) {
    const popup = document.getElementById('error-popup');
    const msg = document.getElementById('error-message');
    msg.textContent = message;
    popup.classList.remove('hidden');
}

function closePopup() {
    document.getElementById('error-popup').classList.add('hidden');
}

// Load inventory data
async function loadInventory() {
    const res = await fetch('../../backend/Admin/Blood_bank_records_backend.php?action=get_inventory');
    const data = await res.json();

    const tbody = document.querySelector('#inventory-table tbody');
    tbody.innerHTML = '';
    data.forEach(item => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>${item.blood_id}</td>
            <td>${item.blood_group}</td>
            <td>${item.quantity}</td>
            <td>${item.expiration_date}</td>
            <td>${item.status}</td>
        `;
        tbody.appendChild(tr);
    });
}

// Load blood requests
async function loadRequests() {
    const res = await fetch('../../backend/Admin/Blood_bank_records_backend.php?action=get_requests');
    const data = await res.json();

    const tbody = document.querySelector('#requests-table tbody');
    tbody.innerHTML = '';

    data.forEach(req => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>${req.request_id}</td>
            <td>${req.patient_name}</td>
            <td>${req.blood_group}</td>
            <td>${req.quantity}</td>
            <td>${req.request_date}</td>
            <td>${req.status}</td>
            <td>${req.availability}</td>
            <td>
                <button onclick="handleAction(${req.request_id}, 'approved')"
                    ${(req.status === 'approved' || req.status === 'fulfilled' || req.availability === 'Not Available') ? 'disabled' : ''}>
                    Approve
                </button>
    
                <button onclick="handleAction(${req.request_id}, 'rejected')"
                    ${req.status === 'rejected' || req.status === 'fulfilled' ? 'disabled' : ''}>
                    Reject
                </button>
            </td>
        `;

        tbody.appendChild(tr);
    });
}

// Handle approve/reject
async function handleAction(requestId, status) {
    const formData = new FormData();
    formData.append('action', 'update_request');
    formData.append('request_id', requestId);
    formData.append('status', status);

    const res = await fetch('../../backend/Admin/Blood_bank_records_backend.php', {
        method: 'POST',
        body: formData
    });

    const result = await res.json();
    if (result.success) {
        alert(`Request ${status}`);
        loadInventory();
        loadRequests();
    } else {
        alert("Error occurred!");
    }
}
