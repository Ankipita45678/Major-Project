document.addEventListener("DOMContentLoaded", function () {
    loadDepartmentPieChart();       // Load pie chart on page load
    loadMinimalPatientsTable();
  });
  
  document.getElementById("patientSearchInput").addEventListener("input", function () {
    const filter = this.value.trim().toLowerCase();
    const rows = document.querySelectorAll("#minimalPatientsTable tbody tr");

    rows.forEach(row => {
        const patientId = row.cells[0].textContent.trim().toLowerCase();
        const fullName = row.cells[2].textContent.trim().toLowerCase();

        if (patientId.startsWith(filter) || fullName.startsWith(filter)) {
            row.style.display = "";
        } else {
            row.style.display = "none";
        }
    });
});






  // Pie Chart for Department-wise Patient Count
  function loadDepartmentPieChart() {
    fetch("../../backend/Admin/patients_admitted_backend.php?mode=department_pie")
      .then(res => res.json())
      .then(data => {
        const ctx = document.getElementById('pieChart').getContext('2d');
        new Chart(ctx, {
          type: 'pie',
          data: {
            labels: data.labels,
            datasets: [{
              data: data.counts,
              backgroundColor: [
                '#192664', '#b13b6c', '#197765', '#cc8500', '#4a035a',
                '#00807a', '#b21b38', '#350d5e', '#1a1833', '#c65c30',
                '#00c4fa', '#fc6b0a', '#c2006b', '#0026bc', '#5f7000',
                '#004338', '#450022', '#a02b00', '#003854', '#ffaa00',
              ]
              
              
          
            }]
          },
          options: {
            responsive: true,
            plugins: {
              legend: { position: 'top' },
              tooltip: {
                callbacks: {
                  label: function (tooltipItem) {
                    return tooltipItem.label + ': ' + tooltipItem.raw + ' patients';
                  }
                }
              }
            }
          }
        });
      });
  }
  function fetchPatientDetails() {
    const patientId = document.getElementById("patientIdInput").value;
    if (!patientId) return alert("Please enter a Patient ID");

    fetch(`../../backend/Admin/patients_admitted_backend.php?mode=fetch_patient&patient_id=${patientId}`)
        .then(res => res.json())
        .then(data => {
            const infoDiv = document.getElementById("patientInfo");

            if (data.error) {
                infoDiv.innerHTML = `<p>${data.error}</p>`;
            } else {
                const profileImgHtml = data.profile_image
                    ? `<img src="/major-project/uploads/${data.profile_image}" alt="Patient Photo" class="patient-photo">`
                    : `<div class="no-photo">No photo</div>`;

                const html = `
                    <div class="patient-card">
                        <div class="patient-details">
                            <table>
                                <tr><td><strong>Patient Name:</strong></td><td>${data.patient_name}</td></tr>
                                <tr><td><strong>Doctor Name:</strong></td><td>${data.doctor_name}</td></tr>
                                <tr><td><strong>Department:</strong></td><td>${data.department_name}</td></tr>
                                <tr><td><strong>Disease:</strong></td><td>${data.disease}</td></tr>
                                <tr><td><strong>Admission Date:</strong></td><td>${data.admission_date}</td></tr>
                                <tr><td><strong>Discharge Date:</strong></td><td>${data.discharge_date}</td></tr>
                                <tr><td><strong>Bed Type:</strong></td><td>${data.bed_type}</td></tr>
                                <tr><td><strong>Bed Number:</strong></td><td>${data.bed_number}</td></tr>
                            </table>
                        </div>
                        <div class="patient-photo-wrapper">
                            ${profileImgHtml}
                        </div>
                    </div>
                `;
                infoDiv.innerHTML = html;
            }
        });

}

function loadMinimalPatientsTable() {
  fetch("../../backend/Admin/patients_admitted_backend.php?mode=all_patients_minimal")
      .then(res => res.json())
      .then(data => {
          const tableBody = document.getElementById("minimalPatientsTableBody");
          tableBody.innerHTML = "";

          data.forEach(patient => {
              const row = document.createElement("tr");
              const profilePhoto = patient.profile_image
                  ? `<img src="/major-project/uploads/${patient.profile_image}" class="circular-photo">`
                  : `<div class="circular-photo no-image">N/A</div>`;

              row.innerHTML = `
                  <td>${patient.patient_id}</td>
                  <td>${patient.user_id}</td>
                  <td>${patient.full_name}</td>
                  <td>${patient.phone_number}</td>
                  <td>${patient.address || 'N/A'}</td>
                  <td>${patient.email}</td>
                  <td>${profilePhoto}</td>
                  <td>${patient.is_admitted}</td>
              `;
              tableBody.appendChild(row);
          });
      });
}
