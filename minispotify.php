<?php

abstract class Account
{
    protected $username;
    protected $plan;

    public function __construct($username, $plan)
    {
        $this->username = $username;
        $this->plan = $plan;
    }

    public function getUsername()
    {
        return $this->username;
    }

    public function getPlan()
    {
        return $this->plan;
    }

    abstract public function Plan();
}

class Premium extends Account
{
    public function Plan()
    {
        return "Premium Plan: Walang bitin dahil ad-free, quality kahit offline listening, at marami pang iba!.";
    }
}

class Free extends Account
{
    public function Plan()
    {
        return "Free Plan: Listen with ads, yung tipong relapse time na biglang may ads.";
    }
}

interface Playable
{
    public function play();
    public function pause();
}

class Song implements Playable
{
    public function play()
    {
        return "Now Playing. ..";
    }

    public function pause()
    {
        return "Paused...";
    }
}

$useracc1 = new Premium("mrjamsss", "Premium");
$song1 = new Song();

echo "Username: " . $useracc1->getUsername() . "<br>Plan: " . $useracc1->getPlan() . "<br>" . $song1->play();

$useracc2 = new Free("jojo", "Free");
$song2 = new Song();

echo "<br> <br>Username: " . $useracc2->getUsername() . "<br>Plan: " . $useracc2->getPlan() . "<br>" . $song2->pause();
