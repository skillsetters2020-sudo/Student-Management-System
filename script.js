// script.js
// Ye file PHP CRUD API (students.php) ke saath frontend ko connect karti hai

// IMPORTANT: agar API kisi doosre path/port par host hai to ye URL change kar dein
const API_URL = "http://localhost/php-crud-api/api/students.php";

const form = document.getElementById("studentForm");
const studentIdField = document.getElementById("studentId");
const nameField = document.getElementById("name");
const emailField = document.getElementById("email");
const ageField = document.getElementById("age");
const cityField = document.getElementById("city");

const formTitle = document.getElementById("formTitle");
const submitBtn = document.getElementById("submitBtn");
const cancelBtn = document.getElementById("cancelBtn");
const formMessage = document.getElementById("formMessage");

const studentsBody = document.getElementById("studentsBody");
const emptyState = document.getElementById("emptyState");
const refreshBtn = document.getElementById("refreshBtn");

// page load hote hi records fetch kar lete hain
document.addEventListener("DOMContentLoaded", loadStudents);
refreshBtn.addEventListener("click", loadStudents);

// form submit hone par - ye decide karta hai create karna hai ya update
form.addEventListener("submit", async function (e) {
    e.preventDefault();

    const payload = {
        name: nameField.value.trim(),
        email: emailField.value.trim(),
        age: ageField.value,
        city: cityField.value.trim()
    };

    const id = studentIdField.value;

    try {
        let response;

        if (id) {
            // update mode
            response = await fetch(`${API_URL}?id=${id}`, {
                method: "PUT",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify(payload)
            });
        } else {
            // create mode
            response = await fetch(API_URL, {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify(payload)
            });
        }

        const result = await response.json();
        showFormMessage(result.message, result.status);

        if (result.status) {
            resetForm();
            loadStudents();
        }

    } catch (err) {
        showFormMessage("Server se connect nahi ho saka. API URL check karein.", false);
        console.error(err);
    }
});

cancelBtn.addEventListener("click", resetForm);


// ---------------- Load all students (GET) ----------------
async function loadStudents() {
    try {
        const response = await fetch(API_URL, { method: "GET" });
        const result = await response.json();

        studentsBody.innerHTML = "";

        if (result.status && result.data && result.data.length > 0) {
            emptyState.style.display = "none";

            result.data.forEach(student => {
                const row = document.createElement("tr");
                row.innerHTML = `
                    <td>${student.id}</td>
                    <td>${escapeHtml(student.name)}</td>
                    <td>${escapeHtml(student.email)}</td>
                    <td>${student.age}</td>
                    <td>${escapeHtml(student.city)}</td>
                    <td>${student.created_at ?? ""}</td>
                    <td>
                        <button class="action-btn edit-btn" onclick="editStudent(${student.id})">Edit</button>
                        <button class="action-btn delete-btn" onclick="deleteStudent(${student.id})">Delete</button>
                    </td>
                `;
                studentsBody.appendChild(row);
            });

        } else {
            emptyState.style.display = "block";
        }

    } catch (err) {
        emptyState.style.display = "block";
        emptyState.textContent = "Records load nahi ho sake. API chal rahi hai check karein.";
        console.error(err);
    }
}


// ---------------- Edit (fill form with single record - GET by id) ----------------
async function editStudent(id) {
    try {
        const response = await fetch(`${API_URL}?id=${id}`, { method: "GET" });
        const result = await response.json();

        if (result.status) {
            const s = result.data;
            studentIdField.value = s.id;
            nameField.value = s.name;
            emailField.value = s.email;
            ageField.value = s.age;
            cityField.value = s.city;

            formTitle.textContent = "Update Student";
            submitBtn.textContent = "Update Student";
            cancelBtn.style.display = "inline-block";

            window.scrollTo({ top: 0, behavior: "smooth" });
        } else {
            showFormMessage(result.message, false);
        }
    } catch (err) {
        showFormMessage("Record fetch nahi ho saka.", false);
        console.error(err);
    }
}


// ---------------- Delete ----------------
async function deleteStudent(id) {
    if (!confirm("Kya aap wakai ye record delete karna chahte hain?")) {
        return;
    }

    try {
        const response = await fetch(`${API_URL}?id=${id}`, { method: "DELETE" });
        const result = await response.json();

        showFormMessage(result.message, result.status);

        if (result.status) {
            loadStudents();
        }
    } catch (err) {
        showFormMessage("Record delete nahi ho saka.", false);
        console.error(err);
    }
}


// ---------------- Helpers ----------------
function resetForm() {
    form.reset();
    studentIdField.value = "";
    formTitle.textContent = "Add New Student";
    submitBtn.textContent = "Add Student";
    cancelBtn.style.display = "none";
}

function showFormMessage(msg, success) {
    formMessage.textContent = msg;
    formMessage.className = "message " + (success ? "success" : "error");
}

function escapeHtml(str) {
    if (str === null || str === undefined) return "";
    return String(str)
        .replaceAll("&", "&amp;")
        .replaceAll("<", "&lt;")
        .replaceAll(">", "&gt;");
}
