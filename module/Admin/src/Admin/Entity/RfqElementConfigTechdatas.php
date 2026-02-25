<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * RfqElementConfigTechdatas
 *
 * @ORM\Table(name="rfq_element_config_techdatas", indexes={@ORM\Index(name="fk_rfq_element_config_techdatas_rfq_element_techgroups_idx", columns={"idFkElementTechgroups"})})
 * @ORM\Entity
 */
class RfqElementConfigTechdatas
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idrfq_config_techdata", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idrfqConfigTechdata;

    /**
     * @var string
     *
     * @ORM\Column(name="techDataSeq", type="string", length=45, nullable=true)
     */
    private $techdataseq;

    /**
     * @var string
     *
     * @ORM\Column(name="techDataCode", type="string", length=45, nullable=true)
     */
    private $techdatacode;

    /**
     * @var string
     *
     * @ORM\Column(name="techDataDesc", type="string", length=255, nullable=true)
     */
    private $techdatadesc;

    /**
     * @var string
     *
     * @ORM\Column(name="techDataType", type="string", length=45, nullable=true)
     */
    private $techdatatype;

    /**
     * @var boolean
     *
     * @ORM\Column(name="techDataSelected", type="boolean", nullable=true)
     */
    private $techdataselected;

    /**
     * @var string
     *
     * @ORM\Column(name="techDataLabel", type="string", length=255, nullable=true)
     */
    private $techdatalabel;

    /**
     * @var string
     *
     * @ORM\Column(name="techDataText", type="text", length=65535, nullable=true)
     */
    private $techdatatext;

    /**
     * @var string
     *
     * @ORM\Column(name="techDataNote", type="text", length=65535, nullable=true)
     */
    private $techdatanote;

    /**
     * @var \Admin\Entity\RfqElementTechgroups
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\RfqElementTechgroups")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idFkElementTechgroups", referencedColumnName="id_element_techgroups")
     * })
     */
    private $idfkelementtechgroups;



    /**
     * Get idrfqConfigTechdata
     *
     * @return integer
     */
    public function getIdrfqConfigTechdata()
    {
        return $this->idrfqConfigTechdata;
    }

    /**
     * Set techdataseq
     *
     * @param string $techdataseq
     *
     * @return RfqElementConfigTechdatas
     */
    public function setTechdataseq($techdataseq)
    {
        $this->techdataseq = $techdataseq;

        return $this;
    }

    /**
     * Get techdataseq
     *
     * @return string
     */
    public function getTechdataseq()
    {
        return $this->techdataseq;
    }

    /**
     * Set techdatacode
     *
     * @param string $techdatacode
     *
     * @return RfqElementConfigTechdatas
     */
    public function setTechdatacode($techdatacode)
    {
        $this->techdatacode = $techdatacode;

        return $this;
    }

    /**
     * Get techdatacode
     *
     * @return string
     */
    public function getTechdatacode()
    {
        return $this->techdatacode;
    }

    /**
     * Set techdatadesc
     *
     * @param string $techdatadesc
     *
     * @return RfqElementConfigTechdatas
     */
    public function setTechdatadesc($techdatadesc)
    {
        $this->techdatadesc = $techdatadesc;

        return $this;
    }

    /**
     * Get techdatadesc
     *
     * @return string
     */
    public function getTechdatadesc()
    {
        return $this->techdatadesc;
    }

    /**
     * Set techdatatype
     *
     * @param string $techdatatype
     *
     * @return RfqElementConfigTechdatas
     */
    public function setTechdatatype($techdatatype)
    {
        $this->techdatatype = $techdatatype;

        return $this;
    }

    /**
     * Get techdatatype
     *
     * @return string
     */
    public function getTechdatatype()
    {
        return $this->techdatatype;
    }

    /**
     * Set techdataselected
     *
     * @param boolean $techdataselected
     *
     * @return RfqElementConfigTechdatas
     */
    public function setTechdataselected($techdataselected)
    {
        $this->techdataselected = $techdataselected;

        return $this;
    }

    /**
     * Get techdataselected
     *
     * @return boolean
     */
    public function getTechdataselected()
    {
        return $this->techdataselected;
    }

    /**
     * Set techdatalabel
     *
     * @param string $techdatalabel
     *
     * @return RfqElementConfigTechdatas
     */
    public function setTechdatalabel($techdatalabel)
    {
        $this->techdatalabel = $techdatalabel;

        return $this;
    }

    /**
     * Get techdatalabel
     *
     * @return string
     */
    public function getTechdatalabel()
    {
        return $this->techdatalabel;
    }

    /**
     * Set techdatatext
     *
     * @param string $techdatatext
     *
     * @return RfqElementConfigTechdatas
     */
    public function setTechdatatext($techdatatext)
    {
        $this->techdatatext = $techdatatext;

        return $this;
    }

    /**
     * Get techdatatext
     *
     * @return string
     */
    public function getTechdatatext()
    {
        return $this->techdatatext;
    }

    /**
     * Set techdatanote
     *
     * @param string $techdatanote
     *
     * @return RfqElementConfigTechdatas
     */
    public function setTechdatanote($techdatanote)
    {
        $this->techdatanote = $techdatanote;

        return $this;
    }

    /**
     * Get techdatanote
     *
     * @return string
     */
    public function getTechdatanote()
    {
        return $this->techdatanote;
    }

    /**
     * Set idfkelementtechgroups
     *
     * @param \Admin\Entity\RfqElementTechgroups $idfkelementtechgroups
     *
     * @return RfqElementConfigTechdatas
     */
    public function setIdfkelementtechgroups(\Admin\Entity\RfqElementTechgroups $idfkelementtechgroups = null)
    {
        $this->idfkelementtechgroups = $idfkelementtechgroups;

        return $this;
    }

    /**
     * Get idfkelementtechgroups
     *
     * @return \Admin\Entity\RfqElementTechgroups
     */
    public function getIdfkelementtechgroups()
    {
        return $this->idfkelementtechgroups;
    }
}
