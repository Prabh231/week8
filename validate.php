<?php
 class validate{
    public function checkEmpty($data,$fields){
        $msg=null;
        foreach($fields as $value){
            if(empty($data[$value])){
                $msg .= "<p>$value field empty</p>";
            }
        }
        return $msg;
    }
    /**
     * check to see if the provide age contain only numbs using preg_match
     */
    public function validAge($age){
        /**
         * preg_match uses regular expression to look for text patterns
         * "/^[0-9]+$/" means 
         * ^starts at beginning of text
         * [0-9] must match one or more digits
         * $must end right after those digits
         */
        if(preg_match("/^[0-9]+$/",$age)){
            return true;
        }
        else{
            return false;
        }
    }
    public function validEmail($email){
        /**
         * filter_var is a built in php func to sanitize or validate data
         * FILTER_VALIDATED_EMAIL is a built in php constant (a type of globzl flag)
         */
        if(filter_var($email,FILTER_VALIDATE_EMAIL)){
            return true;
        }
        else{
            return false;
        }
    }
 }
?>