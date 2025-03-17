<?php

class Matches {
    private Team $home;
    private Team $away;

    public function __construct(Team $home, Team $away) {
        $this->home = $home;
        $this->away = $away;
    }

    public function play() {
        $homeGoals = rand(0, $this->home->strength);
        $awayGoals = rand(0, $this->away->strength);

        $this->home->addMatchResult($homeGoals, $awayGoals);
        $this->away->addMatchResult($awayGoals, $homeGoals);

        return "{$this->home->name} $homeGoals - $awayGoals {$this->away->name}";
    }
}
