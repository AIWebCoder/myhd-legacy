<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Hdcontacthastype
 *
 * @ORM\Table(name="hdcontacthastype")
 * @ORM\Entity
 */
class Hdcontacthastype
{
    /**
     * @var integer
     *
     * @ORM\Column(name="id", type="integer", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $id;

    /**
     * @var integer
     *
     * @ORM\Column(name="idtype", type="integer", nullable=false)
     */
    private $idtype;

    /**
     * @var integer
     *
     * @ORM\Column(name="idcontact", type="bigint", nullable=false)
     */
    private $idcontact;



    /**
     * Get id
     *
     * @return integer
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * Set idtype
     *
     * @param integer $idtype
     *
     * @return Hdcontacthastype
     */
    public function setIdtype($idtype)
    {
        $this->idtype = $idtype;

        return $this;
    }

    /**
     * Get idtype
     *
     * @return integer
     */
    public function getIdtype()
    {
        return $this->idtype;
    }

    /**
     * Set idcontact
     *
     * @param integer $idcontact
     *
     * @return Hdcontacthastype
     */
    public function setIdcontact($idcontact)
    {
        $this->idcontact = $idcontact;

        return $this;
    }

    /**
     * Get idcontact
     *
     * @return integer
     */
    public function getIdcontact()
    {
        return $this->idcontact;
    }
}
