<?php
class Account {
    public $number;
    public $type;
    public $balance;

    public function __construct(string $number, string $type, float $balance) {
        $this->number = $number;
        $this->type = $type;
        $this->balance = $balance;
    }
}
?>