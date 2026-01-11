<?php
class  Validator
{
    public static $email_regex = "/^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/";
    public static $name_regex = "/^[A-Za-z ]+$/";
    public static $phone_regex = "/^[0-9+\-\s]+$/";


    public static function emailValidation($email)
    {



        if (empty($email)) {
           
           return false;
        } elseif (!preg_match(self::$email_regex, $email)) {
            return false;
        }

        return true;
    }

    public static function nameValidation($first_name)
    {

        $isValid = true;

        if (empty($first_name)) {
            echo "name is required" . "\n";
            $isValid = false;
        } elseif (!preg_match(self::$name_regex, $first_name)) {
            echo "name must contain only letters" . "\n";
            $isValid = false;
        }

        return $isValid;
    }




    public static function phoneValidation($phone)
    {

        $isValid = true;

        if (empty($phone)) {
            echo "phone number is required" . "\n";
            $isValid = false;
        } elseif (!preg_match(self::$phone_regex, $phone)) {
            echo "invalid phone number" . "\n";
            $isValid = false;
        }

        return $isValid;
    }

    public static function ageValidation($age)
    {

        $isValid = true;

        if (empty($age)) {
            echo "age is required" . "\n";
            $isValid = false;
        } elseif (!is_numeric($age)) {
            echo "age must be a number" . "\n";
            $isValid = false;
        }

        return $isValid;
    }

    public static function genderValidation($gender)
    {

       

        if (empty($gender)) {
    
           return   false;
        } elseif ($gender !== "male" && $gender !== "female") {
            return false ;
            
        }else{
            return true ;
        }


    }

    // public static function passwordValidation($password)
    // {
    //     if (empty($password)) {
    //         return false ; 
    //     }elseif(strlen($password) < 4){
    //         return false ; 
    //     }
    //     return true ; 
    // }
}
