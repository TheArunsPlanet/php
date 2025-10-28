<?php
require_once 'Model.php';

class Post extends Model {
    private $title;
    private $content;
    private $author;
    private $comments = [];

    public function __construct($title, $content, Author $author) {
        $this->title = $title;
        $this->content = $content;
        $this->author = $author;
        $author->addPost($this);
    }

    public function getTitle() {
        return $this->title;
    }

    public function getContent() {
        return $this->content;
    }

    public function getAuthor() {
        return $this->author;
    }

    public function addComment(Comment $comment) {
        $this->comments[] = $comment;
    }

    public function getComments() {
        return $this->comments;
    }

    public function save() {
        echo "Post '{$this->title}' saved!<br>";
    }
}
