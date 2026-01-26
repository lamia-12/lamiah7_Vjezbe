<?php
//zadatak 1 Klasa + svojstvo + ispis
echo "zadatak 1";echo "<br>";
class Boja{
    public $naziv;
}
$b=new Boja();
$b->naziv="crvena";
echo "Boja je: " . $b->naziv;
echo "<br>";echo "<br>";


//zadatak2 Više svojstava
echo "zadatak 2";echo "<br>";
class Igrac{
    public $ime;
    public $bodovi;
    public $zivoti;
}
$igrac1=new Igrac();
$igrac1->ime="Player1";
$igrac1->bodovi=100;
$igrac1->zivoti=3;
echo $igrac1->ime . " ima " . $igrac1->bodovi . " bodova";
echo "<br>";

$igrac2=new Igrac();
$igrac2->ime="Player2";
$igrac2->bodovi=70;
echo $igrac2->ime . " ima " . $igrac2->bodovi . " bodova";
echo "<br>";echo "<br>";


//zadatak 3 Svojstvo + metoda + $this
echo "zadatak 3";echo "<br>";
class Krug{
    public $radius;
    public function opseg(){
        return 2*3.14*$this->radius;
    }

    public function povrsina(){
        return 3.14*$this->radius*$this->radius;
    }
}
$k=new Krug();
$k->radius=5;
echo "Opseg: " . $k->opseg();
echo " Površina: " . $k->povrsina();
echo "<br>";

$k2=new Krug();
$k2->radius=5.4;
echo "Opseg: " . $k2->opseg();
echo " Površina: " . $k2->povrsina();
echo "<br>";echo "<br>";


//zadatak 4 Konstruktor
echo "zadatak 4";echo "<br>";
class Knjiga {
    public $naslov;
    public $autor;
    public $stranica;

    public function __construct($naslov, $autor, $stranica) {
        $this->naslov = $naslov;
        $this->autor = $autor;
        $this->stranica = $stranica;
    }

    public function info() {
        return $this->naslov . " - " . $this->autor;
    }
}
$knjiga1 = new Knjiga("Harry Potter", "J.K. Rowling", 350);
$knjiga2 = new Knjiga("Gospodar prstenova", "Tolkien", 500);

echo $knjiga1->info();
echo "<br>";
echo $knjiga2->info();echo "<br>";echo "<br>";

//zadatak 5 Private + getter/setter
echo "zadatak 5";echo "<br>";
?>