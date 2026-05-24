document.addEventListener("DOMContentLoaded", function () {
    const recordsContainer = document.getElementById("records");
  
    fetch(`../../backend/Patient/prescription_backend.php?patient_id=${PATIENT_ID}`)
      .then((res) => res.json())
      .then((data) => {
        if (data.success) {
          renderRecords(data.records);
        } else {
          recordsContainer.innerHTML = "<p>No records found.</p>";
        }
      })
      .catch((err) => {
        console.error("Error fetching records:", err);
        recordsContainer.innerHTML = "<p>Error loading records.</p>";
      });
  

      function getBadgeClass(type) {
        switch (type) {
          case "Prescription":
            return "badge-prescription";
          case "Report":
            return "badge-report";
          case "Test Result":
            return "badge-test";
          case "Discharge Summary":
            return "badge-discharge";
          case "Imaging Scan":
            return "badge-scan";
          case "Other":
          default:
            return "badge-other";
        }
      }
      
    function renderRecords(records) {
      recordsContainer.innerHTML = "";
      records.forEach((record, index) => {
        const card = document.createElement("div");
        card.className = "record-card";
  
        const date = new Date(record.date_issued);
        const formattedDate = date.toLocaleDateString("en-GB", {
          year: "numeric",
          month: "long",
          day: "numeric"
        });
  
        card.innerHTML = `
          <div class="record-header">
            <div class="record-title">#${record.record_id} — ${record.title}</div>
            <div class="record-type ${getBadgeClass(record.record_type)}">${record.record_type}</div>
          </div>
          <div class="record-info">
            <div class="doctor-profile">
              <img src="${record.doctor_image}" alt="Doctor Image" class="doctor-img">
              <div>
                <p><strong>Dr. ${record.doctor_name}</strong></p>
                <p class="department">${record.department_name}</p>
              </div>
            </div>
            <div class="record-meta">
              <p><strong>Date Issued:</strong> ${formattedDate}</p>
              <a href="../../${record.file_path}" class="download-btn" download>Download PDF</a>
            </div>
          </div>
        `;
        recordsContainer.appendChild(card);
      });
    }
  });
  