<?php

class Utilisateur{
    private int $id ;
    private string $prenom; 
    private string $nom; 
    private string $telephone; 
    private string $adresse; 
    private string $email; 
    private string $password; 
    private Role $role; 


    public function __construct(int $id, string $prenom,string $nom,string $telephone, string $adresse, string $email, string $password) {
        $this->id = $id;
        $this->prenom = $prenom;
        $this->nom = $nom;
        $this->telephone = $telephone;
        $this->adresse = $adresse;
        $this->adresse = $email;
        $this->adresse = $password;
    }

}
;

