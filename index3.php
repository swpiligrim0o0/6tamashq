<?php 
class Bank{
    private $balans=500000;
    public $qoshmiqdor;
    public $yechmiqdor;
    public function getBalans(){
        return $this->balans;
    }
    public function setBalans($balans){
        $this->balans=$balans;
    }
    public function qoshish($qoshmiqdor){
        $this->balans+=$qoshmiqdor;
    }
    public function yechish($yechmiqdor){
        if ($this->balans<$yechmiqdor) {
            echo "Balansda yetarli mablag' mavjud emas.";
        } else {
            $this->balans-=$yechmiqdor;
        }
    }
}
$Balans=new Bank();
$bal=$Balans->getBalans();
echo "Balans: $bal so'm "
?>