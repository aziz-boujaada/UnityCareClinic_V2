<?php 

interface  BaseRepository {

    public function Insert():void;
    public function Edit($id);
    public function Delete($id):void;
    public function findById($id):bool;
    public function findAll():array;
}