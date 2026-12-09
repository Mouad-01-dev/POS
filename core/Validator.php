<?php
// core/Validator.php
// Validation simple des champs (niveau cours)

class Validator
{
    // Nettoyer une chaîne
    public static function nettoyer($valeur)
    {
        if ($valeur === null) {
            return '';
        }
        $valeur = trim($valeur);
        return $valeur;
    }

    // Vérifier champ obligatoire
    public static function obligatoire($valeur)
    {
        return trim((string)$valeur) !== '';
    }

    // Vérifier email
    public static function email($valeur)
    {
        return filter_var($valeur, FILTER_VALIDATE_EMAIL) !== false;
    }

    // Vérifier longueur minimale
    public static function minLongueur($valeur, $min)
    {
        return strlen((string)$valeur) >= $min;
    }

    // Vérifier nombre entier positif
    public static function entierPositif($valeur)
    {
        return ctype_digit((string)$valeur) && (int)$valeur >= 0;
    }

    // Vérifier nombre décimal positif
    public static function decimalPositif($valeur)
    {
        return is_numeric($valeur) && (float)$valeur >= 0;
    }
}
