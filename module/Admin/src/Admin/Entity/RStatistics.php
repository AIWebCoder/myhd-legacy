<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * RStatistics
 *
 * @ORM\Table(name="r_statistics", indexes={@ORM\Index(name="idfkindice", columns={"idfkindice"})})
 * @ORM\Entity
 */
class RStatistics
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
     * @ORM\Column(name="date", type="date", nullable=false)
     */
    private $date;

    /**
     * @var integer
     *
     * @ORM\Column(name="nbfacture", type="integer", nullable=false)
     */
    private $nbfacture = '0';

    /**
     * @var integer
     *
     * @ORM\Column(name="nbclient", type="integer", nullable=false)
     */
    private $nbclient = '0';

    /**
     * @var string
     *
     * @ORM\Column(name="montant", type="decimal", precision=10, scale=2, nullable=false)
     */
    private $montant = '0.00';

    /**
     * @var integer
     *
     * @ORM\Column(name="idfkcompany", type="bigint", nullable=true)
     */
    private $idfkcompany;

    /**
     * @var \Admin\Entity\RIndiceStatistics
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\RIndiceStatistics")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idfkindice", referencedColumnName="id_indice")
     * })
     */
    private $idfkindice;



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
     * @return RStatistics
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
     * Set nbfacture
     *
     * @param integer $nbfacture
     *
     * @return RStatistics
     */
    public function setNbfacture($nbfacture)
    {
        $this->nbfacture = $nbfacture;

        return $this;
    }

    /**
     * Get nbfacture
     *
     * @return integer
     */
    public function getNbfacture()
    {
        return $this->nbfacture;
    }

    /**
     * Set nbclient
     *
     * @param integer $nbclient
     *
     * @return RStatistics
     */
    public function setNbclient($nbclient)
    {
        $this->nbclient = $nbclient;

        return $this;
    }

    /**
     * Get nbclient
     *
     * @return integer
     */
    public function getNbclient()
    {
        return $this->nbclient;
    }

    /**
     * Set montant
     *
     * @param string $montant
     *
     * @return RStatistics
     */
    public function setMontant($montant)
    {
        $this->montant = $montant;

        return $this;
    }

    /**
     * Get montant
     *
     * @return string
     */
    public function getMontant()
    {
        return $this->montant;
    }

    /**
     * Set idfkcompany
     *
     * @param integer $idfkcompany
     *
     * @return RStatistics
     */
    public function setIdfkcompany($idfkcompany)
    {
        $this->idfkcompany = $idfkcompany;

        return $this;
    }

    /**
     * Get idfkcompany
     *
     * @return integer
     */
    public function getIdfkcompany()
    {
        return $this->idfkcompany;
    }

    /**
     * Set idfkindice
     *
     * @param \Admin\Entity\RIndiceStatistics $idfkindice
     *
     * @return RStatistics
     */
    public function setIdfkindice(\Admin\Entity\RIndiceStatistics $idfkindice = null)
    {
        $this->idfkindice = $idfkindice;

        return $this;
    }

    /**
     * Get idfkindice
     *
     * @return \Admin\Entity\RIndiceStatistics
     */
    public function getIdfkindice()
    {
        return $this->idfkindice;
    }
}
