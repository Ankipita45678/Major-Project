// Blood Request Form and Button
const requestForm = document.getElementById("bloodRequestForm");
const requestSubmitBtn = requestForm.querySelector("button[type='submit']");
const patientIdInput = requestForm.querySelector("input[name='patient_id']");
const patientNameDisplay = document.getElementById("patientNameDisplay");
const statusSelect = requestForm.querySelector("select[name='status']");

let requestEditMode = false;
let requestEditId = null;

// Handle patient ID input to fetch name
patientIdInput.addEventListener("input", () => {
  const pid = patientIdInput.value.trim();
  if (pid === "") {
    patientNameDisplay.textContent = "";
    return;
  }

  fetch(`../../backend/Staff/blood_inventory_backend.php?check_patient=${pid}`)
    .then(res => res.json())
    .then(data => {
      if (data.exists) {
        patientNameDisplay.textContent = `Name: ${data.full_name}`;
        patientNameDisplay.style.color = "#006600";
      } else {
        patientNameDisplay.textContent = "Invalid patient ID";
        patientNameDisplay.style.color = "#cc0000";
      }
    });
});

// Form submission (Create/Update)
requestForm.addEventListener("submit", function (e) {
  e.preventDefault();

  const formData = new FormData(requestForm);

  if (!requestEditMode) {
    // Force pending status on create
    formData.set("status", "pending");
  }

  formData.append("request_mode", requestEditMode ? "update" : "create");
  if (requestEditMode) formData.append("request_id", requestEditId);

  fetch("../../backend/Staff/blood_inventory_backend.php", {
    method: "POST",
    body: formData,
  })
    .then(res => res.json())
    .then(data => {
      showNotification(data.message);
      fetchRequests();
      requestForm.reset();
      patientNameDisplay.textContent = "";
      requestSubmitBtn.textContent = "Submit Blood Request";
      requestEditMode = false;
      requestEditId = null;
      statusSelect.disabled = true; // Keep it disabled unless it's editable
    });
});


// Fetch all blood requests
function fetchRequests() {
  fetch("../../backend/Staff/blood_inventory_backend.php?request_mode=fetch")
    .then(res => res.json())
    .then(data => {
      let html = `<table>
        <tr><th>Request ID</th><th>Patient ID</th><th>Group</th><th>Qty</th><th>Status</th><th>Actions</th></tr>`;
      data.forEach(row => {
        html += `<tr>
          <td>${row.request_id}</td>
          <td>${row.patient_id}</td>
          <td>${row.blood_group}</td>
          <td>${row.quantity}</td>
          <td>${row.status}</td>
          <td>
            <button onclick="editRequest('${row.request_id}', '${row.patient_id}', '${row.blood_group}', ${row.quantity}, '${row.status}')">Edit</button>
            <button onclick="deleteRequest('${row.request_id}')">Delete</button>
          </td>
        </tr>`;
      });
      html += `</table>`;
      document.getElementById("bloodRequestsTable").innerHTML = html;
    });
}

// Delete blood request
function deleteRequest(request_id) {
  if (confirm("Delete this blood request?")) {
    fetch("../../backend/Staff/blood_inventory_backend.php", {
      method: "POST",
      headers: { "Content-Type": "application/x-www-form-urlencoded" },
      body: `request_mode=delete&request_id=${request_id}`,
    })
      .then(res => res.json())
      .then(data => {
        showNotification(data.message);
        fetchRequests();
      });
  }
}

// Edit blood request
function editRequest(request_id, patient_id, blood_group, quantity, status) {
  requestForm.querySelector("input[name='patient_id']").value = patient_id;
  requestForm.querySelector("select[name='blood_group']").value = blood_group;

  requestForm.querySelector("input[name='quantity']").value = quantity;
  statusSelect.value = status;

  // Restrict status change rules
  if (status === "approved") {
    statusSelect.disabled = false;
    Array.from(statusSelect.options).forEach(opt => {
      opt.disabled = opt.value !== "approved" && opt.value !== "fulfilled";
    });
  } else {
    statusSelect.disabled = true;
  }

  requestEditMode = true;
  requestEditId = request_id;
  requestSubmitBtn.textContent = "Update Blood Request";

  patientIdInput.dispatchEvent(new Event("input"));
}


// Notification
function showNotification(message, duration = 3000) {
  const notification = document.getElementById("notification");
  notification.textContent = message;
  notification.classList.remove("hidden");

  setTimeout(() => {
    notification.classList.add("hidden");
  }, duration);
}

// Load all requests
fetchRequests();
