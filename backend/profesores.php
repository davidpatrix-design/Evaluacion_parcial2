<?php
require 'conexion.php';
$metodo = $_SERVER['REQUEST_METHOD'];
if ($metodo === 'GET') {
    if (isset($_GET['id'])) {
        $q=$pdo->prepare('SELECT * FROM Profesores WHERE profesor_id=?');
        $q->execute([$_GET['id']]); $dato=$q->fetch(PDO::FETCH_ASSOC);
        if(!$dato){http_response_code(404);echo json_encode(['error'=>'Profesor no encontrado']);} else echo json_encode($dato);
    } else { echo json_encode($pdo->query('SELECT * FROM Profesores ORDER BY profesor_id DESC')->fetchAll(PDO::FETCH_ASSOC)); }
} elseif ($metodo === 'POST') {
    $d=json_decode(file_get_contents('php://input'),true) ?? [];
    foreach(['nombre','apellido','especialidad','email'] as $campo) if(empty($d[$campo])){http_response_code(400);echo json_encode(['error'=>'Complete todos los campos']);exit;}
    if(!filter_var($d['email'],FILTER_VALIDATE_EMAIL)){http_response_code(400);echo json_encode(['error'=>'Ingrese un correo válido']);exit;}
    if(!empty($d['profesor_id'])){
        $q=$pdo->prepare('UPDATE Profesores SET nombre=?,apellido=?,especialidad=?,email=? WHERE profesor_id=?');
        $q->execute([$d['nombre'],$d['apellido'],$d['especialidad'],$d['email'],$d['profesor_id']]);
    } else {
        $q=$pdo->prepare('INSERT INTO Profesores(nombre,apellido,especialidad,email) VALUES(?,?,?,?)');
        $q->execute([$d['nombre'],$d['apellido'],$d['especialidad'],$d['email']]);
    }
    echo json_encode(['mensaje'=>'Guardado']);
} elseif ($metodo === 'DELETE') {
    $q=$pdo->prepare('DELETE FROM Profesores WHERE profesor_id=?');$q->execute([$_GET['id'] ?? 0]);echo json_encode(['mensaje'=>'Eliminado']);
} else {http_response_code(405);echo json_encode(['error'=>'Método no permitido']);}
