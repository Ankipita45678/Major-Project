document.addEventListener("DOMContentLoaded", function () {
    const departmentSelect = document.getElementById("department");
    const doctorSelect = document.getElementById("doctor");
    const form = document.getElementById("medicalRecordForm");
    const messageDiv = document.getElementById("message");
    const patientIdInput = document.getElementById("patientId");
    const patientNameInput = document.getElementById("patientName");
    const submitBtn = form.querySelector("button[type='submit']");
  
    let validPatient = false;
  
    // Fetch departments on page load
    fetch("../../backend/Staff/medical_records_backend.php?action=get_departments")
      .then((response) => response.json())
      .then((departments) => {
        departments.forEach((dept) => {
          const option = document.createElement("option");
          option.value = dept.department_id;
          option.textContent = dept.name;
          departmentSelect.appendChild(option);
        });
      })
      .catch((error) => {
        console.error("Error loading departments:", error);
      });
  
    // Load doctors when department is selected
    departmentSelect.addEventListener("change", function () {
      const deptId = this.value;
      doctorSelect.innerHTML = '<option value="">Select Doctor</option>';
      doctorSelect.disabled = true;
  
      if (deptId) {
        fetch(`../../backend/Staff/medical_records_backend.php?action=get_doctors&department_id=${deptId}`)
          .then((response) => response.json())
          .then((doctors) => {
            doctors.forEach((doc) => {
              const option = document.createElement("option");
              option.value = doc.doctor_id;
              option.textContent = doc.name;
              doctorSelect.appendChild(option);
            });
            doctorSelect.disabled = false;
          })
          .catch((error) => {
            console.error("Error loading doctors:", error);
          });
      }
    });
  
    // Fetch patient name when ID changes
    patientIdInput.addEventListener("input", function () {
      const patientId = this.value.trim();
  
      if (!patientId) {
        patientNameInput.value = "";
        validPatient = false;
        updateSubmitState();
        return;
      }
  
      fetch(`../../backend/Staff/medical_records_backend.php?action=get_patient_name&patient_id=${patientId}`)
        .then((res) => res.json())
        .then((data) => {
          if (data.success) {
            patientNameInput.value = data.name;
            validPatient = true;
          } else {
            patientNameInput.value = "Not found";
            validPatient = false;
          }
          updateSubmitState();
        })
        .catch((err) => {
          console.error("Error fetching patient name:", err);
          patientNameInput.value = "Error";
          validPatient = false;
          updateSubmitState();
        });
    });
  
    // Enable/Disable submit button
    function updateSubmitState() {
      submitBtn.disabled = !validPatient;
    }
  
    // Form submit
    form.addEventListener("submit", function (e) {
      e.preventDefault();
  
      if (!validPatient) {
        showMessage("Invalid patient ID. Please check and try again.", "error");
        return;
      }
  
      const formData = new FormData(form);
  
      const file = formData.get("record_file");
      if (file && file.type !== "application/pdf") {
        showMessage("Only PDF files are allowed.", "error");
        return;
      }
  
      fetch("../../backend/Staff/medical_records_backend.php?action=submit_record", {
        method: "POST",
        body: formData,
      })
        .then((res) => res.json())
        .then((data) => {
          if (data.success) {
            showMessage("Record uploaded successfully.", "success");
            form.reset();
            doctorSelect.innerHTML = '<option value="">Select Doctor</option>';
            doctorSelect.disabled = true;
            patientNameInput.value = "";
            validPatient = false;
            updateSubmitState();
          } else {
            showMessage(data.message || "Error uploading record.", "error");
          }
        })
        .catch((err) => {
          console.error("Upload failed:", err);
          showMessage("An error occurred while uploading.", "error");
        });
    });
  
    function showMessage(msg, type) {
      messageDiv.textContent = msg;
      messageDiv.className = "message " + type;
      messageDiv.style.display = "block";
      setTimeout(() => {
        messageDiv.style.display = "none";
      }, 5000);
    }
  });
  