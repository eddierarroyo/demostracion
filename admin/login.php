<?php include '../includes/header.php'; ?>
<link rel="stylesheet" href="../assets/css/stilos.css">

<h2>Login Administrador</h2>
<form method="post" action="dashboard.php">
    <label>Usuario:</label><br>
    <input type="text" name="usuario"><br><br>
    <label>Contraseña:</label><br>
    <input type="password" name="clave"><br><br>
    <button type="submit">Entrar</button>
</form>
<?php include '../includes/footer.php'; ?>