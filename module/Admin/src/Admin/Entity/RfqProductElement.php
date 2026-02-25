<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * RfqProductElement
 *
 * @ORM\Table(name="rfq_product_element", indexes={@ORM\Index(name="fk_product_quote_component_product_quote1_idx", columns={"idFkRfqProduct"})})
 * @ORM\Entity
 */
class RfqProductElement
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idProductElement", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idproductelement;

    /**
     * @var integer
     *
     * @ORM\Column(name="numElem", type="integer", nullable=false)
     */
    private $numelem;

    /**
     * @var string
     *
     * @ORM\Column(name="elementCode", type="string", length=255, nullable=true)
     */
    private $elementcode;

    /**
     * @var string
     *
     * @ORM\Column(name="descElement", type="string", length=255, nullable=true)
     */
    private $descelement;

    /**
     * @var boolean
     *
     * @ORM\Column(name="visibleElement", type="boolean", nullable=true)
     */
    private $visibleelement;

    /**
     * @var string
     *
     * @ORM\Column(name="titleElement", type="string", length=255, nullable=true)
     */
    private $titleelement;

    /**
     * @var string
     *
     * @ORM\Column(name="persoTitleElement", type="string", length=255, nullable=true)
     */
    private $persotitleelement;

    /**
     * @var integer
     *
     * @ORM\Column(name="nbSectionsElement", type="integer", nullable=true)
     */
    private $nbsectionselement;

    /**
     * @var integer
     *
     * @ORM\Column(name="nbPagesElement", type="integer", nullable=true)
     */
    private $nbpageselement;

    /**
     * @var string
     *
     * @ORM\Column(name="typeElement", type="string", length=45, nullable=true)
     */
    private $typeelement;

    /**
     * @var string
     *
     * @ORM\Column(name="subTypeElement", type="string", length=45, nullable=true)
     */
    private $subtypeelement;

    /**
     * @var integer
     *
     * @ORM\Column(name="numOrderProductElement", type="integer", nullable=true)
     */
    private $numorderproductelement;

    /**
     * @var string
     *
     * @ORM\Column(name="technicalDataXml", type="text", length=65535, nullable=true)
     */
    private $technicaldataxml;

    /**
     * @var boolean
     *
     * @ORM\Column(name="isActiveNbPage", type="boolean", nullable=false)
     */
    private $isactivenbpage = '1';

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
     * Get idproductelement
     *
     * @return integer
     */
    public function getIdproductelement()
    {
        return $this->idproductelement;
    }

    /**
     * Set numelem
     *
     * @param integer $numelem
     *
     * @return RfqProductElement
     */
    public function setNumelem($numelem)
    {
        $this->numelem = $numelem;

        return $this;
    }

    /**
     * Get numelem
     *
     * @return integer
     */
    public function getNumelem()
    {
        return $this->numelem;
    }

    /**
     * Set elementcode
     *
     * @param string $elementcode
     *
     * @return RfqProductElement
     */
    public function setElementcode($elementcode)
    {
        $this->elementcode = $elementcode;

        return $this;
    }

    /**
     * Get elementcode
     *
     * @return string
     */
    public function getElementcode()
    {
        return $this->elementcode;
    }

    /**
     * Set descelement
     *
     * @param string $descelement
     *
     * @return RfqProductElement
     */
    public function setDescelement($descelement)
    {
        $this->descelement = $descelement;

        return $this;
    }

    /**
     * Get descelement
     *
     * @return string
     */
    public function getDescelement()
    {
        return $this->descelement;
    }

    /**
     * Set visibleelement
     *
     * @param boolean $visibleelement
     *
     * @return RfqProductElement
     */
    public function setVisibleelement($visibleelement)
    {
        $this->visibleelement = $visibleelement;

        return $this;
    }

    /**
     * Get visibleelement
     *
     * @return boolean
     */
    public function getVisibleelement()
    {
        return $this->visibleelement;
    }

    /**
     * Set titleelement
     *
     * @param string $titleelement
     *
     * @return RfqProductElement
     */
    public function setTitleelement($titleelement)
    {
        $this->titleelement = $titleelement;

        return $this;
    }

    /**
     * Get titleelement
     *
     * @return string
     */
    public function getTitleelement()
    {
        return $this->titleelement;
    }

    /**
     * Set persotitleelement
     *
     * @param string $persotitleelement
     *
     * @return RfqProductElement
     */
    public function setPersotitleelement($persotitleelement)
    {
        $this->persotitleelement = $persotitleelement;

        return $this;
    }

    /**
     * Get persotitleelement
     *
     * @return string
     */
    public function getPersotitleelement()
    {
        return $this->persotitleelement;
    }

    /**
     * Set nbsectionselement
     *
     * @param integer $nbsectionselement
     *
     * @return RfqProductElement
     */
    public function setNbsectionselement($nbsectionselement)
    {
        $this->nbsectionselement = $nbsectionselement;

        return $this;
    }

    /**
     * Get nbsectionselement
     *
     * @return integer
     */
    public function getNbsectionselement()
    {
        return $this->nbsectionselement;
    }

    /**
     * Set nbpageselement
     *
     * @param integer $nbpageselement
     *
     * @return RfqProductElement
     */
    public function setNbpageselement($nbpageselement)
    {
        $this->nbpageselement = $nbpageselement;

        return $this;
    }

    /**
     * Get nbpageselement
     *
     * @return integer
     */
    public function getNbpageselement()
    {
        return $this->nbpageselement;
    }

    /**
     * Set typeelement
     *
     * @param string $typeelement
     *
     * @return RfqProductElement
     */
    public function setTypeelement($typeelement)
    {
        $this->typeelement = $typeelement;

        return $this;
    }

    /**
     * Get typeelement
     *
     * @return string
     */
    public function getTypeelement()
    {
        return $this->typeelement;
    }

    /**
     * Set subtypeelement
     *
     * @param string $subtypeelement
     *
     * @return RfqProductElement
     */
    public function setSubtypeelement($subtypeelement)
    {
        $this->subtypeelement = $subtypeelement;

        return $this;
    }

    /**
     * Get subtypeelement
     *
     * @return string
     */
    public function getSubtypeelement()
    {
        return $this->subtypeelement;
    }

    /**
     * Set numorderproductelement
     *
     * @param integer $numorderproductelement
     *
     * @return RfqProductElement
     */
    public function setNumorderproductelement($numorderproductelement)
    {
        $this->numorderproductelement = $numorderproductelement;

        return $this;
    }

    /**
     * Get numorderproductelement
     *
     * @return integer
     */
    public function getNumorderproductelement()
    {
        return $this->numorderproductelement;
    }

    /**
     * Set technicaldataxml
     *
     * @param string $technicaldataxml
     *
     * @return RfqProductElement
     */
    public function setTechnicaldataxml($technicaldataxml)
    {
        $this->technicaldataxml = $technicaldataxml;

        return $this;
    }

    /**
     * Get technicaldataxml
     *
     * @return string
     */
    public function getTechnicaldataxml()
    {
        return $this->technicaldataxml;
    }

    /**
     * Set isactivenbpage
     *
     * @param boolean $isactivenbpage
     *
     * @return RfqProductElement
     */
    public function setIsactivenbpage($isactivenbpage)
    {
        $this->isactivenbpage = $isactivenbpage;

        return $this;
    }

    /**
     * Get isactivenbpage
     *
     * @return boolean
     */
    public function getIsactivenbpage()
    {
        return $this->isactivenbpage;
    }

    /**
     * Set idfkrfqproduct
     *
     * @param \Admin\Entity\RfqProduct $idfkrfqproduct
     *
     * @return RfqProductElement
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
