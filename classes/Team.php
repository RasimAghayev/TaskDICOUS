<?php

class Team {
    public string $name;
    public int $strength;
    public int $points = 0;
    public int $goalsFor = 0;
    public int $goalsAgainst = 0;

    public function __construct(string $name, int $strength) {
        $this->name = $name;
        $this->strength = $strength;
    }
    
    public function addMatchResult(int $scored, int $conceded) {
        $this->goalsFor += $scored;
        $this->goalsAgainst += $conceded;
        if ($scored > $conceded) {
            $this->points += 3;
        } elseif ($scored === $conceded) {
            $this->points += 1;
        }
    }
}
