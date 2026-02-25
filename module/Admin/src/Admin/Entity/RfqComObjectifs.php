<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * RfqComObjectifs
 *
 * @ORM\Table(name="rfq_com_objectifs")
 * @ORM\Entity
 */
class RfqComObjectifs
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
     * @ORM\Column(name="month", type="string", length=20, nullable=true)
     */
    private $month;

    /**
     * @var string
     *
     * @ORM\Column(name="year", type="string", length=20, nullable=true)
     */
    private $year;

    /**
     * @var float
     *
     * @ORM\Column(name="objectifJourMontant", type="float", precision=10, scale=0, nullable=false)
     */
    private $objectifjourmontant = '0';

    /**
     * @var integer
     *
     * @ORM\Column(name="objectifJourDevis", type="integer", nullable=false)
     */
    private $objectifjourdevis = '0';

    /**
     * @var string
     *
     * @ORM\Column(name="objectifJourCaMyhd", type="decimal", precision=11, scale=0, nullable=true)
     */
    private $objectifjourcamyhd;

    /**
     * @var float
     *
     * @ORM\Column(name="objectifMoisMontant", type="float", precision=10, scale=0, nullable=false)
     */
    private $objectifmoismontant = '0';

    /**
     * @var integer
     *
     * @ORM\Column(name="objectifMoisDevis", type="integer", nullable=false)
     */
    private $objectifmoisdevis = '0';

    /**
     * @var string
     *
     * @ORM\Column(name="objectifMoisCaMyhd", type="decimal", precision=10, scale=2, nullable=true)
     */
    private $objectifmoiscamyhd;

    /**
     * @var integer
     *
     * @ORM\Column(name="idfkuser", type="integer", nullable=false)
     */
    private $idfkuser;

    /**
     * @var string
     *
     * @ORM\Column(name="typeObjectif", type="string", length=45, nullable=true)
     */
    private $typeobjectif;

    /**
     * @var integer
     *
     * @ORM\Column(name="codeComercial", type="integer", nullable=true)
     */
    private $codecomercial;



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
     * Set month
     *
     * @param string $month
     *
     * @return RfqComObjectifs
     */
    public function setMonth($month)
    {
        $this->month = $month;

        return $this;
    }

    /**
     * Get month
     *
     * @return string
     */
    public function getMonth()
    {
        return $this->month;
    }

    /**
     * Set year
     *
     * @param string $year
     *
     * @return RfqComObjectifs
     */
    public function setYear($year)
    {
        $this->year = $year;

        return $this;
    }

    /**
     * Get year
     *
     * @return string
     */
    public function getYear()
    {
        return $this->year;
    }

    /**
     * Set objectifjourmontant
     *
     * @param float $objectifjourmontant
     *
     * @return RfqComObjectifs
     */
    public function setObjectifjourmontant($objectifjourmontant)
    {
        $this->objectifjourmontant = $objectifjourmontant;

        return $this;
    }

    /**
     * Get objectifjourmontant
     *
     * @return float
     */
    public function getObjectifjourmontant()
    {
        return $this->objectifjourmontant;
    }

    /**
     * Set objectifjourdevis
     *
     * @param integer $objectifjourdevis
     *
     * @return RfqComObjectifs
     */
    public function setObjectifjourdevis($objectifjourdevis)
    {
        $this->objectifjourdevis = $objectifjourdevis;

        return $this;
    }

    /**
     * Get objectifjourdevis
     *
     * @return integer
     */
    public function getObjectifjourdevis()
    {
        return $this->objectifjourdevis;
    }

    /**
     * Set objectifjourcamyhd
     *
     * @param string $objectifjourcamyhd
     *
     * @return RfqComObjectifs
     */
    public function setObjectifjourcamyhd($objectifjourcamyhd)
    {
        $this->objectifjourcamyhd = $objectifjourcamyhd;

        return $this;
    }

    /**
     * Get objectifjourcamyhd
     *
     * @return string
     */
    public function getObjectifjourcamyhd()
    {
        return $this->objectifjourcamyhd;
    }

    /**
     * Set objectifmoismontant
     *
     * @param float $objectifmoismontant
     *
     * @return RfqComObjectifs
     */
    public function setObjectifmoismontant($objectifmoismontant)
    {
        $this->objectifmoismontant = $objectifmoismontant;

        return $this;
    }

    /**
     * Get objectifmoismontant
     *
     * @return float
     */
    public function getObjectifmoismontant()
    {
        return $this->objectifmoismontant;
    }

    /**
     * Set objectifmoisdevis
     *
     * @param integer $objectifmoisdevis
     *
     * @return RfqComObjectifs
     */
    public function setObjectifmoisdevis($objectifmoisdevis)
    {
        $this->objectifmoisdevis = $objectifmoisdevis;

        return $this;
    }

    /**
     * Get objectifmoisdevis
     *
     * @return integer
     */
    public function getObjectifmoisdevis()
    {
        return $this->objectifmoisdevis;
    }

    /**
     * Set objectifmoiscamyhd
     *
     * @param string $objectifmoiscamyhd
     *
     * @return RfqComObjectifs
     */
    public function setObjectifmoiscamyhd($objectifmoiscamyhd)
    {
        $this->objectifmoiscamyhd = $objectifmoiscamyhd;

        return $this;
    }

    /**
     * Get objectifmoiscamyhd
     *
     * @return string
     */
    public function getObjectifmoiscamyhd()
    {
        return $this->objectifmoiscamyhd;
    }

    /**
     * Set idfkuser
     *
     * @param integer $idfkuser
     *
     * @return RfqComObjectifs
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
     * Set typeobjectif
     *
     * @param string $typeobjectif
     *
     * @return RfqComObjectifs
     */
    public function setTypeobjectif($typeobjectif)
    {
        $this->typeobjectif = $typeobjectif;

        return $this;
    }

    /**
     * Get typeobjectif
     *
     * @return string
     */
    public function getTypeobjectif()
    {
        return $this->typeobjectif;
    }

    /**
     * Set codecomercial
     *
     * @param integer $codecomercial
     *
     * @return RfqComObjectifs
     */
    public function setCodecomercial($codecomercial)
    {
        $this->codecomercial = $codecomercial;

        return $this;
    }

    /**
     * Get codecomercial
     *
     * @return integer
     */
    public function getCodecomercial()
    {
        return $this->codecomercial;
    }
}
