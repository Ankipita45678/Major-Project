document.addEventListener("DOMContentLoaded", function () {
  const deptSelect = document.getElementById("department-select");
  const bedTypeInput = document.getElementById("bed-type");
  const totalBedsInput = document.getElementById("total-beds");
  const availableBedsInput = document.getElementById("available-beds");
  const bedForm = document.getElementById("bed-form");
  const bedTableBody = document.getElementById("bed-records-body");
  const bedRecordsSection = document.getElementById("bed-records-section");
  const notificationBar = document.getElementById("notification-bar");

  let editing = false;

  // Function to show a message in the notification bar
  function showMessage(msg, duration = 3000) {
    if (!msg || typeof msg !== "string") return;
    notificationBar.textContent = msg;
    notificationBar.style.display = "block";
    setTimeout(() => {
      notificationBar.style.display = "none";
    }, duration);
  }

  // Function to load departments for the dropdown
  function loadDepartments() {
    fetch("../../backend/Admin/bed_management_backend.php?action=get_departments")
      .then(res => res.json())
      .then(departments => {
        deptSelect.innerHTML = '<option value="">--Select Department--</option>';
        departments.forEach(dept => {
          const option = document.createElement("option");
          option.value = dept.department_id;
          option.textContent = dept.department_name;
          deptSelect.appendChild(option);
        });
      })
      .catch(err => showMessage("Error loading departments."));
  }

  // Function to load filtered bed records based on department and bed type
  function loadFilteredBedRecord() {
    const deptId = deptSelect.value.trim();
    const bedType = bedTypeInput.value.trim();

    if (!deptId || !bedType) {
      bedRecordsSection.style.display = "none";
      return;
    }

    fetch(`../../backend/Admin/bed_management_backend.php?action=get_filtered_record&department_id=${deptId}&bed_type=${encodeURIComponent(bedType)}`)
      .then(res => res.json())
      .then(records => {
        bedTableBody.innerHTML = "";

        if (!records || records.length === 0) {
          bedRecordsSection.style.display = "none";
          return;
        }

        bedRecordsSection.style.display = "block";

        records.forEach(record => {
          const row = document.createElement("tr");
          row.innerHTML = `
            <td>${record.department_id}</td>
            <td>${record.bed_type}</td>
            <td>${record.total_beds}</td>
            <td>${record.available_beds}</td>
            <td>
              <button class="edit-btn">Edit</button>
              <button class="save-btn" style="display:none;">Save</button>
              <button class="delete-btn">Delete</button>
            </td>
          `;
          bedTableBody.appendChild(row);

          const editBtn = row.querySelector(".edit-btn");
          const saveBtn = row.querySelector(".save-btn");
          const deleteBtn = row.querySelector(".delete-btn");

          // Edit button click event
          editBtn.addEventListener("click", () => {
            deptSelect.value = record.department_id;
            bedTypeInput.value = record.bed_type;
            totalBedsInput.value = record.total_beds;
            availableBedsInput.value = record.available_beds;
            editing = true;

            document.querySelectorAll(".save-btn").forEach(btn => btn.style.display = "none");
            document.querySelectorAll(".edit-btn").forEach(btn => btn.style.display = "inline-block");

            saveBtn.style.display = "inline-block";
            editBtn.style.display = "none";
          });

          // Save button click event
          saveBtn.addEventListener("click", (e) => {
            e.preventDefault();
            bedForm.dispatchEvent(new Event("submit", { bubbles: true, cancelable: true }));
          });

          // Delete button click event
          deleteBtn.addEventListener("click", () => {
            if (!confirm("Are you sure you want to delete this record?")) return;

            fetch("../../backend/Admin/bed_management_backend.php?action=delete_bed", {
              method: "POST",
              headers: { "Content-Type": "application/json" },
              body: JSON.stringify({
                department_id: record.department_id,
                bed_type: record.bed_type
              })
            })
              .then(res => res.text())
              .then(msg => {
                showMessage(msg);
                loadFilteredBedRecord();
              })
              .catch(err => showMessage("Error deleting record."));
          });

          // Create and configure the chart for each record
          const canvas = document.createElement("canvas");
          canvas.id = `chart_${record.department_id}`;
          row.appendChild(canvas);

          const chartData = {
            labels: ['Total Beds', 'Available Beds'],
            datasets: [
              {
                label: "Beds",
                data: [record.total_beds, record.available_beds],
                backgroundColor: ['#0ea5e9', '#22c55e'],
              }
            ]
          };

          const chartOptions = {
            responsive: true,
            plugins: {
              legend: {
                labels: {
                  font: {
                    size: 14 // Increase font size for legend labels
                  }
                }
              },
              tooltip: {
                bodyFont: {
                  size: 12 // Increase font size for tooltips
                }
              }
            },
            scales: {
              x: {
                ticks: {
                  font: {
                    size: 12 // Font size for x-axis labels
                  }
                }
              },
              y: {
                ticks: {
                  font: {
                    size: 12 // Font size for y-axis labels
                  },
                  beginAtZero: true
                }
              }
            }
          };

          // Initialize the chart with the data and options
          new Chart(canvas, {
            type: "bar",
            data: chartData,
            options: chartOptions
          });
        });
      })
      .catch(err => showMessage("Error loading records."));
  }

  // Handle form submission for adding or updating bed records
  bedForm.addEventListener("submit", function (e) {
    e.preventDefault();
    const formData = new FormData(bedForm);

    fetch("../../backend/Admin/bed_management_backend.php?action=add_update_beds", {
      method: "POST",
      body: formData,
    })
      .then(res => res.text())
      .then(result => {
        showMessage(result);
        bedForm.reset();
        editing = false;
        loadFilteredBedRecord();
      })
      .catch(err => showMessage("Submit error."));
  });

  // Event listeners for the department and bed type inputs to filter records
  deptSelect.addEventListener("change", loadFilteredBedRecord);
  bedTypeInput.addEventListener("input", loadFilteredBedRecord);

  // Initial load of departments and records
  loadDepartments();
});
