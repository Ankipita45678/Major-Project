document.getElementById('fetchBtn').addEventListener('click', () => {
    const startDate = document.getElementById('startDate').value;
    const endDate = document.getElementById('endDate').value;
    const tableBody = document.querySelector('#appointmentsTable tbody');
    const loading = document.getElementById('loading');
    const message = document.getElementById('message');

    if (!startDate || !endDate) {
        alert('Please select both start and end dates.');
        return;
    }

    loading.style.display = 'block';
    tableBody.innerHTML = '';
    message.textContent = '';

    fetch('../../backend/Admin/appointments_booked_backend.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `start_date=${encodeURIComponent(startDate)}&end_date=${encodeURIComponent(endDate)}`
    })
    .then(response => response.json())
    .then(data => {
        loading.style.display = 'none';

        if (data.error) {
            message.textContent = data.error;
            return;
        }

        if (data.table.length === 0) {
            message.textContent = 'No appointments found.';
            return;
        }

        // Render table rows
        data.table.forEach(row => {
            const tr = document.createElement('tr');

            const statusClass = {
                booked: 'status-booked',
                completed: 'status-completed',
                cancelled: 'status-cancelled'
            }[row.status.toLowerCase()] || '';

            tr.className = statusClass;

            tr.innerHTML = `
                <td>${row.appointment_id}</td>
                <td>${row.patient_name}</td>
                <td>${row.doctor_name}</td>
                <td>${row.department_name}</td>
                <td>${row.slot_time}</td>
                <td>${row.slot_number}</td>
                <td>${row.type}</td>
                <td>${row.status}</td>
            `;
            tableBody.appendChild(tr);
        });

        // Render charts
        renderPieChart('chartType', ['Online', 'Physical'], [data.chart.type.online, data.chart.type.physical]);
        renderPieChart('chartStatus', ['Booked', 'Cancelled', 'Completed'], [data.chart.status.booked, data.chart.status.cancelled, data.chart.status.completed]);

        const deptLabels = data.chart.department.map(d => d.department_name);
        const deptCounts = data.chart.department.map(d => d.count);
        renderPieChart('chartDepartment', deptLabels, deptCounts);
    })
    .catch(err => {
        loading.style.display = 'none';
        message.textContent = 'Something went wrong.';
        console.error(err);
    });
});

let chartInstances = {};

function renderPieChart(canvasId, labels, data) {
    const canvas = document.getElementById(canvasId);
    const ctx = canvas.getContext('2d');

    if (chartInstances[canvasId]) {
        chartInstances[canvasId].destroy();
    }

    chartInstances[canvasId] = new Chart(ctx, {
        type: 'pie',
        data: {
            labels: labels,
            datasets: [{
                data: data,
                backgroundColor: [
                    '#009bf5', '#17c200', '#e21700', '#fac800', '#750d9e', '#ff7700', '#007c72'
                ]
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });

    const titleElement = document.getElementById(`title-${canvasId}`);
    if (titleElement) {
        titleElement.style.display = 'block';
    }
}
