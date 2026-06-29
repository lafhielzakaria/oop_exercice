<?php
require_once  "./autoload.php";
class Etudiant extends Personne implements Evaluatable{
    private $notes = [];
    function __construct($nom, $prénom)
    {
        parent::setName($nom);
        parent::setPrénom($prénom);
    }
    function ajouterNote($note){
        $this->notes [] = $note;
        var_dump($note);
    }
    function afficherNotes(){
        foreach($this->notes as $note){
            var_dump($note);
        }
    }
    function calculerMoyenne(){
        $notesCount = count($this->notes);
        $total = 0;
    foreach($this->notes as $note){
        $total = $total + $note->getValeur();
    }
      $moyenne = $total /$notesCount;
      var_dump($moyenne);
    
    }
}