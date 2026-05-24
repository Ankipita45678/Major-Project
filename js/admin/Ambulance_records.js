document.addEventListener('DOMContentLoaded', () => {
    fetch('../../backend/Admin/Ambulance_records_backend.php')
        .then(res => res.json())
        .then(res => {
            if (res.success && Array.isArray(res.data)) {
                renderToPredefinedSections(res.data);
                renderPieChart(res.data); // ✅ Added pie chart rendering here
            } else {
                showMessage('No records found');
            }
        })
        .catch(err => {
            console.error('Fetch error:', err);
            showMessage('Error loading data');
        });
});

function showMessage(msg) {
    const container = document.getElementById('records-container');
    container.innerHTML = `
        <p style="text-align:center; font-size: 1.1rem; padding: 40px 0; color: #6b7280;">${msg}</p>
    `;
}

function renderToPredefinedSections(data) {
    const mapping = {
        available: 'available-body',
        dispatched: 'dispatched-body',
        under_maintenance: 'maintenance-body'
    };

    // Clear all bodies first
    Object.values(mapping).forEach(id => {
        const tbody = document.getElementById(id);
        if (tbody) tbody.innerHTML = '';
    });

    data.forEach(row => {
        const sectionId = mapping[row.status];
        const tbody = document.getElementById(sectionId);
        if (!tbody) return;

        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>${row.ambulance_id}</td>
            <td>${row.car_number}</td>
            <td>${row.vehicle_number}</td>
            <td>${formatStatus(row.status)}</td>
            <td>${row.dispatch_address || '-'}</td>
            <td>${formatDateTime(row.created_at)}</td>
            <td>${formatDateTime(row.updated_at)}</td>
        `;
        tbody.appendChild(tr);
    });
}

function formatStatus(status) {
    return status
        .split('_')
        .map(word => word.charAt(0).toUpperCase() + word.slice(1))
        .join(' ');
}

function formatDateTime(dateString) {
    const date = new Date(dateString);
    const options = {
        hour: 'numeric',
        minute: 'numeric',
        second: 'numeric',
        hour12: true,
        year: 'numeric',
        month: 'short',
        day: 'numeric'
    };
    return date.toLocaleString(undefined, options);
}

function renderPieChart(data) {
    const statusCounts = {
        available: 0,
        dispatched: 0,
        under_maintenance: 0
    };

    data.forEach(item => {
        if (statusCounts[item.status] !== undefined) {
            statusCounts[item.status]++;
        }
    });

    const total = Object.values(statusCounts).reduce((a, b) => a + b, 0);

    const ctx = document.getElementById('ambulancePieChart').getContext('2d');

    new Chart(ctx, {
        type: 'pie',
        data: {
            labels: ['Available', 'Dispatched', 'Under Maintenance'],
            datasets: [{
                data: [
                    statusCounts.available,
                    statusCounts.dispatched,
                    statusCounts.under_maintenance
                ],
                backgroundColor: [
                    'rgba(16, 185, 129, 0.9)',   // darker green
                    'rgba(202, 138, 4, 0.9)',    // darker amber
                    'rgba(185, 28, 28, 0.9)'     // darker red
                ],
                borderColor: [
                    '#0f766e',   // green border
                    '#a16207',   // amber border
                    '#991b1b'    // red border
                ],
                borderWidth: 2,
                hoverOffset: 18,
                hoverBorderWidth: 4
            }]
        },
        options: {
            responsive: true,
            animation: {
                animateRotate: true,
                duration: 1000,
                easing: 'easeInOutQuart'
            },
            plugins: {
                title: {
                    display: true,
                    text: `Ambulance Status Distribution (Total: ${total})`,
                    font: {
                        size: 20,
                        weight: 'bold'
                    },
                    color: '#000000',
                    padding: {
                        top: 10,
                        bottom: 20
                    }
                },
                tooltip: {
                    callbacks: {
                        label: (ctx) => {
                            const value = ctx.parsed;
                            const percent = ((value / total) * 100).toFixed(1);
                            return `${ctx.label}: ${value} (${percent}%)`;
                        }
                    }
                },
                legend: {
                    position: 'bottom',
                    labels: {
                        font: {
                            size: 14
                        },
                        color: '#000000',
                        padding: 15,
                        boxWidth: 18
                    }
                }
            }
        }
    });
}


