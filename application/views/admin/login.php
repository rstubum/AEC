<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
</head>
<body>

<h2>Admin Login</h2>

<?php if ($this->session->flashdata('error')): ?>
    <p style="color:red"><?= $this->session->flashdata('error'); ?></p>
<?php endif; ?>

<form method="post" action="<?= site_url('admin_auth/process'); ?>">
    <input type="email" name="email" placeholder="Email" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>
    <button type="submit">Login</button>
</form>

</body>
</html>
