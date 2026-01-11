<?php 

class User {
    private $first_name ;
    private $last_name ; 
    private $email ; 
    private $password ; 
    private $role;
    private $user_id;
    public function __construct($first_name , $last_name , $email)
    {
        $this->first_name = $first_name;
        $this->last_name = $last_name;
        $this->email = $email ; 
    }

    public function getFirstName(){
        return $this->first_name ;
    }

    public function getLastName(){
        return $this->last_name;
    }

     public function getEmail(){
        return $this->email;
    }

     public function getPasword(){
        return $this->password;
    }

     public function getRole(){
        return $this->role;
    }

     public function getUserId(){
        return $this->user_id;
    }

    public function setPassword($password){
        $this->password = $password;
    }

    public function setRole($role){
        $this->role = $role;
    }

    public function setUserId($user_id){
        $this->user_id = $user_id;
    }

}