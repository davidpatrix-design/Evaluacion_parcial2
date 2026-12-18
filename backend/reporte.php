<?php
require 'conexion.php';
$total=(int)$pdo->query('SELECT COUNT(*) FROM Estudiantes')->fetchColumn();
echo json_encode(['total_estudiantes'=>$total]);
