document.addEventListener("DOMContentLoaded", () => {
    const searchInput = document.getElementById("searchInput");
    const tbody = document.querySelector("#billingTable tbody");
    let billingData = [];

    fetch("../../backend/Staff/billing_backent.php")
        .then(res => res.json())
        .then(data => {
            billingData = data.map(row => ({
                paymentId: row.payment_id || '-',
                patientName: `${row.patient_fname} ${row.patient_lname}`.trim(),
                doctorName: `${row.doctor_fname} ${row.doctor_lname}`.trim(),
                appointmentDate: row.appointment_date,
                time: row.slot_time,
                amountPaid: parseFloat(row.amount_paid),
                status: row.payment_status
            }));
            renderTable(billingData);
        })
        .catch(err => console.error("Error loading billing data:", err));

    function renderTable(data) {
        tbody.innerHTML = "";
        data.forEach(row => {
            const tr = document.createElement("tr");
            tr.innerHTML = `
                <td>${row.paymentId}</td>
                <td>${capitalize(row.patientName)}</td>
                <td>${row.doctorName}</td>
                <td>${row.appointmentDate}</td>
                <td>${row.time}</td>
                <td>₹${row.amountPaid.toFixed(2)}</td>
                <td>${row.status}</td>
            `;
            tbody.appendChild(tr);
        });
    }

    searchInput.addEventListener("input", () => {
        const query = searchInput.value.toLowerCase();
        const rows = tbody.querySelectorAll("tr");

        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            if (text.includes(query) && query !== "") {
                row.style.display = "";
                row.style.backgroundColor = "#ffffcc"; // highlight
            } else if (query === "") {
                row.style.display = "";
                row.style.backgroundColor = "";
            } else {
                row.style.display = "none";
            }
        });
    });

    const headers = document.querySelectorAll("th.sortable");
    let sortDirection = {};

    headers.forEach(th => {
        th.addEventListener("click", () => {
            const key = th.dataset.key;
            const isNumeric = ["amountPaid"].includes(key);
            const isDate = ["appointmentDate"].includes(key);
            const isTime = ["time"].includes(key);

            billingData.sort((a, b) => {
                let valA = a[key];
                let valB = b[key];

                if (isDate) {
                    valA = new Date(valA);
                    valB = new Date(valB);
                } else if (isTime) {
                    valA = parseTime(valA);
                    valB = parseTime(valB);
                }

                if (isNumeric || isDate || isTime) {
                    return sortDirection[key] ? valB - valA : valA - valB;
                } else {
                    return sortDirection[key]
                        ? valB.toString().localeCompare(valA)
                        : valA.toString().localeCompare(valB);
                }
            });

            sortDirection[key] = !sortDirection[key];
            renderTable(billingData);
        });
    });

    function capitalize(str) {
        return str.replace(/\b\w/g, c => c.toUpperCase());
    }

    function parseTime(timeStr) {
        const [time, modifier] = timeStr.split(" ");
        let [hours, minutes] = time.split(":").map(Number);
        if (modifier.toLowerCase() === "pm" && hours < 12) hours += 12;
        if (modifier.toLowerCase() === "am" && hours === 12) hours = 0;
        return new Date(0, 0, 0, hours, minutes);
    }
});
