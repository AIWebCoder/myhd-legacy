<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * RfqElementTechgroups
 *
 * @ORM\Table(name="rfq_element_techgroups", indexes={@ORM\Index(name="idFkProductElement", columns={"idFkRfqProductElement"})})
 * @ORM\Entity
 */
class RfqElementTechgroups
{
    /**
     * @var integer
     *
     * @ORM\Column(name="id_element_techgroups", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idElementTechgroups;

    /**
     * @var string
     *
     * @ORM\Column(name="globalTechGroupSeq", type="string", length=45, nullable=true)
     */
    private $globaltechgroupseq;

    /**
     * @var string
     *
     * @ORM\Column(name="globalTechGroupCode", type="string", length=45, nullable=true)
     */
    private $globaltechgroupcode;

    /**
     * @var string
     *
     * @ORM\Column(name="globalTechGroupDesc", type="string", length=45, nullable=true)
     */
    private $globaltechgroupdesc;

    /**
     * @var string
     *
     * @ORM\Column(name="globalTechGroupLabel", type="string", length=255, nullable=true)
     */
    private $globaltechgrouplabel;

    /**
     * @var string
     *
     * @ORM\Column(name="globalTechGroupType", type="string", length=45, nullable=true)
     */
    private $globaltechgrouptype;

    /**
     * @var boolean
     *
     * @ORM\Column(name="globalTechGroupSelected", type="boolean", nullable=false)
     */
    private $globaltechgroupselected;

    /**
     * @var string
     *
     * @ORM\Column(name="xmlfinGroupSeq", type="text", length=65535, nullable=true)
     */
    private $xmlfingroupseq;

    /**
     * @var string
     *
     * @ORM\Column(name="technicalGroupsXmlTechDatas", type="text", length=65535, nullable=true)
     */
    private $technicalgroupsxmltechdatas;

    /**
     * @var \Admin\Entity\RfqProductElement
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\RfqProductElement")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idFkRfqProductElement", referencedColumnName="idProductElement")
     * })
     */
    private $idfkrfqproductelement;



    /**
     * Get idElementTechgroups
     *
     * @return integer
     */
    public function getIdElementTechgroups()
    {
        return $this->idElementTechgroups;
    }

    /**
     * Set globaltechgroupseq
     *
     * @param string $globaltechgroupseq
     *
     * @return RfqElementTechgroups
     */
    public function setGlobaltechgroupseq($globaltechgroupseq)
    {
        $this->globaltechgroupseq = $globaltechgroupseq;

        return $this;
    }

    /**
     * Get globaltechgroupseq
     *
     * @return string
     */
    public function getGlobaltechgroupseq()
    {
        return $this->globaltechgroupseq;
    }

    /**
     * Set globaltechgroupcode
     *
     * @param string $globaltechgroupcode
     *
     * @return RfqElementTechgroups
     */
    public function setGlobaltechgroupcode($globaltechgroupcode)
    {
        $this->globaltechgroupcode = $globaltechgroupcode;

        return $this;
    }

    /**
     * Get globaltechgroupcode
     *
     * @return string
     */
    public function getGlobaltechgroupcode()
    {
        return $this->globaltechgroupcode;
    }

    /**
     * Set globaltechgroupdesc
     *
     * @param string $globaltechgroupdesc
     *
     * @return RfqElementTechgroups
     */
    public function setGlobaltechgroupdesc($globaltechgroupdesc)
    {
        $this->globaltechgroupdesc = $globaltechgroupdesc;

        return $this;
    }

    /**
     * Get globaltechgroupdesc
     *
     * @return string
     */
    public function getGlobaltechgroupdesc()
    {
        return $this->globaltechgroupdesc;
    }

    /**
     * Set globaltechgrouplabel
     *
     * @param string $globaltechgrouplabel
     *
     * @return RfqElementTechgroups
     */
    public function setGlobaltechgrouplabel($globaltechgrouplabel)
    {
        $this->globaltechgrouplabel = $globaltechgrouplabel;

        return $this;
    }

    /**
     * Get globaltechgrouplabel
     *
     * @return string
     */
    public function getGlobaltechgrouplabel()
    {
        return $this->globaltechgrouplabel;
    }

    /**
     * Set globaltechgrouptype
     *
     * @param string $globaltechgrouptype
     *
     * @return RfqElementTechgroups
     */
    public function setGlobaltechgrouptype($globaltechgrouptype)
    {
        $this->globaltechgrouptype = $globaltechgrouptype;

        return $this;
    }

    /**
     * Get globaltechgrouptype
     *
     * @return string
     */
    public function getGlobaltechgrouptype()
    {
        return $this->globaltechgrouptype;
    }

    /**
     * Set globaltechgroupselected
     *
     * @param boolean $globaltechgroupselected
     *
     * @return RfqElementTechgroups
     */
    public function setGlobaltechgroupselected($globaltechgroupselected)
    {
        $this->globaltechgroupselected = $globaltechgroupselected;

        return $this;
    }

    /**
     * Get globaltechgroupselected
     *
     * @return boolean
     */
    public function getGlobaltechgroupselected()
    {
        return $this->globaltechgroupselected;
    }

    /**
     * Set xmlfingroupseq
     *
     * @param string $xmlfingroupseq
     *
     * @return RfqElementTechgroups
     */
    public function setXmlfingroupseq($xmlfingroupseq)
    {
        $this->xmlfingroupseq = $xmlfingroupseq;

        return $this;
    }

    /**
     * Get xmlfingroupseq
     *
     * @return string
     */
    public function getXmlfingroupseq()
    {
        return $this->xmlfingroupseq;
    }

    /**
     * Set technicalgroupsxmltechdatas
     *
     * @param string $technicalgroupsxmltechdatas
     *
     * @return RfqElementTechgroups
     */
    public function setTechnicalgroupsxmltechdatas($technicalgroupsxmltechdatas)
    {
        $this->technicalgroupsxmltechdatas = $technicalgroupsxmltechdatas;

        return $this;
    }

    /**
     * Get technicalgroupsxmltechdatas
     *
     * @return string
     */
    public function getTechnicalgroupsxmltechdatas()
    {
        return $this->technicalgroupsxmltechdatas;
    }

    /**
     * Set idfkrfqproductelement
     *
     * @param \Admin\Entity\RfqProductElement $idfkrfqproductelement
     *
     * @return RfqElementTechgroups
     */
    public function setIdfkrfqproductelement(\Admin\Entity\RfqProductElement $idfkrfqproductelement = null)
    {
        $this->idfkrfqproductelement = $idfkrfqproductelement;

        return $this;
    }

    /**
     * Get idfkrfqproductelement
     *
     * @return \Admin\Entity\RfqProductElement
     */
    public function getIdfkrfqproductelement()
    {
        return $this->idfkrfqproductelement;
    }
}
