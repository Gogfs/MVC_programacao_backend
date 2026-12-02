<?php
require_once 'config/database.php';
require_once 'models/ChamadoModel.php';
require_once 'controllers/ChamadoController.php';

$pdo = Database::conectar();
$chamadoController = new ChamadoController($pdo);
$acao = $_GET['acao'] ?? '';

switch($acao){
    case 'listar':
        $chamadoController->index();
        break;

    case 'novo':
        $chamadoController->novo();
        break;

    case 'salvar':
        $chamadoController->salvar();
        break;

    default: 
        $chamadoController->index();
        break;
}