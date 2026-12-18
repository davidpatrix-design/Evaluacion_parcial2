<?php
require 'conexion.php';
$metodo = $_SERVER['REQUEST_METHOD'];
if ($metodo === 'GET') {
    if (isset($_GET['id'])) {
        $q=$pdo->prepare('SELECT * FROM Estudiantes WHERE estudiante_id=?');
        $q->execute([$_GET['id']]); $dato=$q->fetch(PDO::FETCH_ASSOC);
        if(!$dato){http_response_code(404);echo json_encode(['error'=>'Estudiante no encontrado']);} else echo json_encode($dato);
    } else { echo json_encode($pdo->query('SELECT * FROM Estudiantes ORDER BY estudiante_id DESC')->fetchAll(PDO::FETCH_ASSOC)); }
} elseif ($metodo === 'POST') {
    $d=json_decode(file_get_contents('php://input'),true) ?? [];
    foreach(['nombre','apellido','fecha_nacimiento','grado'] as $campo) if(empty($d[$campo])){http_response_code(400);echo json_encode(['error'=>'Complete todos los campos']);exit;}
    if(!empty($d['estudiante_id'])){
        $q=$pdo->prepare('UPDATE Estudiantes SET nombre=?,apellido=?,fecha_nacimiento=?,grado=? WHERE estudiante_id=?');
        $q->execute([$d['nombre'],$d['apellido'],$d['fecha_nacimiento'],$d['grado'],$d['estudiante_id']]);
    } else {
        $q=$pdo->prepare('INSERT INTO Estudiantes(nombre,apellido,fecha_nacimiento,grado) VALUES(?,?,?,?)');
        $q->execute([$d['nombre'],$d['apellido'],$d['fecha_nacimiento'],$d['grado']]);
    }
    echo json_encode(['mensaje'=>'Guardado']);
} elseif ($metodo === 'DELETE') {
    $q=$pdo->prepare('DELETE FROM Estudiantes WHERE estudiante_id=?');$q->execute([$_GET['id'] ?? 0]);echo json_encode(['mensaje'=>'Eliminado']);
} else {http_response_code(405);echo json_encode(['error'=>'Método no permitido']);}
