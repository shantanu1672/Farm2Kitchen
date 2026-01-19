<?php
include("../config/db.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json; charset=utf-8');

    if (!isset($_POST['identifier'], $_POST['password'])) {
        http_response_code(400);
        echo json_encode(["error" => "Email/Mobile and password required"]);
        exit;
    }

    $identifier = trim($_POST['identifier']); // email or mobile
    $password   = $_POST['password'];

    // Decide whether identifier is email or mobile
    if (filter_var($identifier, FILTER_VALIDATE_EMAIL)) {
        $sql = "SELECT user_id, name, email, contact, password, role
                FROM users WHERE email = ? LIMIT 1";
    } else {
        $sql = "SELECT user_id, name, email, contact, password, role
                FROM users WHERE contact = ? LIMIT 1";
    }

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        http_response_code(500);
        echo json_encode(["error" => "Query preparation failed"]);
        exit;
    }

    $stmt->bind_param("s", $identifier);
    $stmt->execute();

    $res = $stmt->get_result();
    $user = $res->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        unset($user['password']); // security
        echo json_encode($user);
    } else {
        http_response_code(401);
        echo json_encode(["error" => "Invalid login credentials"]);
    }

    $stmt->close();
    $conn->close();
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>FarmConnect | Login</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
* {
  box-sizing: border-box;
  font-family: 'Inter', sans-serif;
}

body {
  margin: 0;
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, #ecfdf5, #d1fae5);
}

.container {
  width: 100%;
  max-width: 1050px;
  background: white;
  border-radius: 20px;
  display: grid;
  grid-template-columns: 1fr 1fr;
  overflow: hidden;
  box-shadow: 0 20px 40px rgba(0,0,0,0.12);
}

.left {
  background: linear-gradient(135deg, #16a34a, #15803d);
  color: white;
  padding: 48px;
}

.logo {
  font-size: 28px;
  font-weight: 700;
  margin-bottom: 12px;
}

.tagline {
  color: #dcfce7;
  font-size: 18px;
  margin-bottom: 36px;
}

.feature {
  display: flex;
  gap: 12px;
  margin-bottom: 22px;
}

.feature span {
  background: rgba(255,255,255,0.2);
  width: 26px;
  height: 26px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
}

.right {
  padding: 48px;
}

.right h2 {
  margin: 0;
  font-size: 30px;
  font-weight: 700;
}

.right p {
  margin: 6px 0 24px;
  color: #6b7280;
}

label {
  font-size: 14px;
  font-weight: 500;
}

input {
  width: 100%;
  margin-top: 6px;
  margin-bottom: 18px;
  padding: 12px;
  border-radius: 10px;
  border: 1px solid #d1d5db;
}

input:focus {
  outline: none;
  border-color: #16a34a;
  box-shadow: 0 0 0 2px rgba(22,163,74,0.2);
}

.login-btn {
  width: 100%;
  padding: 14px;
  border-radius: 12px;
  border: none;
  background: #16a34a;
  color: white;
  font-size: 16px;
  font-weight: 600;
  cursor: pointer;
}

.login-btn:hover {
  background: #15803d;
}

@media (max-width: 900px) {
  .container {
    grid-template-columns: 1fr;
  }
  .left {
    display: none;
  }
}
</style>
</head>

<body>

<div class="container">

  <div class="left">
    <div class="logo">🌱 FarmConnect</div>
    <div class="tagline">
      Connecting Farmers Directly to Hotels & Restaurants
    </div>

    <div class="feature">
      <span>✓</span>
      <div>Sell produce directly without middlemen</div>
    </div>

    <div class="feature">
      <span>✓</span>
      <div>Buy fresh produce at lower cost</div>
    </div>

    <div class="feature">
      <span>✓</span>
      <div>Transparent pricing, no hidden charges</div>
    </div>
  </div>

  <div class="right">
    <h2>Welcome Back</h2>
    <p>Sign in to continue</p>

    <form id="loginForm">
      <label>Email or Mobile Number</label>
      <input type="text" name="identifier" required>

      <label>Password</label>
      <input type="password" name="password" required>

      <button type="submit" class="login-btn">Sign In →</button>
    </form>
  </div>

</div>

<script>
document.getElementById("loginForm").addEventListener("submit", function(e) {
  e.preventDefault();
  const formData = new FormData(this);

  fetch("login.php", {
    method: "POST",
    body: formData
  })
  .then(res => res.json())
  .then(data => {
    if (data.error) {
      alert(data.error);
    } else {
      alert("Login successful as " + data.role);
      window.location.href = "../index.html";
    }
  })
  .catch(() => alert("Server error"));
});
</script>

</body>
</html>

