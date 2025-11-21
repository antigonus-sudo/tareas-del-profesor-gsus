<?php
    class Cliente{
        // campos privados de clases
        private $idcliente; //1
        private $nombre;    //2
        private $apellidos; //3
        private $dni;       //4
        // METODOS
        //1
        public function getIdCliente(){
            return $this->idcliente;
        }
        public function setIdCliente($idcliente){
            $this->idcliente=$idcliente;
        }
        //2
        public function getNombre(){
            return $this->nombre;
        }
        public function setNombre($nombre){
            $this->nombre=$nombre;
        }
        //3
        public function getApellidos(){
            return $this->apellidos;
        }
        public function setApellidos($apellidos){
            $this->apellidos=$apellidos;
        }
        //4
        public function getDni(){
            return $this->dni;
        }
        public function setDni($dni){
            $this->dni=$dni;
        }

    }
?>