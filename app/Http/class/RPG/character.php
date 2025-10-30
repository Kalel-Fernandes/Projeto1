<?php
/* Classe Abstrata Personagem */

abstract class Characters {
    private string $name;
    private int $hp;
    private int $power;

    public function __construct(string $name, int $hp, int $power) {
        $this->name = $name;
        $this->hp = $hp;
        $this->power = $power;
    }

    abstract public function atack():string;
    
    public function reciveDamage(int $damage):string {
        $this->hp -= $damage;
        if ($this->hp <= 0) {
            return "O Personagem" .$this->name. "Foi derrotado.";
        }
        return "O Personagem" .$this->name. "recebeu" .$damage. "Vida atual:" .$this->hp;
    }

    public function getName():string {
        return $this->name;
    }

}
?>

