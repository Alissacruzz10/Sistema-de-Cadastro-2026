<?php
    
    Class Usuario 
    {
        private $pdo;
       public $msgErro ="";
       
       public function conectar($nome, $host, $usuario, $senha)
       {
        global $pdo;
        try{
            $pdo = new PDO("mysql:dbname=".$nome,$usuario,$senha);
        }
        catch(PDOException $erro)
            {
                $msgerro = $erro->getMessage(); 
            }
       }
       }
?>