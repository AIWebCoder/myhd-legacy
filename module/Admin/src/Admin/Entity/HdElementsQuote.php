<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * HdElementsQuote
 *
 * @ORM\Table(name="hd_elements_quote", indexes={@ORM\Index(name="fk_hd_elements_quote_hd_quote_idx", columns={"idfkquote"})})
 * @ORM\Entity
 */
class HdElementsQuote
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
     * @ORM\Column(name="elementTitle", type="string", length=255, nullable=true)
     */
    private $elementtitle;

    /**
     * @var string
     *
     * @ORM\Column(name="txtFormatSelect", type="string", length=255, nullable=true)
     */
    private $txtformatselect;

    /**
     * @var string
     *
     * @ORM\Column(name="txtFormat", type="text", length=65535, nullable=true)
     */
    private $txtformat;

    /**
     * @var string
     *
     * @ORM\Column(name="txtSupport", type="text", length=65535, nullable=true)
     */
    private $txtsupport;

    /**
     * @var string
     *
     * @ORM\Column(name="txtGrammage", type="string", length=45, nullable=true)
     */
    private $txtgrammage;

    /**
     * @var string
     *
     * @ORM\Column(name="txtAutreSupport", type="text", length=65535, nullable=true)
     */
    private $txtautresupport;

    /**
     * @var string
     *
     * @ORM\Column(name="txtPrintSelect", type="text", length=65535, nullable=true)
     */
    private $txtprintselect;

    /**
     * @var string
     *
     * @ORM\Column(name="txtPrint", type="text", length=65535, nullable=true)
     */
    private $txtprint;

    /**
     * @var string
     *
     * @ORM\Column(name="txtFaconnageSelect", type="text", length=65535, nullable=true)
     */
    private $txtfaconnageselect;

    /**
     * @var string
     *
     * @ORM\Column(name="txtFaconnage", type="text", length=65535, nullable=true)
     */
    private $txtfaconnage;

    /**
     * @var string
     *
     * @ORM\Column(name="txtFinitionSelect", type="text", length=65535, nullable=true)
     */
    private $txtfinitionselect;

    /**
     * @var string
     *
     * @ORM\Column(name="txtFinition", type="text", length=65535, nullable=true)
     */
    private $txtfinition;

    /**
     * @var string
     *
     * @ORM\Column(name="txtOptionsDesc", type="text", length=65535, nullable=true)
     */
    private $txtoptionsdesc;

    /**
     * @var string
     *
     * @ORM\Column(name="txtElementDescriptionSelect", type="text", length=65535, nullable=true)
     */
    private $txtelementdescriptionselect;

    /**
     * @var string
     *
     * @ORM\Column(name="txtElementDescription", type="text", length=65535, nullable=true)
     */
    private $txtelementdescription;

    /**
     * @var string
     *
     * @ORM\Column(name="txtElementNbPli", type="string", length=45, nullable=true)
     */
    private $txtelementnbpli;

    /**
     * @var string
     *
     * @ORM\Column(name="txtElementFormatOuvertSelect", type="string", length=200, nullable=true)
     */
    private $txtelementformatouvertselect;

    /**
     * @var string
     *
     * @ORM\Column(name="txtElementFormatOuvert", type="string", length=255, nullable=true)
     */
    private $txtelementformatouvert;

    /**
     * @var integer
     *
     * @ORM\Column(name="idConfiguredElement", type="bigint", nullable=true)
     */
    private $idconfiguredelement;

    /**
     * @var \Admin\Entity\HdQuote
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\HdQuote")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idfkquote", referencedColumnName="id")
     * })
     */
    private $idfkquote;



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
     * Set elementtitle
     *
     * @param string $elementtitle
     *
     * @return HdElementsQuote
     */
    public function setElementtitle($elementtitle)
    {
        $this->elementtitle = $elementtitle;

        return $this;
    }

    /**
     * Get elementtitle
     *
     * @return string
     */
    public function getElementtitle()
    {
        return $this->elementtitle;
    }

    /**
     * Set txtformatselect
     *
     * @param string $txtformatselect
     *
     * @return HdElementsQuote
     */
    public function setTxtformatselect($txtformatselect)
    {
        $this->txtformatselect = $txtformatselect;

        return $this;
    }

    /**
     * Get txtformatselect
     *
     * @return string
     */
    public function getTxtformatselect()
    {
        return $this->txtformatselect;
    }

    /**
     * Set txtformat
     *
     * @param string $txtformat
     *
     * @return HdElementsQuote
     */
    public function setTxtformat($txtformat)
    {
        $this->txtformat = $txtformat;

        return $this;
    }

    /**
     * Get txtformat
     *
     * @return string
     */
    public function getTxtformat()
    {
        return $this->txtformat;
    }

    /**
     * Set txtsupport
     *
     * @param string $txtsupport
     *
     * @return HdElementsQuote
     */
    public function setTxtsupport($txtsupport)
    {
        $this->txtsupport = $txtsupport;

        return $this;
    }

    /**
     * Get txtsupport
     *
     * @return string
     */
    public function getTxtsupport()
    {
        return $this->txtsupport;
    }

    /**
     * Set txtgrammage
     *
     * @param string $txtgrammage
     *
     * @return HdElementsQuote
     */
    public function setTxtgrammage($txtgrammage)
    {
        $this->txtgrammage = $txtgrammage;

        return $this;
    }

    /**
     * Get txtgrammage
     *
     * @return string
     */
    public function getTxtgrammage()
    {
        return $this->txtgrammage;
    }

    /**
     * Set txtautresupport
     *
     * @param string $txtautresupport
     *
     * @return HdElementsQuote
     */
    public function setTxtautresupport($txtautresupport)
    {
        $this->txtautresupport = $txtautresupport;

        return $this;
    }

    /**
     * Get txtautresupport
     *
     * @return string
     */
    public function getTxtautresupport()
    {
        return $this->txtautresupport;
    }

    /**
     * Set txtprintselect
     *
     * @param string $txtprintselect
     *
     * @return HdElementsQuote
     */
    public function setTxtprintselect($txtprintselect)
    {
        $this->txtprintselect = $txtprintselect;

        return $this;
    }

    /**
     * Get txtprintselect
     *
     * @return string
     */
    public function getTxtprintselect()
    {
        return $this->txtprintselect;
    }

    /**
     * Set txtprint
     *
     * @param string $txtprint
     *
     * @return HdElementsQuote
     */
    public function setTxtprint($txtprint)
    {
        $this->txtprint = $txtprint;

        return $this;
    }

    /**
     * Get txtprint
     *
     * @return string
     */
    public function getTxtprint()
    {
        return $this->txtprint;
    }

    /**
     * Set txtfaconnageselect
     *
     * @param string $txtfaconnageselect
     *
     * @return HdElementsQuote
     */
    public function setTxtfaconnageselect($txtfaconnageselect)
    {
        $this->txtfaconnageselect = $txtfaconnageselect;

        return $this;
    }

    /**
     * Get txtfaconnageselect
     *
     * @return string
     */
    public function getTxtfaconnageselect()
    {
        return $this->txtfaconnageselect;
    }

    /**
     * Set txtfaconnage
     *
     * @param string $txtfaconnage
     *
     * @return HdElementsQuote
     */
    public function setTxtfaconnage($txtfaconnage)
    {
        $this->txtfaconnage = $txtfaconnage;

        return $this;
    }

    /**
     * Get txtfaconnage
     *
     * @return string
     */
    public function getTxtfaconnage()
    {
        return $this->txtfaconnage;
    }

    /**
     * Set txtfinitionselect
     *
     * @param string $txtfinitionselect
     *
     * @return HdElementsQuote
     */
    public function setTxtfinitionselect($txtfinitionselect)
    {
        $this->txtfinitionselect = $txtfinitionselect;

        return $this;
    }

    /**
     * Get txtfinitionselect
     *
     * @return string
     */
    public function getTxtfinitionselect()
    {
        return $this->txtfinitionselect;
    }

    /**
     * Set txtfinition
     *
     * @param string $txtfinition
     *
     * @return HdElementsQuote
     */
    public function setTxtfinition($txtfinition)
    {
        $this->txtfinition = $txtfinition;

        return $this;
    }

    /**
     * Get txtfinition
     *
     * @return string
     */
    public function getTxtfinition()
    {
        return $this->txtfinition;
    }

    /**
     * Set txtoptionsdesc
     *
     * @param string $txtoptionsdesc
     *
     * @return HdElementsQuote
     */
    public function setTxtoptionsdesc($txtoptionsdesc)
    {
        $this->txtoptionsdesc = $txtoptionsdesc;

        return $this;
    }

    /**
     * Get txtoptionsdesc
     *
     * @return string
     */
    public function getTxtoptionsdesc()
    {
        return $this->txtoptionsdesc;
    }

    /**
     * Set txtelementdescriptionselect
     *
     * @param string $txtelementdescriptionselect
     *
     * @return HdElementsQuote
     */
    public function setTxtelementdescriptionselect($txtelementdescriptionselect)
    {
        $this->txtelementdescriptionselect = $txtelementdescriptionselect;

        return $this;
    }

    /**
     * Get txtelementdescriptionselect
     *
     * @return string
     */
    public function getTxtelementdescriptionselect()
    {
        return $this->txtelementdescriptionselect;
    }

    /**
     * Set txtelementdescription
     *
     * @param string $txtelementdescription
     *
     * @return HdElementsQuote
     */
    public function setTxtelementdescription($txtelementdescription)
    {
        $this->txtelementdescription = $txtelementdescription;

        return $this;
    }

    /**
     * Get txtelementdescription
     *
     * @return string
     */
    public function getTxtelementdescription()
    {
        return $this->txtelementdescription;
    }

    /**
     * Set txtelementnbpli
     *
     * @param string $txtelementnbpli
     *
     * @return HdElementsQuote
     */
    public function setTxtelementnbpli($txtelementnbpli)
    {
        $this->txtelementnbpli = $txtelementnbpli;

        return $this;
    }

    /**
     * Get txtelementnbpli
     *
     * @return string
     */
    public function getTxtelementnbpli()
    {
        return $this->txtelementnbpli;
    }

    /**
     * Set txtelementformatouvertselect
     *
     * @param string $txtelementformatouvertselect
     *
     * @return HdElementsQuote
     */
    public function setTxtelementformatouvertselect($txtelementformatouvertselect)
    {
        $this->txtelementformatouvertselect = $txtelementformatouvertselect;

        return $this;
    }

    /**
     * Get txtelementformatouvertselect
     *
     * @return string
     */
    public function getTxtelementformatouvertselect()
    {
        return $this->txtelementformatouvertselect;
    }

    /**
     * Set txtelementformatouvert
     *
     * @param string $txtelementformatouvert
     *
     * @return HdElementsQuote
     */
    public function setTxtelementformatouvert($txtelementformatouvert)
    {
        $this->txtelementformatouvert = $txtelementformatouvert;

        return $this;
    }

    /**
     * Get txtelementformatouvert
     *
     * @return string
     */
    public function getTxtelementformatouvert()
    {
        return $this->txtelementformatouvert;
    }

    /**
     * Set idconfiguredelement
     *
     * @param integer $idconfiguredelement
     *
     * @return HdElementsQuote
     */
    public function setIdconfiguredelement($idconfiguredelement)
    {
        $this->idconfiguredelement = $idconfiguredelement;

        return $this;
    }

    /**
     * Get idconfiguredelement
     *
     * @return integer
     */
    public function getIdconfiguredelement()
    {
        return $this->idconfiguredelement;
    }

    /**
     * Set idfkquote
     *
     * @param \Admin\Entity\HdQuote $idfkquote
     *
     * @return HdElementsQuote
     */
    public function setIdfkquote(\Admin\Entity\HdQuote $idfkquote = null)
    {
        $this->idfkquote = $idfkquote;

        return $this;
    }

    /**
     * Get idfkquote
     *
     * @return \Admin\Entity\HdQuote
     */
    public function getIdfkquote()
    {
        return $this->idfkquote;
    }
}
