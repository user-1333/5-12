<?php

interface Media {
    public function play();
}

class Music implements Media {
    private string $songTitle;

    public function __construct(string $songTitle) {
        $this->songTitle = $songTitle;
    }

    public function play() {
        echo "{$this->songTitle}を再生中\n";
    }
}

class Video implements Media {
    private string $videoTitle;

    public function __construct(string $videoTitle) {
        $this->videoTitle = $videoTitle;
    }

    public function play() {
        echo "{$this->videoTitle}を再生中\n";
    }
}

class Podcast implements Media {
    private string $episodeTitle;

    public function __construct(string $episodeTitle) {
        $this->episodeTitle = $episodeTitle;
    }

    public function play() {
        echo "ポッドキャストの{$this->episodeTitle}を再生中\n";
    }
}

// 動作確認
$music = new Music("test");
$video = new Video("test");
$podcast = new Podcast("test");

$music->play();
$video->play();
$podcast->play();
