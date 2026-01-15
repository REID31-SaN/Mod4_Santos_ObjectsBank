<!-- SANTOS Jeorge Andrei Benedict Manito
WD-201
15/01/26 -->

<?php
class Account {
    public int $number;
    public string $type;
    public float $balance;

    public function __construct(
        int $number = 0,
        string $type = 'Checking',
        float $balance = 0.0
    ) {
        $this->number = $number;
        $this->type = $type;
        $this->balance = $balance;
    }

    public function deposit(float $amount): float {
        $this->balance += $amount;
        return $this->balance;
    }

    public function withdraw(float $amount): float {
        $this->balance -= $amount;
        return $this->balance;
    }
}
