<?php
    require_once '../datos/DB.php';
    require_once '../entidades/Cliente.php';
    require_once '../interfaces/ICliente.php';
    class LCliente implements ICliente{
        public function cargar(){
            $db=new DB();
            $cn=$db->conectar(); 
            $sql="select * from cliente";
            $ps=$cn->prepare($sql); 
            $ps->execute();
            $filas=$ps->fetchAll(); 
            $clientes= array(); 
            foreach($filas as $f){ 
                $client=new cliente();
                $client->setIdCliente($f[0]);
                $client->setNombre($f[1]);
                $client->setApellidos($f[2]);
                $client->setDni($f[3]);
                array_push($clientes, $client); 
            }
            return $clientes; 
        }

        public function guardar(Cliente $cliente){
            $db=new DB();
            $cn=$db->conectar();
            $sql="insert into cliente (nombres, apellidos, dni) values (:nom, :ape, :dni)";
            $ps=$cn->prepare($sql);
            $ps->bindParam(':nom', $cliente->getNombre());
            $ps->bindParam(':ape', $cliente->getApellidos());
            $ps->bindParam(':dni', $cliente->getDni());
            $ps->execute();
        }
    }
?>