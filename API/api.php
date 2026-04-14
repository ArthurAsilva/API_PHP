<?php

header('Content-Type: application/json');

$metodo = $_SERVER['REQUEST_METHOD'];

//$usuario = [
 //   [
 //       "id" => 1,"nome" => "evex",    "email" => "evex@gmial.com"
 //   ],
  //  [
 //       "id" => 2,"nome" => "arthur","email" => "pradoarthur555@gmail.com"
  //  ]
//];

$arquivo = 'usuarios.json';

if (file_exists($arquivo)) {
   FILE_put_contents($arquivo, json_encode([], JSON_PRETTY_PRINT| JSON_UNESCAPED_UNICODE));
};

$usuario = json_decode(file_get_contents($arquivo), true);







////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
//OUTRO METODO
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////



//    switch ($metodo) {
//     case 'GET':
//         echo json_encode($usuario);
//         break;

//     case 'POST':
//        // echo "AQUI AÇÕES DO MÉTODO POST"; 
//        $dados = json_decode(file_get_contents('php://input'), true);
//       // print_r($dados);
//        $novousuario = [
//            "id" => $dados['id'],
//            "nome" => $dados['nome'],
//            "email" => $dados['email']
//        ];


//        array_push($usuario, $novousuario);
//        echo json_encode('Usuário adicionado com sucesso!');       
//        print_r($usuario);
//         break;

//     default:
//         echo "MÉTODO NÃO ENCONTRADO!";
//         break;
//   }

