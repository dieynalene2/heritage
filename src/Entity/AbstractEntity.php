<?php
 abstract class AbstractEntity{
    private int $id;
    private string $date_création;


    public function __construct(int $id,string $date_création)
    {
    $this->id=$id;
    $this->date_création=$date_création;
    }

    public function getId(){

    }
    public function getdate(){}

    public function setId(){}
    public function setDate(){}
}