<?php
require_once '../core/db_config.php';
if (!empty($_SESSION['user']) && in_array($_SESSION['user']['role'], ['admin','superadmin'])) {
    if ($_SESSION['user']['role'] === 'superadmin') header('Location: superadmin_home.php');
    else header('Location: admin_home.php');
    exit;
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Staff Login</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            primary: "#454A93",
            accent: "#7BACEC"
          }
        }
      }
    }
  </script>
</head>

<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-primary to-accent p-6">

  <div x-data="{ username: '', password: '' }" class="bg-white w-full max-w-md p-8 rounded-2xl shadow-xl border border-gray-200">

    <h2 class="text-2xl font-bold text-primary mb-6 text-center tracking-wide">
      Staff Login
    </h2>

    <input 
      type="text"
      x-model="username"
      placeholder="Username"
      class="w-full border border-gray-300 p-3 rounded-lg focus:ring-accent focus:border-accent outline-none transition mb-4"
    >

    <input 
      type="password"
      x-model="password"
      placeholder="Password"
      class="w-full border border-gray-300 p-3 rounded-lg focus:ring-accent focus:border-accent outline-none transition mb-4"
    >

    <button 
      @click.prevent="
        if (!username || !password) {
          Swal.fire('Validation Error', 'Please enter both fields', 'error');
        } else {
          Swal.fire('Success', `Username: ${username}\nPassword: ${password}`, 'success');
        }
      "
      class="w-full bg-primary text-white p-3 rounded-lg font-semibold hover:bg-accent hover:text-primary transition-all duration-300 shadow"
    >
      Login
    </button>

    <a href="../public/register.php" class="w-full inline-block mt-2 text-center text-accent font-bold hover:underline">
      Register
    </a>

<script>
document.getElementById('loginForm').addEventListener('submit', async function(e){
  e.preventDefault();
  const username = document.getElementById('user').value.trim();
  const password = document.getElementById('pass').value;

  if (!username || !password) {
    return Swal.fire('Validation Error', 'Please enter both fields.', 'error');
  }
  const res = await fetch('../public/api.php?action=admin_login', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ username, password })
  });
  const data = await res.json();
  if (!res.ok) {
    return Swal.fire('Login Failed', data.error || 'Invalid credentials', 'error');
  }
  Swal.fire({
    title: 'Login Successful',
    text: 'Redirecting...',
    icon: 'success',
    timer: 1200,
    showConfirmButton: false
  }).then(() => {
    if (data.user.role === 'superadmin') location.href = 'superadmin_home.php';
    else location.href = 'admin_home.php';
  });
});
</script>

</body>
</html>
