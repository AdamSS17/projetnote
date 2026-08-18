<?php

class Classe {
    public int $id;
    public string $nomClasse;
    public Etablissement $etablissement;
    public array $Inscription;
    

    public function __construct(int $id, string $nomClasse) {
        $this->id = $id;
        $this->nomClasse = $nomClasse;  
    }

}