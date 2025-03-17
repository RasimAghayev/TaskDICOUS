<?php
class League {
    private array $teams = [];
    private array $matches = [];

    public function addTeam(Team $team) {
        $this->teams[] = $team;
    }

    public function scheduleMatches() {
        foreach ($this->teams as $home) {
            foreach ($this->teams as $away) {
                if ($home !== $away) {
                    $this->matches[] = new Matches($home, $away);
                }
            }
        }
    }

    public function playMatches() {
        foreach ($this->matches as $match) {
            echo $match->play() . "<br>";
        }
    }

    public function getStandings() {
        usort($this->teams, fn($a, $b) => $b->points - $a->points);
        foreach ($this->teams as $team) {
            echo "{$team->name}: {$team->points} points, Goal Diff: " . 
                 ($team->goalsFor - $team->goalsAgainst) . "<br>";
        }
    }
}
