// ================================
// ADD NEW DEPARTMENT
// ================================
document.getElementById("addDepartmentForm").addEventListener("submit", async function (e) {
    e.preventDefault();

    const name = document.getElementById("department_name").value.trim();
    const description = document.getElementById("description").value.trim();

    if (!name || !description) {
        alert("Both fields are required.");
        return;
    }

    const response = await fetch("../../backend/Admin/department_backend.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ action: "create", department_name: name, description: description })
    });

    const data = await response.json();
    if (data.success) {
        // alert("Department added successfully!");
        this.reset();
        loadDepartments();
    } else {
        alert("Error: " + data.message);
    }
});

// ================================
// LOAD DEPARTMENTS
// ================================
async function loadDepartments() {
    const response = await fetch("../../backend/Admin/department_backend.php?action=read");
    const data = await response.json();

    const tbody = document.querySelector("#departmentsTable tbody");
    tbody.innerHTML = "";

    data.forEach(dept => {
        const row = document.createElement("tr");
        row.setAttribute("data-id", dept.department_id);
        row.innerHTML = `
            <td>${dept.department_id}</td>
            <td>${dept.department_name}</td>
            <td>${dept.description}</td>
            <td class="actions">
                <button class="edit" onclick="editDepartment('${dept.department_id}')">Edit</button>
                <button class="delete" onclick="deleteDepartment('${dept.department_id}')">Delete</button>
            </td>
        `;
        tbody.appendChild(row);
    });
}

// ================================
// DELETE DEPARTMENT
// ================================
async function deleteDepartment(id) {
    if (!confirm("Are you sure you want to delete this department?")) return;

    const response = await fetch("../../backend/Admin/department_backend.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ action: "delete", department_id: id })
    });

    const data = await response.json();
    if (data.success) {
        alert("Department deleted successfully!");
        loadDepartments();
    } else {
        alert("Error: " + data.message);
    }
}

// ================================
// EDIT DEPARTMENT (Inline Edit Mode)
// ================================
function editDepartment(id) {
    const row = document.querySelector(`tr[data-id='${id}']`);
    const name = row.children[1].innerText;
    const desc = row.children[2].innerText;

    row.children[1].innerHTML = `<input type="text" value="${name}" />`;
    row.children[2].innerHTML = `<input type="text" value="${desc}" />`;
    row.children[3].innerHTML = `
        <button class="save" onclick="saveDepartment('${id}')">Save</button>
        <button class="cancel" onclick="cancelEdit('${id}', '${escapeQuotes(name)}', '${escapeQuotes(desc)}')">Cancel</button>
    `;
}

// ================================
// SAVE UPDATED DEPARTMENT
// ================================
async function saveDepartment(id) {
    const row = document.querySelector(`tr[data-id='${id}']`);
    const name = row.children[1].querySelector("input").value.trim();
    const desc = row.children[2].querySelector("input").value.trim();

    if (!name || !desc) {
        alert("Both fields are required.");
        return;
    }

    const response = await fetch("../../backend/Admin/department_backend.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
            action: "update",
            department_id: id,
            department_name: name,
            description: desc
        })
    });

    const data = await response.json();
    if (data.success) {
        alert("Department updated successfully!");
        await loadDepartments();
    } else {
        alert("Error: " + data.message);
    }
}

// ================================
// CANCEL EDIT
// ================================
function cancelEdit(id, originalName, originalDesc) {
    const row = document.querySelector(`tr[data-id='${id}']`);

    row.children[1].innerText = originalName;
    row.children[2].innerText = originalDesc;
    row.children[3].innerHTML = `
        <button class="edit" onclick="editDepartment('${id}')">Edit</button>
        <button class="delete" onclick="deleteDepartment('${id}')">Delete</button>
    `;
}

// ================================
// Escape single quotes to prevent broken HTML
// ================================
function escapeQuotes(text) {
    return text.replace(/'/g, "\\'").replace(/"/g, '\\"');
}

// ================================
// INITIAL LOAD
// ================================
window.addEventListener("DOMContentLoaded", loadDepartments);
