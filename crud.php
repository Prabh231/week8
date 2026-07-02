<?php
require_once 'database.php';
/**
 * The extends keyword means the 'crud' class inherits (copies)
 * all the traits and properties of database class
 */
class crud extends database{
    public function __construct(){
        parent::__construct();
    }
    public function getData($query){
        $result = $this->connection->query($query);
        if($result==false){
            return false;
        }
        $rows = array();
        /**
         * fetch_assoc grabs one row of data at a time as a associative array
         */
        while($row =$result->fetch_assoc()){
            $rows[]=$row;
        }
        return $rows;
    }

    public function execute($query){
        $result=$this->connection->query($query);
        if($result==false){
            echo "Error:Connot execute the command";
            return false;
        }
        else{
            return true;
        }
    
    }
    /**
     * why do this?
     * this func cleans user input before ptting in database
     */
    public function escape_string($value){
        return $this->connection->real_escape_string($value);
        }
}
?>