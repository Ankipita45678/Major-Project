document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("patient-history-form");
    const fetchBtn = document.getElementById("fetch-patient");
    const patientIdInput = document.getElementById("patient_id");
    const nameInput = document.getElementById("patient_name");
    const phoneInput = document.getElementById("patient_phone");
    const departmentSelect = document.getElementById("department_select");
    const doctorSelect = document.getElementById("doctor_select");
    const doctorNameDisplay = document.getElementById("doctor_name_display");
    const doctorIdInput = document.getElementById("doctor_id");
    const tableBody = document.querySelector("#history-table tbody");
    const backendPath = "../../backend/Staff/patient_historybackend.php";

    // Load departments on page load
    fetch(`${backendPath}?action=get_departments`)
        .then(res => res.json())
        .then(departments => {
            departments.forEach(dep => {
                const option = document.createElement("option");
                option.value = dep.department_id;
                option.textContent = dep.department_name;
                departmentSelect.appendChild(option);
            });
        });

    // Load doctors when department changes
    departmentSelect.addEventListener("change", () => {
        const deptId = departmentSelect.value;
        doctorSelect.innerHTML = `<option value="">-- Select Doctor --</option>`;
        doctorSelect.disabled = true;
        doctorIdInput.value = "";
        doctorNameDisplay.value = "";

        if (!deptId) return;

        fetch(`${backendPath}?action=get_doctors_by_department&department_id=${deptId}`)
            .then(res => res.json())
            .then(doctors => {
                doctors.forEach(doc => {
                    const option = document.createElement("option");
                    option.value = JSON.stringify({ id: doc.doctor_id, name: `${doc.first_name} ${doc.last_name}` });
                    option.textContent = `${doc.first_name} ${doc.last_name}`;
                    doctorSelect.appendChild(option);
                });
                doctorSelect.disabled = false;
            });
    });

    // Populate hidden doctor ID and name when doctor is selected
    doctorSelect.addEventListener("change", () => {
        const selected = doctorSelect.value;
        if (!selected) return;

        try {
            const doctor = JSON.parse(selected);
            doctorIdInput.value = doctor.id;
            doctorNameDisplay.value = doctor.name;
        } catch (err) {
            console.error("Doctor JSON parse error:", err);
        }
    });

    // Fetch patient data
    fetchBtn.addEventListener("click", () => {
        const patientId = patientIdInput.value.trim();
        if (!patientId) return alert("Please enter a patient ID.");

        fetch(`${backendPath}?action=get_patient&patient_id=${patientId}`)
            .then(res => res.json())
            .then(data => {
                if (data.error) {
                    alert(data.error);
                    nameInput.value = "";
                    phoneInput.value = "";
                    tableBody.innerHTML = "";
                } else {
                    nameInput.value = `${data.first_name} ${data.last_name}`;
                    phoneInput.value = data.phone_number;
                    loadHistory(patientId);
                }
            })
            .catch(err => console.error("Fetch patient error:", err));
    });

    // Submit form to save record
    form.addEventListener("submit", (e) => {
        e.preventDefault();

        // Ensure doctor is selected
        if (!doctorIdInput.value) {
            return alert("Please select a doctor before saving.");
        }

        const formData = new FormData(form);

        fetch(`${backendPath}?action=save_history`, {
            method: "POST",
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            alert(data.message);
            form.reset();
            doctorSelect.innerHTML = `<option value="">-- Select Doctor --</option>`;
            doctorSelect.disabled = true;
            doctorNameDisplay.value = "";
            nameInput.value = "";
            phoneInput.value = "";
            loadHistory(patientIdInput.value);
            form.elements["history_id"].value = ""; // Force insert next time

        })
        .catch(err => console.error("Save error:", err));
    });

    // Load patient's previous history
    function loadHistory(patientId) {
        fetch(`${backendPath}?action=get_history&patient_id=${patientId}`)
            .then(res => res.json())
            .then(records => {
                tableBody.innerHTML = "";

                if (!Array.isArray(records) || records.length === 0) {
                    tableBody.innerHTML = "<tr><td colspan='8'>No history found</td></tr>";
                    return;
                }

                records.forEach(record => {
                    const tr = document.createElement("tr");
                    tr.innerHTML = `
                        <td>${record.history_id}</td>
                        <td>${record.doctor_id || ''}</td>
                        <td>${record.doctor_name || ''}</td>
                        <td>${record.disease || ''}</td>
                        <td>${record.admission_date || ''}</td>
                        <td>${record.discharge_date || ''}</td>
                        <td>${record.notes || ''}</td>
                        <td>
                            <button class="edit-btn" data-id="${record.history_id}">Edit</button>
                            <button class="delete-btn" data-id="${record.history_id}">Delete</button>
                        </td>
                    `;
                    tableBody.appendChild(tr);
                });

                attachActionButtons();
            })
            .catch(err => console.error("Load history error:", err));
    }

    // Attach edit/delete buttons
    function attachActionButtons() {
        document.querySelectorAll(".edit-btn").forEach(btn => {
            btn.addEventListener("click", () => {
                const id = btn.dataset.id;

                fetch(`${backendPath}?action=get_single_history&id=${id}`)
                    .then(res => res.json())
                    .then(data => {
                        for (let key in data) {
                            if (form.elements[key]) {
                                form.elements[key].value = data[key];
                            }
                        }
                    })
                    .catch(err => console.error("Edit fetch error:", err));
            });
        });

        document.querySelectorAll(".delete-btn").forEach(btn => {
            btn.addEventListener("click", () => {
                const id = btn.dataset.id;

                if (!confirm("Are you sure you want to delete this record?")) return;

                fetch(`${backendPath}?action=delete_history&id=${id}`)
                    .then(res => res.json())
                    .then(data => {
                        alert(data.message);
                        loadHistory(patientIdInput.value);
                    })
            });
        });
    }
});
