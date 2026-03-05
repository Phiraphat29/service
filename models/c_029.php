<?php
// model class for c_029 table
class C_029
{
    //* Variable Declaration 
    // variable for connection
    private $connDB;

    // variable that represent the table name
    public $id;
    public $taskName;
    public $taskDetail;
    public $taskStatus;
    public $createdAt;

    // miscellaneous variable
    public $msg;

    //* Constructor
    public function __construct($connDB)
    {
        $this->connDB = $connDB;
    }

    //* CRUD Function
    // function to get all task from c_029 table
    public function getAllTask()
    {
        // define query
        $query = "SELECT * FROM c_029_tb ORDER BY createAt DESC";
        // prepare query
        $stmt = $this->connDB->prepare($query);
        // execute query
        $stmt->execute();
        // return result
        return $stmt;
    }
}
