<?php

class Role{
    public int $id ;
    public string $nomRole; 
    public array $Utilisateur;
    


    public function __construct(int $id, string $nomRole , array $Utilisateur) {
        $this->id = $id;
        $this->nomRole = $nomRole;
        $this->Utilisateur =$Utilisateur;
        
    }

}

;