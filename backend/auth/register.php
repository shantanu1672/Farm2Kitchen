<?php
include("../config/db.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (
                !isset($_POST['name']) ||
                !isset($_POST['email']) ||
                !isset($_POST['contact']) ||
                !isset($_POST['password']) ||
                !isset($_POST['role'])
        ) {
                http_response_code(400);
                echo "Invalid request";
                exit;
        }

        $name = $_POST['name'];
        $email = $_POST['email'];
        $contact = $_POST['contact'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $role = $_POST['role'];

        $stmt = $conn->prepare("INSERT INTO users (name,email,contact,password,role) VALUES (?,?,?,?,?)");
        $stmt->bind_param("sssss", $name, $email,$contact, $password, $role);

        if ($stmt->execute()) {
                echo "Registered successfully";
        } else {
                if ($conn->errno === 1062) {
                        echo "Email already exists";
                } else {
                        echo "Registration failed";
                }
        }

        $stmt->close();
        $conn->close();
        exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Register</title>
</head>
<body>
    <h2>Register (test form)</h2>
    <form id="registerForm">
        <label>Name</label><br>
        <input name="name" required><br>

        <label>Email</label><br>
        <input type="email" name="email" required><br>

        <label>Contact</label><br>
        <input type="text" name="contact" required><br>

        <label>Password</label><br>
        <input type="password" name="password" required><br>

        <label>Role</label><br>
        <select name="role">
            <option value="farmer">Farmer</option>
            <option value="hotel">Hotel</option>
            <option value="admin">Admin</option>
        </select><br><br>

        <button type="submit">Register</button>
    </form>

    <script>
        document.getElementById("registerForm").addEventListener("submit", function(e) {
            e.preventDefault();
            const formData = new FormData(this);

            fetch(window.location.href, {
                method: 'POST',
                body: formData
            })
            .then(res => res.text())
            .then(data => alert(data))
            .catch(err => alert('Request failed'));
        });
    </script>

</body>
</html>