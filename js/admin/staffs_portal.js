document.addEventListener('DOMContentLoaded', () => {
    const staffForm = document.getElementById('staffForm');
    const addDeptForm = document.getElementById('addDeptForm');
    const staffDeptSelect = document.getElementById('staff_department_id');
    const deptTableBody = document.querySelector('#departmentTable tbody');
    const staffTableBody = document.querySelector('#staffTable tbody');
    const deptInput = document.getElementById('newDeptName');

    // Fetch and populate department list
    function loadDepartments() {
        fetch('/major-project/backend/Admin/staff_port_backend.php?action=get_departments')
            .then(res => res.json())
            .then(departments => {
                // Populate select dropdown
                staffDeptSelect.innerHTML = '<option value="">-- Select Department --</option>';
                departments.forEach(dept => {
                    const option = document.createElement('option');
                    option.value = dept.id;
                    option.textContent = dept.name;
                    staffDeptSelect.appendChild(option);
                });

                // Populate department table
                deptTableBody.innerHTML = '';
                departments.forEach(dept => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${dept.id}</td>
                        <td>${dept.name}</td>
                        <td>
                            <button class="delete-btn" onclick="deleteDepartment('${dept.id}')">Delete</button>
                        </td>
                    `;
                    deptTableBody.appendChild(row);
                });
            })
            .catch(err => console.error('Error loading departments:', err));
    }

    // Fetch and populate staff list
    function loadStaffs() {
        fetch('/major-project/backend/Admin/staff_port_backend.php?action=get_staffs')
            .then(res => res.json())
            .then(staffs => {
                staffTableBody.innerHTML = '';
                staffs.forEach(staff => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${staff.staff_id}</td>
                        <td>${staff.user_id}</td>
                        <td>${staff.first_name} ${staff.last_name}</td>
                        <td>${staff.email}</td>
                        <td>${staff.phone_number}</td>
                        <td>${staff.department}</td>
                        <td>
                            <button class="delete-btn" onclick="deleteStaff(${staff.staff_id})">Delete</button>
                        </td>
                    `;
                    staffTableBody.appendChild(row);
                });
            })
            .catch(err => console.error('Error loading staffs:', err));
    }
    

    // Submit new staff
    staffForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const formData = new FormData(staffForm);

        fetch('/major-project/backend/Admin/staff_port_backend.php?action=add_staff', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                staffForm.reset();
                loadStaffs();
            } else {
                alert(data.error || 'Failed to add staff');
            }
        })
        .catch(err => console.error('Error adding staff:', err));
    });

    // Submit new department
    addDeptForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const deptName = deptInput.value.trim();
        if (!deptName) return;

        fetch('/major-project/backend/Admin/staff_port_backend.php?action=add_department', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ name: deptName })
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                deptInput.value = '';
                loadDepartments();
            } else {
                alert(data.message || 'Failed to add department');
            }
        })
        .catch(err => console.error('Error adding department:', err));
    });

    // Delete a staff by ID
    window.deleteStaff = function(id) {
        if (confirm("Are you sure you want to delete this staff?")) {
            fetch(`/major-project/backend/Admin/staff_port_backend.php?action=delete_staff&id=${id}`, {
                method: 'DELETE'
            })
            .then(res => res.json())
            .then(() => loadStaffs())
            .catch(err => console.error('Error deleting staff:', err));
        }
    }

    // Delete a department by ID
    window.deleteDepartment = function(id) {
        if (confirm("Are you sure you want to delete this department?")) {
            fetch(`/major-project/backend/Admin/staff_port_backend.php?action=delete_department&id=${id}`, {
                method: 'DELETE'
            })
            .then(res => res.json())
            .then(() => loadDepartments())
            .catch(err => console.error('Error deleting department:', err));
        }
    }

    // Initial load
    loadDepartments();
    loadStaffs();
});
