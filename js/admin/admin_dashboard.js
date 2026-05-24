document.addEventListener("DOMContentLoaded", () => {
    fetch("../../backend/Admin/admin_dashboard_backend.php")
        .then(response => response.json())
        .then(data => {
            renderDepartmentsTable(data.departments);
            renderDoctorBarGraph(data.doctorCounts);
            renderBedsChart(data.beds);
            renderAmbulancePieChart(data.ambulances);
            renderBloodBarChart(data.bloodGroups);
            renderBookingStatusChart(data.bookingStatuses);
        })
        .catch(err => console.error("Error loading dashboard data:", err));
});

const chartRefs = {}; // Store chart instances

const vividColors = [
    "#ff4757", "#1e90ff", "#ffa502", "#2ed573", "#9b59b6",
    "#00d2d3", "#eccc68", "#ff6b81", "#2f3542", "#f368e0"
];

function capitalize(label) {
    return label.charAt(0).toUpperCase() + label.slice(1).toLowerCase();
}

function destroyOldChart(id) {
    if (chartRefs[id]) {
        chartRefs[id].destroy();
        chartRefs[id] = null;
    }

    const oldCanvas = document.getElementById(id);
    if (!oldCanvas) return null;

    const parent = oldCanvas.parentNode;
    const newCanvas = document.createElement("canvas");
    newCanvas.id = id;
    parent.replaceChild(newCanvas, oldCanvas);

    return newCanvas.getContext("2d");
}

function renderDepartmentsTable(departments) {
    const tableBody = document.querySelector("#departmentsTable tbody");
    tableBody.innerHTML = "";
    departments.forEach(dept => {
        const row = `<tr><td>${dept.id}</td><td>${dept.name}</td></tr>`;
        tableBody.insertAdjacentHTML("beforeend", row);
    });
}

function renderDoctorBarGraph(doctorCounts) {
    const ctx = destroyOldChart("doctorCountChart");
    if (!ctx) return;

    const container = document.getElementById("doctorChartContainer");
    const barHeight = 40;
    const minHeight = 200;
    const maxHeight = 500;
    const height = Math.min(Math.max(doctorCounts.length * barHeight, minHeight), maxHeight);
    if (container) container.style.height = `${height}px`;

    chartRefs["doctorCountChart"] = new Chart(ctx, {
        type: "bar",
        data: {
            labels: doctorCounts.map(d => d.name),
            datasets: [{
                label: "Doctors Count",
                data: doctorCounts.map(d => d.doctor_count),
                backgroundColor: vividColors
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false,
                    labels: {
                        color: "white"
                    }
                }
            },
            scales: {
                x: {
                    ticks: {
                        color: "white"
                    }
                },
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1,
                        color: "white"
                    }
                }
            }
        }
    });
}

function renderBedsChart(beds) {
    const ctx = destroyOldChart("bedsChart");
    if (!ctx) return;

    chartRefs["bedsChart"] = new Chart(ctx, {
        type: "doughnut",
        data: {
            labels: ["Available Beds", "In Use Beds"],
            datasets: [{
                data: [beds.available, beds.total - beds.available],
                backgroundColor: [vividColors[3], vividColors[0]]
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: "bottom",
                    labels: {
                        color: "white"
                    }
                }
            },
            cutout: "50%"
        }
    });
}

function renderAmbulancePieChart(ambulances) {
    const labels = Object.keys(ambulances).map(capitalize);
    const dataValues = Object.values(ambulances);
    const ctx = destroyOldChart("ambulanceChart");
    if (!ctx) return;

    const explodeOffsets = dataValues.map(() => 20);

    chartRefs["ambulanceChart"] = new Chart(ctx, {
        type: "pie",
        data: {
            labels: labels,
            datasets: [{
                data: dataValues,
                backgroundColor: [vividColors[3], vividColors[2], vividColors[0]],
                offset: explodeOffsets
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: "bottom",
                    labels: {
                        color: "white"
                    }
                }
            }
        }
    });
}

function renderBloodBarChart(bloodGroups) {
    const filtered = bloodGroups.filter(bg => bg.quantity > 0);
    const ctx = destroyOldChart("bloodChart");
    if (!ctx) return;

    chartRefs["bloodChart"] = new Chart(ctx, {
        type: "bar",
        data: {
            labels: filtered.map(bg => bg.blood_group),
            datasets: [{
                label: "Quantity",
                data: filtered.map(bg => bg.quantity),
                backgroundColor: vividColors
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                x: {
                    ticks: {
                        color: "white"
                    }
                },
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0,
                        color: "white"
                    }
                }
            },
            layout: {
                padding: 0
            },
            plugins: {
                legend: {
                    display: false,
                    labels: {
                        color: "white"
                    }
                }
            }
        }
    });
}

function renderBookingStatusChart(statuses) {
    const labels = Object.keys(statuses).map(capitalize);
    const dataValues = Object.values(statuses);
    const ctx = destroyOldChart("bookingChart");
    if (!ctx) return;

    chartRefs["bookingChart"] = new Chart(ctx, {
        type: "pie",
        data: {
            labels: labels,
            datasets: [{
                data: dataValues,
                backgroundColor: [vividColors[1], vividColors[2], vividColors[3]]
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: "bottom",
                    labels: {
                        color: "white"
                    }
                }
            }
        }
    });
}
