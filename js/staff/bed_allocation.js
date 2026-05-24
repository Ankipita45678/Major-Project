// bed_allocation.js
document.addEventListener("DOMContentLoaded", () => {
    const fetchBtn = document.getElementById("fetch-patient-btn");
    const assignBtn = document.getElementById("assign-bed-btn");
    const searchRecordBtn = document.getElementById("search-record-btn");

    // Fetch Patient Details
    fetchBtn.addEventListener("click", async () => {
        const patientId = document.getElementById("patient-id-input").value.trim();
        if (!patientId) return alert("Please enter a Patient ID");

        try {
            const res = await fetch(`../../backend/Staff/bed_allocation_backend.php?action=fetch_patient&patient_id=${patientId}`);
            const data = await res.json();

            if (data.success) {
                const p = data.patient;
                document.getElementById("patient-name").value = p.name;
                document.getElementById("patient-age").value = p.age;
                document.getElementById("patient-gender").value = p.gender;
                document.getElementById("admission-date").value = p.admission_date;
                document.getElementById("discharge-date").value = p.discharge_date;
                document.getElementById("patient-department").value = p.department_name || "N/A";
                document.getElementById("bed-assigned").value = p.bed_assigned || "No,Assign bed from below.";

            } else {
                alert("Patient not found");
            }
        } catch (err) {
            console.error("Fetch error:", err);
            alert("Error fetching patient details.");
        }
    });

    // Assign Bed
    assignBtn.addEventListener("click", async () => {
        const patientId = document.getElementById("patient-id-input").value.trim();
        const bedType = document.getElementById("bed-type").value;
        const floor = document.getElementById("floor").value;
        const bedNumber = document.getElementById("bed-number").value.trim();

        if (!patientId || !bedType || !floor || !bedNumber) {
            return alert("Please fill all fields before assigning a bed.");
        }

        const formData = new FormData();
        formData.append("action", "assign_bed");
        formData.append("patient_id", patientId);
        formData.append("bed_type", bedType);
        formData.append("floor", floor);
        formData.append("bed_number", bedNumber);

        try {
            const response = await fetch("../../backend/Staff/bed_allocation_backend.php", {
                method: "POST",
                body: formData,
            });
            const result = await response.json();

            document.getElementById("status-message").textContent = result.message || "Bed assignment completed.";

            // Refresh bed type availability after assignment
            refreshBedTypes();

        } catch (err) {
            console.error("Error during assignment:", err);
            document.getElementById("status-message").textContent = "Failed to assign bed.";
        }
    });

    // Search Full Record
    searchRecordBtn.addEventListener("click", async () => {
        const searchId = document.getElementById("record-search").value.trim();
        if (!searchId) return alert("Enter patient ID to search");

        try {
            const response = await fetch(`../../backend/Staff/bed_allocation_backend.php?action=full_record&patient_id=${searchId}`);
            const data = await response.json();

            const recordDiv = document.getElementById("patient-full-record");
            recordDiv.innerHTML = "";

            if (data.success) {
                const { patient_history, beds } = data.record;
                const infoBlock = document.createElement("div");

                infoBlock.innerHTML = `
                <div class="space-y-6">
                    <!-- Patient History Table -->
                    <div>
                        <h4 class="text-lg font-semibold mb-3">Patient History</h4>
                        <table class="min-w-full table-auto border border-gray-300 text-sm text-left">
                            <thead class="bg-gray-200">
                                <tr>
                                    <th class="p-2 border">Field</th>
                                    <th class="p-2 border">Value</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${Object.entries(patient_history).map(([key, value]) => `
                                    <tr>
                                        <td class="p-2 border capitalize">${key.replace(/_/g, ' ')}</td>
                                        <td class="p-2 border">${value || "-"}</td>
                                    </tr>`).join("")}
                            </tbody>
                        </table>
                    </div>

                    <!-- Bed Details Table -->
                    <div>
                        <h4 class="text-lg font-semibold mb-3">Bed Details</h4>
                        <table class="min-w-full table-auto border border-gray-300 text-sm text-left">
                            <thead class="bg-gray-200">
                                <tr>
                                    <th class="p-2 border">Field</th>
                                    <th class="p-2 border">Value</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${Object.entries(beds).map(([key, value]) => `
                                    <tr>
                                        <td class="p-2 border capitalize">${key.replace(/_/g, ' ')}</td>
                                        <td class="p-2 border">${value || "-"}</td>
                                    </tr>`).join("")}
                            </tbody>
                        </table>
                    </div>
                </div>
                `;

                recordDiv.appendChild(infoBlock);
            } else {
                recordDiv.textContent = "Record not found.";
            }
        } catch (err) {
            console.error("Error fetching record:", err);
            document.getElementById("patient-full-record").textContent = "Error loading record.";
        }
    });

    // Load or Reload Available Bed Types and Departments
    let departmentData = {};

    function refreshBedTypes() {
        fetch("../../backend/Staff/bed_allocation_backend.php?action=get_departments_and_beds")
            .then(res => res.json())
            .then(data => {
                const departmentSelect = document.getElementById("department");
                const bedTypeSelect = document.getElementById("bed-type");
                departmentSelect.innerHTML = "<option value=''>Select Department</option>";
                bedTypeSelect.innerHTML = "<option value=''>Select Bed Type</option>";
    
                departmentData = {}; // Clear previous
    
                data.departments.forEach(department => {
                    departmentData[department.department_name] = {
                        name: department.department_name,
                        bed_types: department.bed_types
                    };
    
                    const opt = document.createElement("option");
                    opt.value = department.department_name;
                    opt.textContent = department.department_name;
                    departmentSelect.appendChild(opt);
                });
            })
            .catch(err => {
                console.error("Error loading department and bed types:", err);
            });
    }
    

    // Initial load
    refreshBedTypes();


    document.getElementById("department").addEventListener("change", function () {
        const selectedDeptName = this.value;
        const bedTypeSelect = document.getElementById("bed-type");
        bedTypeSelect.innerHTML = "<option value=''>Select Bed Type</option>";
    
        if (selectedDeptName && departmentData[selectedDeptName]) {
            departmentData[selectedDeptName].bed_types.forEach(b => {
                const opt = document.createElement("option");
                opt.value = b.bed_type;
                opt.textContent = `${b.bed_type} - Available: ${b.available_beds}`;
                bedTypeSelect.appendChild(opt);
            });
        }
    });

        // Initial load
        refreshBedTypes();
});
