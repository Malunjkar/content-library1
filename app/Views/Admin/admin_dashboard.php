<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
</head>
<body>
    <h1>Welcome, Admin Akshay!</h1>
    <p>You have successfully logged in as an admin.</p>

    <ul>
        <li><a href="<?= site_url('some/admin/action') ?>">Manage Users</a></li>
        <li><a href="<?= site_url('some/admin/settings') ?>">Settings</a></li>
        <li><a href="<?= site_url('logout') ?>">Logout</a></li>
    </ul>
</body>
</html>
