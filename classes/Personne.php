<?php
require_once  "./autoload.php";
abstract class Personne{
 private $id;
 private $nom;
 private $prénom;
 function __construct($nom , $prénom)
 { 
    $this->id = $this->id + 1;
    $this->nom = $nom;
    $this->prénom = $prénom;
 }
 function setName($nom){
    $this->nom = $nom;
 }
 function setPrénom($prénom){
    $this->prénom = $prénom;
 }
 function getNom(){
    return $this->nom;
 }
 function getPrénom(){
    return $this->prénom;
 }
}