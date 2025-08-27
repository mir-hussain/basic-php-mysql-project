<?php
include "includes/db.php";
session_start();

$errors = [];
$success = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $student_id = trim($_POST['student_id']);
    $department = trim($_POST['department']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Server-side validation
    if (empty($name) || empty($student_id) || empty($department) || empty($email) || empty($password)) {
        $errors[] = "All fields are required.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }
    if (strlen($student_id) != 9 || !ctype_digit($student_id)) {
        $errors[] = "Student ID must be 9 digits.";
    }
    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match.";
    }

    // Check for existing email
    $email_check_query = "SELECT id FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $email_check_query);
    if ($result && mysqli_num_rows($result) > 0) {
        $errors[] = "Email already registered.";
    }

    // Insert user if no errors
    if (empty($errors)) {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        $insert_query = "INSERT INTO users (name, student_id, department, email, password_hash) 
                         VALUES ('$name', '$student_id', '$department', '$email', '$password_hash')";
        if (mysqli_query($conn, $insert_query)) {
            $success = "Registration successful. You can now <a href='login.php' class='text-blue-600 underline'>login</a>.";
        } else {
            $errors[] = "Database error: " . mysqli_error($conn);
        }
    }
}
?>

<?php include "includes/header.php"; ?>

<div class="w-[400px] mx-auto mt-12 bg-white border border-gray-200 rounded-2xl shadow-md p-8 flex flex-col">
    <h2 class="text-3xl font-semibold text-gray-900 mb-6 text-center">Student Registration</h2>

    <!-- Display server-side errors -->
    <?php if (!empty($errors)) : ?>
        <div class="mb-4 space-y-1 bg-red-50 border border-red-200 text-red-700 p-4 rounded-lg">
            <?php foreach ($errors as $error) echo "<p>$error</p>"; ?>
        </div>
    <?php endif; ?>

    <!-- Display success message -->
    <?php if ($success) : ?>
        <div class="mb-4 bg-green-50 border border-green-200 text-green-700 p-4 rounded-lg">
            <?php echo $success; ?>
        </div>
    <?php endif; ?>

    <form method="POST" id="registerForm" class="space-y-4">

        <div>
            <label class="block text-gray-700 mb-1">Name</label>
            <input type="text" name="name" id="name" class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            <p class="text-red-600 text-sm mt-1 hidden" id="name_error"></p>
        </div>

        <div>
            <label class="block text-gray-700 mb-1">Student ID</label>
            <input type="text" name="student_id" id="student_id" class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            <p class="text-red-600 text-sm mt-1 hidden" id="student_id_error"></p>
        </div>

        <div>
            <label class="block text-gray-700 mb-1">Department</label>
            <input type="text" name="department" id="department" class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            <p class="text-red-600 text-sm mt-1 hidden" id="department_error"></p>
        </div>

        <div>
            <label class="block text-gray-700 mb-1">Email</label>
            <input type="email" name="email" id="email" class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            <p class="text-red-600 text-sm mt-1 hidden" id="email_error"></p>
        </div>

        <div>
            <label class="block text-gray-700 mb-1">Password</label>
            <input type="password" name="password" id="password" class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            <p class="text-red-600 text-sm mt-1 hidden" id="password_error"></p>
        </div>

        <div>
            <label class="block text-gray-700 mb-1">Confirm Password</label>
            <input type="password" name="confirm_password" id="confirm_password" class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            <p class="text-red-600 text-sm mt-1 hidden" id="confirm_password_error"></p>
        </div>

        <button type="submit" class="w-full bg-blue-600 text-white rounded-lg py-2 font-semibold hover:bg-blue-700 transition">Register</button>
    </form>
</div>

<script>
    const form = document.getElementById('registerForm');

    const nameInput = form.name;
    const studentIdInput = form.student_id;
    const departmentInput = form.department;
    const emailInput = form.email;
    const passwordInput = form.password;
    const confirmPasswordInput = form.confirm_password;

    const nameError = document.getElementById('name_error');
    const studentIdError = document.getElementById('student_id_error');
    const departmentError = document.getElementById('department_error');
    const emailError = document.getElementById('email_error');
    const passwordError = document.getElementById('password_error');
    const confirmPasswordError = document.getElementById('confirm_password_error');

    function showError(el, message) {
        el.textContent = message;
        el.classList.remove('hidden');
    }

    function hideError(el) {
        el.textContent = '';
        el.classList.add('hidden');
    }

    nameInput.addEventListener('blur', () => {
        if (nameInput.value.trim() === '') showError(nameError, 'Name is required.');
        else hideError(nameError);
    });

    studentIdInput.addEventListener('blur', () => {
        if (!/^\d{9}$/.test(studentIdInput.value.trim())) showError(studentIdError, 'Student ID must be 9 digits.');
        else hideError(studentIdError);
    });

    departmentInput.addEventListener('blur', () => {
        if (departmentInput.value.trim() === '') showError(departmentError, 'Department is required.');
        else hideError(departmentError);
    });

    emailInput.addEventListener('blur', () => {
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailPattern.test(emailInput.value.trim())) showError(emailError, 'Invalid email format.');
        else hideError(emailError);
    });

    passwordInput.addEventListener('blur', () => {
        if (passwordInput.value.length < 6) showError(passwordError, 'Password must be at least 6 characters.');
        else hideError(passwordError);
    });

    confirmPasswordInput.addEventListener('blur', () => {
        if (confirmPasswordInput.value !== passwordInput.value) showError(confirmPasswordError, 'Passwords do not match.');
        else hideError(confirmPasswordError);
    });

    form.addEventListener('submit', function(e) {
        let hasError = false;

        if (nameInput.value.trim() === '') {
            showError(nameError, 'Name is required.');
            hasError = true;
        }
        if (!/^\d{9}$/.test(studentIdInput.value.trim())) {
            showError(studentIdError, 'Student ID must be 9 digits.');
            hasError = true;
        }
        if (departmentInput.value.trim() === '') {
            showError(departmentError, 'Department is required.');
            hasError = true;
        }
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailPattern.test(emailInput.value.trim())) {
            showError(emailError, 'Invalid email format.');
            hasError = true;
        }
        if (passwordInput.value.length < 6) {
            showError(passwordError, 'Password must be at least 6 characters.');
            hasError = true;
        }
        if (confirmPasswordInput.value !== passwordInput.value) {
            showError(confirmPasswordError, 'Passwords do not match.');
            hasError = true;
        }

        if (hasError) e.preventDefault();
    });
</script>

<?php include "includes/footer.php"; ?>