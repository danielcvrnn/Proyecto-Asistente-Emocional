<?php
include 'conexion.php'; // Llama al archivo anterior

// Recibimos los datos que enviará Android mediante POST
$nombre   = $_POST['nombre']   ?? null;
$email    = $_POST['email']    ?? null;
$password = $_POST['password'] ?? null;

if ($nombre && $email && $password) {
    // Encriptamos la contraseña (IMPORTANTE para que el profe no te riña)
    $pass_encriptada = password_hash($password, PASSWORD_DEFAULT);

    try {
        $sql = "INSERT INTO Usuarios (Nombre, Email, Password) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$nombre, $email, $pass_encriptada]);

        echo json_encode(["status" => "success", "message" => "Usuario registrado correctamente"]);
    } catch (PDOException $e) {
        echo json_encode(["status" => "error", "message" => "El email ya existe o hay un error"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Faltan datos en el formulario"]);
}
?>