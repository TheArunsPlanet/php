<?php

abstract class Model {
    protected $id;

    public function getId() {
        return $this->id;
    }

    abstract public function save();
}
