<?php

class Statut{
    public int $id ;
    public string $nomStat; 
    public array $Eleve; 
    


    public function __construct(int $id, string $nomStat, array $Eleve) {
        $this->id = $id;
        $this->nomStat = $nomStat;
        $this->Eleve = $Eleve; 
    }

}

;
