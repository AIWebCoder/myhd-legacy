<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * RfqProductGlobalTechgroups
 *
 * @ORM\Table(name="rfq_product_global_techgroups", indexes={@ORM\Index(name="idFkProduct", columns={"idFkRfqProduct"})})
 * @ORM\Entity
 */
class RfqProductGlobalTechgroups
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idproduct_global_techgroups", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idproductGlobalTechgroups;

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
     * @var \Admin\Entity\RfqProduct
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\RfqProduct")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idFkRfqProduct", referencedColumnName="idProduct")
     * })
     */
    private $idfkrfqproduct;



    /**
     * Get idproductGlobalTechgroups
     *
     * @return integer
     */
    public function getIdproductGlobalTechgroups()
    {
        return $this->idproductGlobalTechgroups;
    }

    /**
     * Set globaltechgroupseq
     *
     * @param string $globaltechgroupseq
     *
     * @return RfqProductGlobalTechgroups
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
     * @return RfqProductGlobalTechgroups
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
     * @return RfqProductGlobalTechgroups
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
     * @return RfqProductGlobalTechgroups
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
     * @return RfqProductGlobalTechgroups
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
     * @return RfqProductGlobalTechgroups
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
     * @return RfqProductGlobalTechgroups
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
     * @return RfqProductGlobalTechgroups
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
     * Set idfkrfqproduct
     *
     * @param \Admin\Entity\RfqProduct $idfkrfqproduct
     *
     * @return RfqProductGlobalTechgroups
     */
    public function setIdfkrfqproduct(\Admin\Entity\RfqProduct $idfkrfqproduct = null)
    {
        $this->idfkrfqproduct = $idfkrfqproduct;

        return $this;
    }

    /**
     * Get idfkrfqproduct
     *
     * @return \Admin\Entity\RfqProduct
     */
    public function getIdfkrfqproduct()
    {
        return $this->idfkrfqproduct;
    }
}
