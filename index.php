<?php
trait Calculator
{
public function sum($a, $b) {
  return $a + $b;
}

public function sub($a, $b) {
  return $a - $b;
}

public function mul($a, $b) {
  return $a * $b;
}

public function div($a, $b) {
  return $a / $b;
}

public function sqr($a){
  return sqrt($a);
}
}


class Rettangolo{

    use Calculator;

    public $base;
    public $altezza;

    public function __construct($b , $h){
        $this->base = $b;
        $this->altezza = $h;
    }


    public function Area(){

        return $this->mul($this->base , $this->altezza);
    }


    public function Perimetro (){

        $sum = $this->sum($this->base , $this->altezza);
        $result = $this->mul($sum , 2);

        return $result;

    }
 

    public function Diagonale(){
        $base = $this-> base**2;
        $altezza = $this->altezza**2;
        
        $sum = $this->sum($base , $altezza);

        $result = $this->sqr($sum);

        return $result;

    }
}

$dati = new Rettangolo(4 , 7);

echo $dati->Area() . "\n";
echo $dati->Perimetro() . "\n";
echo $dati->Diagonale() . "\n";
