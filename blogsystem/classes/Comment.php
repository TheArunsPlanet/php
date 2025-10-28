<?php
require_once 'Model.php';

class Comment extends Model {
    private $content;
    private $author;
    private $post;

    public function __construct($content, Author $author, Post $post) {
        $this->content = $content;
        $this->author = $author;
        $this->post = $post;

        $post->addComment($this);
        $author->addComment($this);
    }

    public function getContent() {
        return $this->content;
    }

    public function getAuthor() {
        return $this->author;
    }

    public function save() {
        echo "Comment by {$this->author->getName()} saved!<br>";
    }
}
