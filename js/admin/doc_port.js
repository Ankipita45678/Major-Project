// ===============================
// JavaScript to load departments dynamically
// ===============================
document.addEventListener('DOMContentLoaded', function () {
    const departmentSelect = document.getElementById('department_id');

    fetch("../../backend/Admin/department_backend.php")
        .then(response => response.json())
        .then(data => {
            data.forEach(dept => {
                const option = document.createElement('option');
                option.value = dept.department_id;
                option.textContent = dept.department_name;
                departmentSelect.appendChild(option);
            });
        })
        .catch(error => {
            console.error('Error fetching departments:', error);
        });
});

document.addEventListener('DOMContentLoaded', function () {
    // Set max date for DOB (20 years before today)
    const dobInput = document.getElementById('dob');
    const today = new Date();
    const minAge = 20;
    const maxDate = new Date(today.getFullYear() - minAge, today.getMonth(), today.getDate());
    dobInput.max = maxDate.toISOString().split('T')[0];
});

