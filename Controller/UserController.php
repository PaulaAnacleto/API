<?php

    namespace Controller;

    use Model\User;

    class UserController{
        //FUNÇÃO PARA PEGAR TODOS OS USUÁRIOS 
        public function getUsers(){
            $user = new User();
            $users = $user->getUsers();

            if($users){
                //Envia a resposta JSON
                header('Content-Type: application/json');
                echo json_encode($users);
            }
            else{
                echo json_encode(["message" => "No users found"]);
            }
    }

        public function createUser(){
            $data = json_decode(file_get_contents("php://input"));

            if(isset($data->name) && isset($data->email)){
                $user = new User();
                $user->name = $data->name;
                $user->email = $data->email;

                if($user->createUser()){
                    echo json_encode(["message"=> "User created succssfully"]);
                }
                else{
                    echo json_encode(["message"=> "Failed to created user"]);
            } 
        }else {
            echo json_encode(["message"=> "Invailed input"]);
        }
    }

}

?>