<?php

class Responsable{
    public int $id ;
    public string $prenom; 
    public string $nom; 
    public string $numero; 
    public string $adresse; 
    public array $Eleve;


    public function __construct(int $id, string $prenom,string $nom, string $numero, string $adresse, array $Eleve) {
        $this->id = $id;
        $this->nomEtablissement = $prenom;
        $this->nom = $nom;
        $this->nom = $numero;
        $this->adresse = $adresse;
        $this->Eleve = $Eleve;
    }

}



;