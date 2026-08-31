<?php 
class commande extends AbstractEntity{
    private int $id;
    private float $prix_final;
    private string  $reduction_appliquee;
    

    public function __construct(int $id,string $prix_finalprix,string $reduction_appliquee,)
    {
       $this->id=$id; 
       
    }
}