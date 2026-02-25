<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * RfqElement
 *
 * @ORM\Table(name="rfq_element", indexes={@ORM\Index(name="fk_request_product_quote_request1_idx", columns={"idFkRfq"})})
 * @ORM\Entity
 */
class RfqElement
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idRfq_elements", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idrfqElements;

    /**
     * @var integer
     *
     * @ORM\Column(name="idFormat", type="bigint", nullable=true)
     */
    private $idformat;

    /**
     * @var string
     *
     * @ORM\Column(name="widthFormat", type="string", length=45, nullable=true)
     */
    private $widthformat;

    /**
     * @var string
     *
     * @ORM\Column(name="heightFormat", type="string", length=45, nullable=true)
     */
    private $heightformat;

    /**
     * @var integer
     *
     * @ORM\Column(name="nbSections", type="integer", nullable=true)
     */
    private $nbsections;

    /**
     * @var integer
     *
     * @ORM\Column(name="nbPages", type="integer", nullable=true)
     */
    private $nbpages;

    /**
     * @var integer
     *
     * @ORM\Column(name="idPaperFam", type="bigint", nullable=true)
     */
    private $idpaperfam;

    /**
     * @var integer
     *
     * @ORM\Column(name="idPaper", type="bigint", nullable=true)
     */
    private $idpaper;

    /**
     * @var integer
     *
     * @ORM\Column(name="idPrint", type="bigint", nullable=true)
     */
    private $idprint;

    /**
     * @var integer
     *
     * @ORM\Column(name="idPage", type="bigint", nullable=true)
     */
    private $idpage;

    /**
     * @var integer
     *
     * @ORM\Column(name="numberPli", type="integer", nullable=true)
     */
    private $numberpli;

    /**
     * @var integer
     *
     * @ORM\Column(name="numberPliHeightFolds", type="integer", nullable=true)
     */
    private $numberpliheightfolds;

    /**
     * @var string
     *
     * @ORM\Column(name="xmlOptionElement", type="text", length=65535, nullable=true)
     */
    private $xmloptionelement;

    /**
     * @var integer
     *
     * @ORM\Column(name="idElement", type="bigint", nullable=true)
     */
    private $idelement;

    /**
     * @var string
     *
     * @ORM\Column(name="rfqPersoTitleElement", type="string", length=255, nullable=true)
     */
    private $rfqpersotitleelement;

    /**
     * @var string
     *
     * @ORM\Column(name="numPosition", type="string", length=45, nullable=true)
     */
    private $numposition;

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
     * Get idrfqElements
     *
     * @return integer
     */
    public function getIdrfqElements()
    {
        return $this->idrfqElements;
    }

    /**
     * Set idformat
     *
     * @param integer $idformat
     *
     * @return RfqElement
     */
    public function setIdformat($idformat)
    {
        $this->idformat = $idformat;

        return $this;
    }

    /**
     * Get idformat
     *
     * @return integer
     */
    public function getIdformat()
    {
        return $this->idformat;
    }

    /**
     * Set widthformat
     *
     * @param string $widthformat
     *
     * @return RfqElement
     */
    public function setWidthformat($widthformat)
    {
        $this->widthformat = $widthformat;

        return $this;
    }

    /**
     * Get widthformat
     *
     * @return string
     */
    public function getWidthformat()
    {
        return $this->widthformat;
    }

    /**
     * Set heightformat
     *
     * @param string $heightformat
     *
     * @return RfqElement
     */
    public function setHeightformat($heightformat)
    {
        $this->heightformat = $heightformat;

        return $this;
    }

    /**
     * Get heightformat
     *
     * @return string
     */
    public function getHeightformat()
    {
        return $this->heightformat;
    }

    /**
     * Set nbsections
     *
     * @param integer $nbsections
     *
     * @return RfqElement
     */
    public function setNbsections($nbsections)
    {
        $this->nbsections = $nbsections;

        return $this;
    }

    /**
     * Get nbsections
     *
     * @return integer
     */
    public function getNbsections()
    {
        return $this->nbsections;
    }

    /**
     * Set nbpages
     *
     * @param integer $nbpages
     *
     * @return RfqElement
     */
    public function setNbpages($nbpages)
    {
        $this->nbpages = $nbpages;

        return $this;
    }

    /**
     * Get nbpages
     *
     * @return integer
     */
    public function getNbpages()
    {
        return $this->nbpages;
    }

    /**
     * Set idpaperfam
     *
     * @param integer $idpaperfam
     *
     * @return RfqElement
     */
    public function setIdpaperfam($idpaperfam)
    {
        $this->idpaperfam = $idpaperfam;

        return $this;
    }

    /**
     * Get idpaperfam
     *
     * @return integer
     */
    public function getIdpaperfam()
    {
        return $this->idpaperfam;
    }

    /**
     * Set idpaper
     *
     * @param integer $idpaper
     *
     * @return RfqElement
     */
    public function setIdpaper($idpaper)
    {
        $this->idpaper = $idpaper;

        return $this;
    }

    /**
     * Get idpaper
     *
     * @return integer
     */
    public function getIdpaper()
    {
        return $this->idpaper;
    }

    /**
     * Set idprint
     *
     * @param integer $idprint
     *
     * @return RfqElement
     */
    public function setIdprint($idprint)
    {
        $this->idprint = $idprint;

        return $this;
    }

    /**
     * Get idprint
     *
     * @return integer
     */
    public function getIdprint()
    {
        return $this->idprint;
    }

    /**
     * Set idpage
     *
     * @param integer $idpage
     *
     * @return RfqElement
     */
    public function setIdpage($idpage)
    {
        $this->idpage = $idpage;

        return $this;
    }

    /**
     * Get idpage
     *
     * @return integer
     */
    public function getIdpage()
    {
        return $this->idpage;
    }

    /**
     * Set numberpli
     *
     * @param integer $numberpli
     *
     * @return RfqElement
     */
    public function setNumberpli($numberpli)
    {
        $this->numberpli = $numberpli;

        return $this;
    }

    /**
     * Get numberpli
     *
     * @return integer
     */
    public function getNumberpli()
    {
        return $this->numberpli;
    }

    /**
     * Set numberpliheightfolds
     *
     * @param integer $numberpliheightfolds
     *
     * @return RfqElement
     */
    public function setNumberpliheightfolds($numberpliheightfolds)
    {
        $this->numberpliheightfolds = $numberpliheightfolds;

        return $this;
    }

    /**
     * Get numberpliheightfolds
     *
     * @return integer
     */
    public function getNumberpliheightfolds()
    {
        return $this->numberpliheightfolds;
    }

    /**
     * Set xmloptionelement
     *
     * @param string $xmloptionelement
     *
     * @return RfqElement
     */
    public function setXmloptionelement($xmloptionelement)
    {
        $this->xmloptionelement = $xmloptionelement;

        return $this;
    }

    /**
     * Get xmloptionelement
     *
     * @return string
     */
    public function getXmloptionelement()
    {
        return $this->xmloptionelement;
    }

    /**
     * Set idelement
     *
     * @param integer $idelement
     *
     * @return RfqElement
     */
    public function setIdelement($idelement)
    {
        $this->idelement = $idelement;

        return $this;
    }

    /**
     * Get idelement
     *
     * @return integer
     */
    public function getIdelement()
    {
        return $this->idelement;
    }

    /**
     * Set rfqpersotitleelement
     *
     * @param string $rfqpersotitleelement
     *
     * @return RfqElement
     */
    public function setRfqpersotitleelement($rfqpersotitleelement)
    {
        $this->rfqpersotitleelement = $rfqpersotitleelement;

        return $this;
    }

    /**
     * Get rfqpersotitleelement
     *
     * @return string
     */
    public function getRfqpersotitleelement()
    {
        return $this->rfqpersotitleelement;
    }

    /**
     * Set numposition
     *
     * @param string $numposition
     *
     * @return RfqElement
     */
    public function setNumposition($numposition)
    {
        $this->numposition = $numposition;

        return $this;
    }

    /**
     * Get numposition
     *
     * @return string
     */
    public function getNumposition()
    {
        return $this->numposition;
    }

    /**
     * Set idfkrfq
     *
     * @param \Admin\Entity\Rfq $idfkrfq
     *
     * @return RfqElement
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
