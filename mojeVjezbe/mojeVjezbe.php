<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
   
</head>
<body>

<?php
//zadatak 1 Najjednostavnija klasa
class Kutija{
    public $boja;
}
$kutija1 = new Kutija();
$kutija1->boja="crvena";
echo $kutija1->boja;
echo "<br>";


class Loptica{
    public $velicina;
}
$loptica1 = new Loptica();
$loptica1->velicina="velika";
echo $loptica1->velicina;
echo "<br>";




//zadatak2 Više svojstava
class mobitel { public $marka; public $model; public $cijena; } 
$moj_mob = new mobitel(); 
$moj_mob->marka = "iphone"; 
$moj_mob->model = "pro max"; 
$moj_mob->cijena = 1000; 
echo $moj_mob->marka . " je " . $moj_mob->model;
echo "<br>";echo "<br>";echo "<br>";


//zadatak3 Prva metoda
class Kalkulator { 
    public function zbroji($a, $b) { 
        return $a + $b; } 
    public function oduzmi($a, $b) { 
        return $a - $b; }
    public function pomnozi($a, $b) { 
        return $a * $b; } 
    public function podijeli($a, $b) { 
        return $a / $b; } } 
    $calc = new Kalkulator(); 
    echo $calc->zbroji(2, 3); echo "<br>";
    echo $calc->oduzmi(2, 4);echo "<br>";
    echo $calc->pomnozi(2, 3);echo "<br>";
    echo $calc->podijeli(2, 4);echo "<br>";echo "<br>";


//zadatak4 Čarobni $this
    class Osobaa { 
        public $ime; 
        public $godine; 
        public function predstaviSe() 
        { 
            return "Ja sam " . $this->ime . " i 
            imam " . $this->godine . " godina."; } } 
        $osoba1 = new Osobaa(); 
        $osoba1->ime = "Ana"; 
        $osoba1->godine = 25; 
        echo $osoba1->predstaviSe();echo "<br>";


        class Proizvod { 
            public $naziv; 
            public $cijena; 
            public function opisProizvoda() 
            { 
                return "Proizvod " . $this->naziv . "  
                košta " . $this->cijena . " kuna."; } } 
            $proizvod1 = new Proizvod(); 
            $proizvod1->naziv = "salama"; 
            $proizvod1->cijena = 25; 
            echo $proizvod1->opisProizvoda();echo "<br>";echo "<br>";


//zadatak5 Konstruktor __construct()
class Auto { 
    public $marka; 
    public $model; 
    public $godina; 
    public function __construct($marka, $model, $godina) 
    { 
        $this->marka = $marka; 
        $this->model = $model; 
        $this->godina = $godina; } 
    public function info() { 
        return $this->marka . " " . $this->model . " (" . $this->godina . ")"; } } 
    $auto1 = new Auto("Fiat", "Punto", 2019); 
    $auto2 = new Auto("BMW", "320", 2021); 
    echo $auto1->info(); echo "<br>";
    echo $auto2->info();echo "<br>";echo "<br>";

   
class Ucenik { 
    public $ime; 
    public $prezime; 
    public $razred; 
    public function __construct($ime, $prezime, $razred) 
    { 
        $this->ime = $ime; 
        $this->prezime = $prezime; 
        $this->razred = $razred; } 
    public function info() { 
        return $this->ime . " " . $this->prezime . " - " . $this->razred ; } } 
    $ucenik1 = new Ucenik("pero", "Peric", '4.rt'); 
    $ucenik2 = new Ucenik("ana", "anic", '2.rt'); 
    echo $ucenik1->info(); echo "<br>";
    echo $ucenik2->info();echo "<br>";echo "<br>";


//zadatak6 Private svojstva
class Korisnik { 
    public $ime; // Svi mogu vidjeti ime private $lozinka; // Nitko ne smije vidjeti lozinku! 
    public function __construct($ime, $lozinka) { 
        $this->ime = $ime; 
        $this->lozinka = $lozinka; } // Samo KLASA može provjeriti lozinku 
        public function provjeriLozinku($unos) { 
            return $this->lozinka === $unos; } }



//zadatak 7 Getter i Setter (Getter=čita privatno svojstvo. Setter=postavlja s validacijom)
class Ucenikk { 
    private $ime; 
    private $ocjena; 
    // GETTER - čita vrijednost 
    public function getIme() { 
        return $this->ime; 
    } 
    // SETTER - postavlja vrijednost 
    public function setIme($ime) { 
        $this->ime = $ime; 
    } 
    // GETTER za ocjenu 
    public function getOcjena() { 
        return $this->ocjena; 
    } 
    // SETTER s VALIDACIJOM! 
    public function setOcjena($ocjena) { 
        if ($ocjena >= 1 && $ocjena <= 5) { 
        $this->ocjena = $ocjena; 
        return true; 
    } 
    return false; 
    // Neispravna ocjena!
    } }



class Osoba { 
    private $dob;  
    public function getDob() { 
        return $this->dob; 
    } 
    public function setDob($dob) { 
        if ($dob > 0 && $dob <= 150) { 
        $this->dob = $dob; 
        return true; 
    } 
    return false; 
    } 
}




//zadatak 8 Nasljeđivanje extends
class Zivotinja { // RODITELJ 
    public $ime; 
    public function __construct($ime) { 
        $this->ime = $ime; 
    } 
    public function jedi() { 
        return $this->ime . " jede. "; } } 
        class Pas extends Zivotinja { // DIJETE - nasljeđuje Zivotinja 
            public $rasa; 
            public function __construct($ime, $rasa) { 
                parent::__construct($ime); // parent::	Poziva nešto od roditelja	
        $this->rasa = $rasa; 
    } 
        // Nova metoda samo za Pas 
        public function laj() { 
            return $this->ime . " laje: Vau vau!"; } } 
            $rex = new Pas("Rex", "Njemački ovčar"); 
            echo $rex->jedi(); 
            // Naslijeđeno od Zivotinja! 
            echo $rex->laj(); // Vlastita metoda

?>
   
</body>
</html>
