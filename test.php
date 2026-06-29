<?php
require_once  "autoload.php";
$etudiants = [
new Etudiant("Ahmed", "Ali"),
new Etudiant("Sara", "Karimi")
];
$etudiants[0]->ajouterNote(new Note(16, "PHP"));
$etudiants[0]->ajouterNote(new Note(12, "Java"));
$etudiants[1]->ajouterNote(new Note(8, "PHP"));
$etudiants[1]->ajouterNote(new Note(14, "Java"));
$etudiants[0]->calculerMoyenne();
$etudiants[1]->calculerMoyenne();
/*
[1] Ahmed Ali
PHP : 16 (VALIDE)
Java : 12 (VALIDE)
Moyenne : 14

----------------------------
[2] Sara Karimi
PHP : 8 (AJOURNE)
Java : 14 (VALIDE)
Moyenne : 11
*/