<?php

class WorkDays
{


    private $id;
    private $sunday;
    private $monday;
    private $tuesday;
    private $wednesday;
    private $thursday;
    private $friday;
    private $saturday;
    private $Cliente;
    private $Empresa;
    private $created_at;
    private $modified_at;

    private $db;

    public function __construct()
    {
        $this->db = Connection::connectSA();
    }


    public function getId()
    {
        return $this->id;
    }

    public function setId($id)
    {
        $this->id = $id;
    }

    public function getSunday()
    {
        return $this->sunday;
    }

    public function setSunday($sunday)
    {
        $this->sunday = $sunday;
    }

    public function getMonday()
    {
        return $this->monday;
    }

    public function setMonday($monday)
    {
        $this->monday = $monday;
    }

    public function getTuesday()
    {
        return $this->tuesday;
    }

    public function setTuesday($tuesday)
    {
        $this->tuesday = $tuesday;
    }

    public function getWednesday()
    {
        return $this->wednesday;
    }

    public function setWednesday($wednesday)
    {
        $this->wednesday = $wednesday;
    }

    public function getThursday()
    {
        return $this->thursday;
    }

    public function setThursday($thursday)
    {
        $this->thursday = $thursday;
    }

    public function getFriday()
    {
        return $this->friday;
    }

    public function setFriday($friday)
    {
        $this->friday = $friday;
    }

    public function getSaturday()
    {
        return $this->saturday;
    }

    public function setSaturday($saturday)
    {
        $this->saturday = $saturday;
    }

    public function getCliente()
    {
        return $this->Cliente;
    }

    public function setCliente($Cliente)
    {
        $this->Cliente = $Cliente;
    }

    public function getEmpresa()
    {
        return $this->Empresa;
    }

    public function setEmpresa($Empresa)
    {
        $this->Empresa = $Empresa;
    }

    public function getCreated_at()
    {
        return $this->created_at;
    }

    public function setCreated_at($created_at)
    {
        $this->created_at = $created_at;
    }

    public function getModified_at()
    {
        return $this->modified_at;
    }

    public function setModified_at($modified_at)
    {
        $this->modified_at = $modified_at;
    }


    public function getWorkDaysByCliente()
    {
        $Cliente = $this->getCliente();
        $id = $this->getId();
        $stmt = $this->db->prepare("SELECT * FROM root.work_days WHERE Cliente=:Cliente and id=:id");
        $stmt->bindParam(":Cliente", $Cliente, PDO::PARAM_INT);
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);

        $stmt->execute();
        $fetch = $stmt->fetchAll();
        return $fetch;
    }
    public function getWorkDaysByCliente2()
    {
        $Cliente = $this->getCliente();
        $stmt = $this->db->prepare("SELECT * FROM root.work_days WHERE Cliente=:Cliente and status=1");
        $stmt->bindParam(":Cliente", $Cliente, PDO::PARAM_INT);

        $stmt->execute();
        $fetch = $stmt->fetchAll();
        return $fetch;
    }
    public function save()
    {
        $result = false;
        $sunday = $this->getSunday();
        $monday = $this->getMonday();
        $tuesday = $this->getTuesday();
        $wednesday = $this->getWednesday();
        $thursday = $this->getThursday();
        $friday = $this->getFriday();
        $saturday = $this->getSaturday();
        $Cliente = $this->getCliente();
        $Empresa = $this->getEmpresa();


        $stmt = $this->db->prepare("INSERT INTO root.work_days (sunday, monday, tuesday, wednesday, thursday, friday, saturday, Cliente, Empresa, created_at, modified_at) VALUES (:sunday, :monday, :tuesday, :wednesday, :thursday, :friday, :saturday, :Cliente, :Empresa, GETDATE(), GETDATE())");
        $stmt->bindParam(":sunday", $sunday, PDO::PARAM_INT);
        $stmt->bindParam(":monday", $monday, PDO::PARAM_INT);
        $stmt->bindParam(":tuesday", $tuesday, PDO::PARAM_INT);
        $stmt->bindParam(":wednesday", $wednesday, PDO::PARAM_INT);
        $stmt->bindParam(":thursday", $thursday, PDO::PARAM_INT);
        $stmt->bindParam(":friday", $friday, PDO::PARAM_INT);
        $stmt->bindParam(":saturday", $saturday, PDO::PARAM_INT);
        $stmt->bindParam(":Cliente", $Cliente, PDO::PARAM_INT);
        $stmt->bindParam(":Empresa", $Empresa, PDO::PARAM_INT);
        $flag = $stmt->execute();

        if ($flag) {
            $result = true;
            $this->setID($this->db->lastInsertId());
        }
        return $result;
    }


    public function update()
    {
        $result = false;

        $id = $this->getId();
        $sunday = $this->getSunday();
        $monday = $this->getMonday();
        $tuesday = $this->getTuesday();
        $wednesday = $this->getWednesday();
        $thursday = $this->getThursday();
        $friday = $this->getFriday();
        $saturday = $this->getSaturday();
        $Cliente = $this->getCliente();
        $Empresa = $this->getEmpresa();

        $stmt = $this->db->prepare("UPDATE root.work_days SET sunday=:sunday, monday=:monday, tuesday=:tuesday, wednesday=:wednesday, thursday=:thursday, friday=:friday, saturday=:saturday, Empresa=:Empresa, modified_at=GETDATE() WHERE Cliente=:Cliente");
        $stmt->bindParam(":sunday", $sunday, PDO::PARAM_INT);
        $stmt->bindParam(":monday", $monday, PDO::PARAM_INT);
        $stmt->bindParam(":tuesday", $tuesday, PDO::PARAM_INT);
        $stmt->bindParam(":wednesday", $wednesday, PDO::PARAM_INT);
        $stmt->bindParam(":thursday", $thursday, PDO::PARAM_INT);
        $stmt->bindParam(":friday", $friday, PDO::PARAM_INT);
        $stmt->bindParam(":saturday", $saturday, PDO::PARAM_INT);
        $stmt->bindParam(":Cliente", $Cliente, PDO::PARAM_INT);
        $stmt->bindParam(":Empresa", $Empresa, PDO::PARAM_INT);
        $flag = $stmt->execute();

        if ($flag) {
            $result = true;
        }
        return $result;
    }

    public function getOne()
    {
        $id = $this->getId();

        $stmt = $this->db->prepare("SELECT * FROM root.work_days WHERE id=:id");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch;
    }

    public function getOneByCliente()
    {
        $Cliente = $this->getCliente();

        $stmt = $this->db->prepare("SELECT * FROM root.work_days WHERE Cliente=:Cliente");
        $stmt->bindParam(":Cliente", $Cliente, PDO::PARAM_INT);
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch;
    }
	    public function getOneByClienteAndEmployee() {
        $Cliente = $this->getCliente();
        $id=$this->getId();
        $stmt = $this->db->prepare("SELECT * FROM root.work_days WHERE status=1 AND Cliente=:Cliente and id=:id");
        $stmt->bindParam(":Cliente", $Cliente, PDO::PARAM_INT);
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);

        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch;
    }
}
