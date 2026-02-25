<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * HdProcessingBackground
 *
 * @ORM\Table(name="hd_processing_background")
 * @ORM\Entity
 */
class HdProcessingBackground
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
     * @var \DateTime
     *
     * @ORM\Column(name="dateCreation", type="datetime", nullable=true)
     */
    private $datecreation;

    /**
     * @var boolean
     *
     * @ORM\Column(name="statusProcess", type="boolean", nullable=false)
     */
    private $statusprocess = '0';

    /**
     * @var integer
     *
     * @ORM\Column(name="tentative", type="integer", nullable=false)
     */
    private $tentative = '0';

    /**
     * @var integer
     *
     * @ORM\Column(name="newQte", type="bigint", nullable=true)
     */
    private $newqte;

    /**
     * @var boolean
     *
     * @ORM\Column(name="isVariante", type="boolean", nullable=false)
     */
    private $isvariante = '1';

    /**
     * @var integer
     *
     * @ORM\Column(name="idParentDevis", type="bigint", nullable=true)
     */
    private $idparentdevis;

    /**
     * @var integer
     *
     * @ORM\Column(name="idFkUser", type="bigint", nullable=true)
     */
    private $idfkuser;

    /**
     * @var boolean
     *
     * @ORM\Column(name="successProcess", type="boolean", nullable=false)
     */
    private $successprocess = '0';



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
     * Set datecreation
     *
     * @param \DateTime $datecreation
     *
     * @return HdProcessingBackground
     */
    public function setDatecreation($datecreation)
    {
        $this->datecreation = $datecreation;

        return $this;
    }

    /**
     * Get datecreation
     *
     * @return \DateTime
     */
    public function getDatecreation()
    {
        return $this->datecreation;
    }

    /**
     * Set statusprocess
     *
     * @param boolean $statusprocess
     *
     * @return HdProcessingBackground
     */
    public function setStatusprocess($statusprocess)
    {
        $this->statusprocess = $statusprocess;

        return $this;
    }

    /**
     * Get statusprocess
     *
     * @return boolean
     */
    public function getStatusprocess()
    {
        return $this->statusprocess;
    }

    /**
     * Set tentative
     *
     * @param integer $tentative
     *
     * @return HdProcessingBackground
     */
    public function setTentative($tentative)
    {
        $this->tentative = $tentative;

        return $this;
    }

    /**
     * Get tentative
     *
     * @return integer
     */
    public function getTentative()
    {
        return $this->tentative;
    }

    /**
     * Set newqte
     *
     * @param integer $newqte
     *
     * @return HdProcessingBackground
     */
    public function setNewqte($newqte)
    {
        $this->newqte = $newqte;

        return $this;
    }

    /**
     * Get newqte
     *
     * @return integer
     */
    public function getNewqte()
    {
        return $this->newqte;
    }

    /**
     * Set isvariante
     *
     * @param boolean $isvariante
     *
     * @return HdProcessingBackground
     */
    public function setIsvariante($isvariante)
    {
        $this->isvariante = $isvariante;

        return $this;
    }

    /**
     * Get isvariante
     *
     * @return boolean
     */
    public function getIsvariante()
    {
        return $this->isvariante;
    }

    /**
     * Set idparentdevis
     *
     * @param integer $idparentdevis
     *
     * @return HdProcessingBackground
     */
    public function setIdparentdevis($idparentdevis)
    {
        $this->idparentdevis = $idparentdevis;

        return $this;
    }

    /**
     * Get idparentdevis
     *
     * @return integer
     */
    public function getIdparentdevis()
    {
        return $this->idparentdevis;
    }

    /**
     * Set idfkuser
     *
     * @param integer $idfkuser
     *
     * @return HdProcessingBackground
     */
    public function setIdfkuser($idfkuser)
    {
        $this->idfkuser = $idfkuser;

        return $this;
    }

    /**
     * Get idfkuser
     *
     * @return integer
     */
    public function getIdfkuser()
    {
        return $this->idfkuser;
    }

    /**
     * Set successprocess
     *
     * @param boolean $successprocess
     *
     * @return HdProcessingBackground
     */
    public function setSuccessprocess($successprocess)
    {
        $this->successprocess = $successprocess;

        return $this;
    }

    /**
     * Get successprocess
     *
     * @return boolean
     */
    public function getSuccessprocess()
    {
        return $this->successprocess;
    }
}
