<?php
require_once  "./autoload.php";
require_once "./enums/Statut.php";
class Note{
    private $valeur;
    private $matière;
    private status $statut;
    function __construct($valeur , $matière){
    $this->valeur = $valeur;
    $this->matière = $matière;
    if ($valeur >= 10){
      $this->statut = status::VALIDE;
    }
    else{
      $this->statut = status::AJOURNE;
    }
    }
    function getValeur(){
      return $this->valeur;
    }
}