<?php

class Transfert{
    public int $id ;
    public string $typeTransfert; 
    public Inscription $inscription ; 
     


    public function __construct(int $id, string $typeTransfert,Inscription  $inscription) {
        $this->id = $id;
        $this->typeTransfert = $typeTransfert;
        $this->inscription = $inscription;
    }

}

;

