document.addEventListener("DOMContentLoaded", () => {
  const dateForm = document.getElementById("dateForm");
  const patientList = document.getElementById("patientList");
  const searchForm = document.getElementById("searchForm");
  const patientInput = document.getElementById("patient_id");

  // Patient info elements
  const patientInfoSection = document.getElementById("patientInfo");
  const photoImg = document.getElementById("photo");
  const nameSpan = document.getElementById("name");
  const phoneSpan = document.getElementById("phone");
  const dobSpan = document.getElementById("dob");
  const genderSpan = document.getElementById("gender");
  const addressSpan = document.getElementById("address");
  const bloodGroupSpan = document.getElementById("blood_group");

  // Medical reports section and tbody
  const reportsSection = document.getElementById("medicalReports");
  const reportsTableBody = document.getElementById("reportTableBody");

  // Last visit section and span
  const lastVisitedSection = document.getElementById("lastVisited");
  const lastVisitDateSpan = document.getElementById("lastVisitDate");

  // Utility: Hide all detail sections
  function hideSections() {
    patientInfoSection.classList.add("hidden");
    reportsSection.classList.add("hidden");
    lastVisitedSection.classList.add("hidden");
  }

  // Utility: Fill patient information into existing DOM
  function fillPatientInfo(patient) {
    photoImg.src = patient.profile_image ? `../../uploads/${patient.profile_image}` : "default.png";
    photoImg.alt = `${patient.first_name} ${patient.last_name}`;

    nameSpan.textContent = `${patient.first_name} ${patient.last_name}`;
    phoneSpan.textContent = patient.phone_number || "N/A";
    dobSpan.textContent = patient.dob || "N/A";
    genderSpan.textContent = patient.gender || "N/A";
    addressSpan.textContent = patient.address || "N/A";
    bloodGroupSpan.textContent = patient.blood_group || "N/A";

    patientInfoSection.classList.remove("hidden");
  }

  // Utility: Fill medical reports
  function fillMedicalReports(reports) {
    reportsTableBody.innerHTML = "";

    if (!reports || reports.length === 0) {
      reportsSection.classList.add("hidden");
      return;
    }

    reports.forEach((r) => {
      const tr = document.createElement("tr");

      const titleTd = document.createElement("td");
      titleTd.textContent = r.title;

      const dateTd = document.createElement("td");
      dateTd.textContent = r.uploaded_at;

      const actionsTd = document.createElement("td");
      actionsTd.innerHTML = `
        <a href="../../${r.file_path}" target="_blank"><button class="view-btn">View</button></a>
        <a href="../../${r.file_path}" download><button class="download-btn">Download</button></a>
      `;

      tr.appendChild(titleTd);
      tr.appendChild(dateTd);
      tr.appendChild(actionsTd);
      reportsTableBody.appendChild(tr);
    });

    reportsSection.classList.remove("hidden");
  }

  function fillLastVisit(appointments) {
    const visitTableBody = document.getElementById("visitTableBody");
    visitTableBody.innerHTML = "";
  
    if (!appointments || appointments.length === 0) {
      lastVisitedSection.classList.add("hidden");
      return;
    }
  
    appointments.forEach(app => {
      const tr = document.createElement("tr");
      const dateTd = document.createElement("td");
  
      const rawDate = app.appointment_date || "N/A";
  
      if (rawDate !== "N/A") {
        const dateObj = new Date(rawDate);
        const options = { year: "numeric", month: "long", day: "numeric" };
        const formattedDate = dateObj.toLocaleDateString("en-GB", options);
  
        const day = dateObj.getDate();
        const suffix = getDaySuffix(day);
  
        dateTd.textContent = `${rawDate} (${day}${suffix} ${formattedDate.split(' ')[1]} ${dateObj.getFullYear()})`;
      } else {
        dateTd.textContent = "N/A";
      }
  
      tr.appendChild(dateTd);
      visitTableBody.appendChild(tr);
    });
  
    lastVisitedSection.classList.remove("hidden");
  }
  
  // Helper to get ordinal suffix (1st, 2nd, 3rd, etc.)
  function getDaySuffix(day) {
    if (day >= 11 && day <= 13) return "th";
    switch (day % 10) {
      case 1: return "st";
      case 2: return "nd";
      case 3: return "rd";
      default: return "th";
    }
  }
  
  

  // ========== Form Submit to Get Patients by Date ==========
  dateForm.addEventListener("submit", async (e) => {
    e.preventDefault();
    const date = document.getElementById("appointment_date").value;
    if (!date) return alert("Please select a date.");

    hideSections();
    patientList.innerHTML = "<p>Loading...</p>";

    try {
      const res = await fetch(`../../backend/Doctor/patient_history_backend.php?date=${encodeURIComponent(date)}`);
      if (!res.ok) throw new Error("Network response failed");

      const data = await res.json();
      if (!data.patients || data.patients.length === 0) {
        patientList.innerHTML = "<p>No patients found for that date.</p>";
        return;
      }

      renderPatientCards(data.patients);
    } catch (err) {
      patientList.innerHTML = `<p style="color:red">Error loading patients.</p>`;
      console.error(err);
    }
  });

  // Render patient cards
  function renderPatientCards(patients) {
    patientList.innerHTML = "";
    patients.forEach((p) => {
      const div = document.createElement("div");
      div.className = "patient-card";
      div.innerHTML = `
        <img src="../../uploads/${p.profile_image || "default.png"}" alt="Patient Photo" />
        <h3>${p.first_name} ${p.last_name}</h3>
        <button class="load-patient-btn" data-patientid="${p.patient_id}">Click for details</button>
      `;
      patientList.appendChild(div);
    });
  }

  // When clicking a patient card
  patientList.addEventListener("click", (e) => {
    if (e.target.matches(".load-patient-btn")) {
      const patientId = e.target.getAttribute("data-patientid");
      if (patientId) {
        patientInput.value = patientId;
        searchForm.dispatchEvent(new Event("submit"));
      }
    }
  });

  // ========== Manual Search Form ==========
  searchForm.addEventListener("submit", async (e) => {
    e.preventDefault();
    const patientId = patientInput.value.trim();
    if (!patientId) return alert("Enter Patient ID.");

    hideSections();

    try {
      const res = await fetch("../../backend/Doctor/patient_history_backend.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: `patient_id=${encodeURIComponent(patientId)}`
      });

      if (!res.ok) throw new Error("Network error");

      const data = await res.json();

      if (!data.success) {
        alert(data.message || "Error fetching patient info.");
        return;
      }

      fillPatientInfo(data.patient);
      fillMedicalReports(data.reports);
      fillLastVisit(data.appointments);
    } catch (err) {
      console.error("Error fetching data", err);
      alert("Failed to load patient data.");
    }
  });

  // Initialize with sections hidden
  hideSections();
});
