<?php
    //IMPORTAÇÃO DE ARQUIVOS 
    require_once __DIR__ . '/vendor/autoload.php';

    use Controller\UserController;
    $userController = new UserController();

    //ARMAZENAR O MÉTODO PHP
    $method = $_SERVER['REQUEST_METHOD'];

    switch ($method) {
        case 'GET':
            $userController->getUsers();
            break;
        case 'POST':
            $userController->createUser();
            break;
        case 'PUT':
            $userController->updateUser();
            break;
        case 'DELETE':
            $userController->deleteUser();
            break;
        default:
            echo json_encode(["message" => "Metodo não permitido"]);
            break;
    }
?>