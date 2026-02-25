<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * HdSigne
 *
 * @ORM\Table(name="hd_signe")
 * @ORM\Entity
 */
class HdSigne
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
     * @ORM\Column(name="iduser", type="integer", nullable=true)
     */
    private $iduser;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="datesigne", type="datetime", nullable=true)
     */
    private $datesigne;

    /**
     * @var string
     *
     * @ORM\Column(name="ip", type="string", length=255, nullable=true)
     */
    private $ip;

    /**
     * @var string
     *
     * @ORM\Column(name="macadresse", type="string", length=255, nullable=true)
     */
    private $macadresse;

    /**
     * @var string
     *
     * @ORM\Column(name="telconfirmation", type="string", length=255, nullable=true)
     */
    private $telconfirmation;

    /**
     * @var string
     *
     * @ORM\Column(name="codeconfirmation", type="string", length=255, nullable=true)
     */
    private $codeconfirmation;

    /**
     * @var string
     *
     * @ORM\Column(name="pathimgsigne", type="string", length=255, nullable=true)
     */
    private $pathimgsigne;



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
     * Set iduser
     *
     * @param integer $iduser
     *
     * @return HdSigne
     */
    public function setIduser($iduser)
    {
        $this->iduser = $iduser;

        return $this;
    }

    /**
     * Get iduser
     *
     * @return integer
     */
    public function getIduser()
    {
        return $this->iduser;
    }

    /**
     * Set datesigne
     *
     * @param \DateTime $datesigne
     *
     * @return HdSigne
     */
    public function setDatesigne($datesigne)
    {
        $this->datesigne = $datesigne;

        return $this;
    }

    /**
     * Get datesigne
     *
     * @return \DateTime
     */
    public function getDatesigne()
    {
        return $this->datesigne;
    }

    /**
     * Set ip
     *
     * @param string $ip
     *
     * @return HdSigne
     */
    public function setIp($ip)
    {
        $this->ip = $ip;

        return $this;
    }

    /**
     * Get ip
     *
     * @return string
     */
    public function getIp()
    {
        return $this->ip;
    }

    /**
     * Set macadresse
     *
     * @param string $macadresse
     *
     * @return HdSigne
     */
    public function setMacadresse($macadresse)
    {
        $this->macadresse = $macadresse;

        return $this;
    }

    /**
     * Get macadresse
     *
     * @return string
     */
    public function getMacadresse()
    {
        return $this->macadresse;
    }

    /**
     * Set telconfirmation
     *
     * @param string $telconfirmation
     *
     * @return HdSigne
     */
    public function setTelconfirmation($telconfirmation)
    {
        $this->telconfirmation = $telconfirmation;

        return $this;
    }

    /**
     * Get telconfirmation
     *
     * @return string
     */
    public function getTelconfirmation()
    {
        return $this->telconfirmation;
    }

    /**
     * Set codeconfirmation
     *
     * @param string $codeconfirmation
     *
     * @return HdSigne
     */
    public function setCodeconfirmation($codeconfirmation)
    {
        $this->codeconfirmation = $codeconfirmation;

        return $this;
    }

    /**
     * Get codeconfirmation
     *
     * @return string
     */
    public function getCodeconfirmation()
    {
        return $this->codeconfirmation;
    }

    /**
     * Set pathimgsigne
     *
     * @param string $pathimgsigne
     *
     * @return HdSigne
     */
    public function setPathimgsigne($pathimgsigne)
    {
        $this->pathimgsigne = $pathimgsigne;

        return $this;
    }

    /**
     * Get pathimgsigne
     *
     * @return string
     */
    public function getPathimgsigne()
    {
        return $this->pathimgsigne;
    }
}
