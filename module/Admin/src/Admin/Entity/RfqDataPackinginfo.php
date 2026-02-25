<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * RfqDataPackinginfo
 *
 * @ORM\Table(name="rfq_data_packinginfo", indexes={@ORM\Index(name="idFkRfq", columns={"idFkRfq"})})
 * @ORM\Entity
 */
class RfqDataPackinginfo
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idRfqDataPackingInfo", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idrfqdatapackinginfo;

    /**
     * @var integer
     *
     * @ORM\Column(name="levelPackingSeq", type="integer", nullable=true)
     */
    private $levelpackingseq;

    /**
     * @var integer
     *
     * @ORM\Column(name="idTypePacking", type="bigint", nullable=true)
     */
    private $idtypepacking;

    /**
     * @var integer
     *
     * @ORM\Column(name="idFkConfigLevelPacking", type="bigint", nullable=true)
     */
    private $idfkconfiglevelpacking;

    /**
     * @var integer
     *
     * @ORM\Column(name="quantityOfUnits", type="integer", nullable=true)
     */
    private $quantityofunits;

    /**
     * @var integer
     *
     * @ORM\Column(name="quantityOfUnitsPerPackage", type="integer", nullable=true)
     */
    private $quantityofunitsperpackage;

    /**
     * @var \Admin\Entity\Rfq
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\Rfq")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idFkRfq", referencedColumnName="idRfq")
     * })
     */
    private $idfkrfq;



    /**
     * Get idrfqdatapackinginfo
     *
     * @return integer
     */
    public function getIdrfqdatapackinginfo()
    {
        return $this->idrfqdatapackinginfo;
    }

    /**
     * Set levelpackingseq
     *
     * @param integer $levelpackingseq
     *
     * @return RfqDataPackinginfo
     */
    public function setLevelpackingseq($levelpackingseq)
    {
        $this->levelpackingseq = $levelpackingseq;

        return $this;
    }

    /**
     * Get levelpackingseq
     *
     * @return integer
     */
    public function getLevelpackingseq()
    {
        return $this->levelpackingseq;
    }

    /**
     * Set idtypepacking
     *
     * @param integer $idtypepacking
     *
     * @return RfqDataPackinginfo
     */
    public function setIdtypepacking($idtypepacking)
    {
        $this->idtypepacking = $idtypepacking;

        return $this;
    }

    /**
     * Get idtypepacking
     *
     * @return integer
     */
    public function getIdtypepacking()
    {
        return $this->idtypepacking;
    }

    /**
     * Set idfkconfiglevelpacking
     *
     * @param integer $idfkconfiglevelpacking
     *
     * @return RfqDataPackinginfo
     */
    public function setIdfkconfiglevelpacking($idfkconfiglevelpacking)
    {
        $this->idfkconfiglevelpacking = $idfkconfiglevelpacking;

        return $this;
    }

    /**
     * Get idfkconfiglevelpacking
     *
     * @return integer
     */
    public function getIdfkconfiglevelpacking()
    {
        return $this->idfkconfiglevelpacking;
    }

    /**
     * Set quantityofunits
     *
     * @param integer $quantityofunits
     *
     * @return RfqDataPackinginfo
     */
    public function setQuantityofunits($quantityofunits)
    {
        $this->quantityofunits = $quantityofunits;

        return $this;
    }

    /**
     * Get quantityofunits
     *
     * @return integer
     */
    public function getQuantityofunits()
    {
        return $this->quantityofunits;
    }

    /**
     * Set quantityofunitsperpackage
     *
     * @param integer $quantityofunitsperpackage
     *
     * @return RfqDataPackinginfo
     */
    public function setQuantityofunitsperpackage($quantityofunitsperpackage)
    {
        $this->quantityofunitsperpackage = $quantityofunitsperpackage;

        return $this;
    }

    /**
     * Get quantityofunitsperpackage
     *
     * @return integer
     */
    public function getQuantityofunitsperpackage()
    {
        return $this->quantityofunitsperpackage;
    }

    /**
     * Set idfkrfq
     *
     * @param \Admin\Entity\Rfq $idfkrfq
     *
     * @return RfqDataPackinginfo
     */
    public function setIdfkrfq(\Admin\Entity\Rfq $idfkrfq = null)
    {
        $this->idfkrfq = $idfkrfq;

        return $this;
    }

    /**
     * Get idfkrfq
     *
     * @return \Admin\Entity\Rfq
     */
    public function getIdfkrfq()
    {
        return $this->idfkrfq;
    }
}
