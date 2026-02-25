<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Modelbat
 *
 * @ORM\Table(name="modelbat", indexes={@ORM\Index(name="idFkModel", columns={"idFkModel", "idFkMedia", "idFkJob"})})
 * @ORM\Entity
 */
class Modelbat
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idModelBat", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idmodelbat;

    /**
     * @var integer
     *
     * @ORM\Column(name="idFkModel", type="bigint", nullable=true)
     */
    private $idfkmodel;

    /**
     * @var integer
     *
     * @ORM\Column(name="idFkMedia", type="bigint", nullable=true)
     */
    private $idfkmedia;

    /**
     * @var integer
     *
     * @ORM\Column(name="idFkJob", type="bigint", nullable=true)
     */
    private $idfkjob;

    /**
     * @var integer
     *
     * @ORM\Column(name="versionBat", type="integer", nullable=false)
     */
    private $versionbat;



    /**
     * Get idmodelbat
     *
     * @return integer
     */
    public function getIdmodelbat()
    {
        return $this->idmodelbat;
    }

    /**
     * Set idfkmodel
     *
     * @param integer $idfkmodel
     *
     * @return Modelbat
     */
    public function setIdfkmodel($idfkmodel)
    {
        $this->idfkmodel = $idfkmodel;

        return $this;
    }

    /**
     * Get idfkmodel
     *
     * @return integer
     */
    public function getIdfkmodel()
    {
        return $this->idfkmodel;
    }

    /**
     * Set idfkmedia
     *
     * @param integer $idfkmedia
     *
     * @return Modelbat
     */
    public function setIdfkmedia($idfkmedia)
    {
        $this->idfkmedia = $idfkmedia;

        return $this;
    }

    /**
     * Get idfkmedia
     *
     * @return integer
     */
    public function getIdfkmedia()
    {
        return $this->idfkmedia;
    }

    /**
     * Set idfkjob
     *
     * @param integer $idfkjob
     *
     * @return Modelbat
     */
    public function setIdfkjob($idfkjob)
    {
        $this->idfkjob = $idfkjob;

        return $this;
    }

    /**
     * Get idfkjob
     *
     * @return integer
     */
    public function getIdfkjob()
    {
        return $this->idfkjob;
    }

    /**
     * Set versionbat
     *
     * @param integer $versionbat
     *
     * @return Modelbat
     */
    public function setVersionbat($versionbat)
    {
        $this->versionbat = $versionbat;

        return $this;
    }

    /**
     * Get versionbat
     *
     * @return integer
     */
    public function getVersionbat()
    {
        return $this->versionbat;
    }
}
