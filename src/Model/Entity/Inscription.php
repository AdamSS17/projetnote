<?php

class Inscription{
    public int $id ;
    public Classe $classe; 
    public Eleve $Eleve; 
    public AnneeScolaire $anneeScolaire; 
    public array $transfert; 
    


    public function __construct(int $id, string $nomEtablissement ,Classe $classe,Eleve $eleve, AnneeScolaire $anneeScolaire) {
        $this->id = $id;
        $this->nomEtablissement = $nomEtablissement;  
        $this->Classe = $Classe;
        $this->Eleve = $Eleve;
        $this->anneeScolaire = $anneeScolaire;
    }

}
