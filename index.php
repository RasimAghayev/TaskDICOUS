<?php
require 'classes/Team.php';
require 'classes/Matches.php';
require 'classes/League.php';

$league = new League();
$league->addTeam(new Team("Team A", 5));
$league->addTeam(new Team("Team B", 3));
$league->addTeam(new Team("Team C", 4));
$league->addTeam(new Team("Team D", 2));

$league->scheduleMatches();
$league->playMatches();
echo "<h3>Final Standings</h3>";
$league->getStandings();
