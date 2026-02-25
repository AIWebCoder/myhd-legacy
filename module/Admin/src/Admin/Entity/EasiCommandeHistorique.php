<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * EasiCommandeHistorique
 *
 * @ORM\Table(name="easi_commande_historique")
 * @ORM\Entity
 */
class EasiCommandeHistorique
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
     * @ORM\Column(name="date", type="datetime", nullable=true)
     */
    private $date;

    /**
     * @var string
     *
     * @ORM\Column(name="etat", type="string", length=255, nullable=true)
     */
    private $etat;

    /**
     * @var integer
     *
     * @ORM\Column(name="idfkcmd", type="bigint", nullable=true)
     */
    private $idfkcmd;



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
     * Set date
     *
     * @param \DateTime $date
     *
     * @return EasiCommandeHistorique
     */
    public function setDate($date)
    {
        $this->date = $date;

        return $this;
    }

    /**
     * Get date
     *
     * @return \DateTime
     */
    public function getDate()
    {
        return $this->date;
    }

    /**
     * Set etat
     *
     * @param string $etat
     *
     * @return EasiCommandeHistorique
     */
    public function setEtat($etat)
    {
        $this->etat = $etat;

        return $this;
    }

    /**
     * Get etat
     *
     * @return string
     */
    public function getEtat()
    {
        return $this->etat;
    }

    /**
     * Set idfkcmd
     *
     * @param integer $idfkcmd
     *
     * @return EasiCommandeHistorique
     */
    public function setIdfkcmd($idfkcmd)
    {
        $this->idfkcmd = $idfkcmd;

        return $this;
    }

    /**
     * Get idfkcmd
     *
     * @return integer
     */
    public function getIdfkcmd()
    {
        return $this->idfkcmd;
    }
}
