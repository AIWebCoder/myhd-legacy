<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * HdTacheEvent
 *
 * @ORM\Table(name="hd_tache_event")
 * @ORM\Entity
 */
class HdTacheEvent
{
    /**
     * @var integer
     *
     * @ORM\Column(name="id", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $id;

    /**
     * @var string
     *
     * @ORM\Column(name="type", type="string", length=55, nullable=false)
     */
    private $type;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="dateEvent", type="datetime", nullable=false)
     */
    private $dateevent;

    /**
     * @var string
     *
     * @ORM\Column(name="sujet", type="text", length=65535, nullable=false)
     */
    private $sujet;

    /**
     * @var integer
     *
     * @ORM\Column(name="id_tache", type="integer", nullable=false)
     */
    private $idTache;

    /**
     * @var integer
     *
     * @ORM\Column(name="id_user", type="integer", nullable=false)
     */
    private $idUser;

    /**
     * @var integer
     *
     * @ORM\Column(name="id_devis", type="integer", nullable=true)
     */
    private $idDevis;

    /**
     * @var integer
     *
     * @ORM\Column(name="id_job", type="integer", nullable=true)
     */
    private $idJob;

    /**
     * @var integer
     *
     * @ORM\Column(name="id_customer", type="integer", nullable=true)
     */
    private $idCustomer;

    /**
     * @var integer
     *
     * @ORM\Column(name="id_contact", type="integer", nullable=true)
     */
    private $idContact;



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
     * Set type
     *
     * @param string $type
     *
     * @return HdTacheEvent
     */
    public function setType($type)
    {
        $this->type = $type;

        return $this;
    }

    /**
     * Get type
     *
     * @return string
     */
    public function getType()
    {
        return $this->type;
    }

    /**
     * Set dateevent
     *
     * @param \DateTime $dateevent
     *
     * @return HdTacheEvent
     */
    public function setDateevent($dateevent)
    {
        $this->dateevent = $dateevent;

        return $this;
    }

    /**
     * Get dateevent
     *
     * @return \DateTime
     */
    public function getDateevent()
    {
        return $this->dateevent;
    }

    /**
     * Set sujet
     *
     * @param string $sujet
     *
     * @return HdTacheEvent
     */
    public function setSujet($sujet)
    {
        $this->sujet = $sujet;

        return $this;
    }

    /**
     * Get sujet
     *
     * @return string
     */
    public function getSujet()
    {
        return $this->sujet;
    }

    /**
     * Set idTache
     *
     * @param integer $idTache
     *
     * @return HdTacheEvent
     */
    public function setIdTache($idTache)
    {
        $this->idTache = $idTache;

        return $this;
    }

    /**
     * Get idTache
     *
     * @return integer
     */
    public function getIdTache()
    {
        return $this->idTache;
    }

    /**
     * Set idUser
     *
     * @param integer $idUser
     *
     * @return HdTacheEvent
     */
    public function setIdUser($idUser)
    {
        $this->idUser = $idUser;

        return $this;
    }

    /**
     * Get idUser
     *
     * @return integer
     */
    public function getIdUser()
    {
        return $this->idUser;
    }

    /**
     * Set idDevis
     *
     * @param integer $idDevis
     *
     * @return HdTacheEvent
     */
    public function setIdDevis($idDevis)
    {
        $this->idDevis = $idDevis;

        return $this;
    }

    /**
     * Get idDevis
     *
     * @return integer
     */
    public function getIdDevis()
    {
        return $this->idDevis;
    }

    /**
     * Set idJob
     *
     * @param integer $idJob
     *
     * @return HdTacheEvent
     */
    public function setIdJob($idJob)
    {
        $this->idJob = $idJob;

        return $this;
    }

    /**
     * Get idJob
     *
     * @return integer
     */
    public function getIdJob()
    {
        return $this->idJob;
    }

    /**
     * Set idCustomer
     *
     * @param integer $idCustomer
     *
     * @return HdTacheEvent
     */
    public function setIdCustomer($idCustomer)
    {
        $this->idCustomer = $idCustomer;

        return $this;
    }

    /**
     * Get idCustomer
     *
     * @return integer
     */
    public function getIdCustomer()
    {
        return $this->idCustomer;
    }

    /**
     * Set idContact
     *
     * @param integer $idContact
     *
     * @return HdTacheEvent
     */
    public function setIdContact($idContact)
    {
        $this->idContact = $idContact;

        return $this;
    }

    /**
     * Get idContact
     *
     * @return integer
     */
    public function getIdContact()
    {
        return $this->idContact;
    }
}
