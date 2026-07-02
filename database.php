<?php
class database{
    //replace values with info you received in email
    private $host='yourHost';
    private $username='yourUsername';
    private $password='yourPassword';
    private $database='yourDBname';
    protected $connection;

    /**
     * Constructor Method
     */
    public function __construct(){
        if(!isset($this->connection)){
            $this -> connection = new mysql($this->host, this->username,$this->password,$this->database);
            if(!$this->connection){
                echo '<p>Could not connect to database</p>';
                exit;
            }
        }
        return $this->connection;
    }
}

?>