<?php

class Etablissement{
    public int $id ;
    public string $nomEtablissement; 
    public array $Classe; 


    public function __construct(int $id, string $nomEtablissement, array $Classe) {
        $this->id = $id;
        $this->nomEtablissement = $nomEtablissement;  
        $this->Classe = $Classe;  
    }

}