<?php

class Eleve {
    public int $id;
    public string $nom;
    public string $prenom;
    public string $matricule;
    public string $anneeNaissance;
    public Statut $statut;
    public Responsable $responsable;
    public array $Inscription;
    

    public function __construct(int $id, string $nom, string $prenom,  string $matricule,string $anneeNaissance, Statut $statut, Responsable $responsable ) {
        $this->id = $id;
        $this->nomClient = $nom;
        $this->prenom = $prenom;
        $this->matricule = $matricule;
        $this->anneeNaissance = $anneeNaissance;  
        $this->statut = $statut;  
        $this->responsable = $responsable;  
    }

}