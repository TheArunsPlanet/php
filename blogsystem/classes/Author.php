<?php
require_once 'Model.php';
require_once 'Post.php';
require_once 'Comment.php';

class Author extends Model {
    private $name;
    private $email;
    private $posts = [];
    private $comments = [];

    public function __construct($name, $email) {
        $this->name = $name;
        $this->email = $email;
    }

    public function getName() {
        return $this->name;
    }

    public function addPost(Post $post) {
        $this->posts[] = $post;
    }

    public function addComment(Comment $comment) {
        $this->comments[] = $comment;
    }

    public function save() {
        echo "Author {$this->name} saved!<br>";
    }
}
