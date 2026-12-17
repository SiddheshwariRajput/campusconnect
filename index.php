
<!DOCTYPE html>
<html>
<head>
    <title>CampusConnect</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>CampusConnect</h1>
    <p>Student Information Management System</p>
</header>

<div class="container">

    <h2>Student Registration Form</h2>

    <form id="studentForm">
        <input type="text" id="roll_no"
               placeholder="Roll Number" required>

        <input type="text" id="name"
               placeholder="Student Name" required>

        <input type="email" id="email"
               placeholder="Email Address" required>

        <input type="text" id="course"
               placeholder="Course">

        <input type="number" id="year"
               placeholder="Year">

        <input type="text" id="phone"
               placeholder="Phone Number">

        <button type="submit">Save Student</button>
    </form>

    <p id="message"></p>

    <h2>Student Information</h2>

    <table>
        <thead>
            <tr>
                <th>Roll No</th>
                <th>Name</th>
                <th>Email</th>
                <th>Course</th>
                <th>Year</th>
                <th>Phone</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody id="studentData"></tbody>
    </table>

</div>

<footer>
    © 2026 CampusConnect
</footer>

<script>

// DISPLAY STUDENTS
function loadStudents() {

    fetch("api/students.php")
    .then(response => response.json())
    .then(data => {

        let rows = "";

        data.forEach(student => {
            rows += `
                <tr>
                    <td>${student.roll_no}</td>
                    <td>${student.name}</td>
                    <td>${student.email}</td>
                    <td>${student.course ?? ""}</td>
                    <td>${student.year ?? ""}</td>
                    <td>${student.phone ?? ""}</td>
                    <td>
                        <button class="delete-btn"
                            onclick="deleteStudent(${student.id})">
                            Delete
                        </button>
                    </td>
                </tr>
            `;
        });

        document.getElementById("studentData").innerHTML =
            rows || '<tr><td colspan="7">No students found</td></tr>';

    })
    .catch(() => {
        document.getElementById("studentData").innerHTML =
            '<tr><td colspan="7">Unable to load students</td></tr>';
    });
}


// ADD STUDENT
document.getElementById("studentForm")
.addEventListener("submit", function(e) {

    e.preventDefault();

    const student = {
        roll_no: document.getElementById("roll_no").value,
        name: document.getElementById("name").value,
        email: document.getElementById("email").value,
        course: document.getElementById("course").value,
        year: document.getElementById("year").value || null,
        phone: document.getElementById("phone").value
    };

    fetch("api/students.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify(student)
    })
    .then(response => response.json().then(data => ({
        ok: response.ok,
        data: data
    })))
    .then(result => {

        document.getElementById("message").innerText =
            result.data.message;

        if (result.ok) {
            document.getElementById("studentForm").reset();
            loadStudents();
        }

    })
    .catch(() => {
        document.getElementById("message").innerText =
            "Something went wrong!";
    });

});


// DELETE STUDENT
function deleteStudent(id) {

    if (!confirm("Are you sure you want to delete this student?")) {
        return;
    }

    fetch("api/student.php?id=" + id, {
        method: "DELETE"
    })
    .then(response => response.json().then(data => ({
        ok: response.ok,
        data: data
    })))
    .then(result => {

        document.getElementById("message").innerText =
            result.data.message;

        if (result.ok) {
            loadStudents();
        }

    })
    .catch(() => {
        document.getElementById("message").innerText =
            "Unable to delete student!";
    });
}


// LOAD STUDENTS WHEN PAGE OPENS
loadStudents();

</script>

</body>
</html>
