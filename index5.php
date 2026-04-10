<?php
class Parol{
    private $parol;
    public $yangi;
    public $kiritilgan;
    public function setParol($yangi){
        $this->parol=md5($yangi);
    }
    public function tekshirish($kiritilgan){
        $this->kiritilgan=$kiritilgan;
        $this->parol;
        if (md5($kiritilgan)==$this->parol){
            return "Parol togri";
        } else{
            return "No'togri";
        }
    }
}
$password=new Parol();
$password->setParol("1990abdulatif");
$a=$password->tekshirish("1990abdulatif");
echo $a;
?>