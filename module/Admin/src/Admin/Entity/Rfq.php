<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Rfq
 *
 * @ORM\Table(name="rfq", indexes={@ORM\Index(name="fk_quote_request_product_quote1_idx", columns={"idFkRfqProduct"}), @ORM\Index(name="idFkUser", columns={"idFkUser"}), @ORM\Index(name="idFkUser_2", columns={"idFkUser"})})
 * @ORM\Entity
 */
class Rfq
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idRfq", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idrfq;

    /**
     * @var integer
     *
     * @ORM\Column(name="representativeCode", type="integer", nullable=true)
     */
    private $representativecode;

    /**
     * @var string
     *
     * @ORM\Column(name="nameDeviseur", type="string", length=45, nullable=true)
     */
    private $namedeviseur;

    /**
     * @var string
     *
     * @ORM\Column(name="initialDeviseur", type="string", length=25, nullable=true)
     */
    private $initialdeviseur;

    /**
     * @var string
     *
     * @ORM\Column(name="titleQuote", type="string", length=255, nullable=true)
     */
    private $titlequote;

    /**
     * @var string
     *
     * @ORM\Column(name="commentTitleQuote", type="text", length=65535, nullable=true)
     */
    private $commenttitlequote;

    /**
     * @var integer
     *
     * @ORM\Column(name="quantity", type="bigint", nullable=true)
     */
    private $quantity;

    /**
     * @var string
     *
     * @ORM\Column(name="codeCustomer", type="string", length=45, nullable=true)
     */
    private $codecustomer;

    /**
     * @var string
     *
     * @ORM\Column(name="nameCustomer", type="string", length=45, nullable=true)
     */
    private $namecustomer;

    /**
     * @var string
     *
     * @ORM\Column(name="contactSeq", type="string", length=45, nullable=true)
     */
    private $contactseq;

    /**
     * @var string
     *
     * @ORM\Column(name="contactName", type="string", length=255, nullable=true)
     */
    private $contactname;

    /**
     * @var string
     *
     * @ORM\Column(name="nbElement", type="string", length=45, nullable=true)
     */
    private $nbelement;

    /**
     * @var string
     *
     * @ORM\Column(name="xmlGlobalTechData", type="text", length=65535, nullable=true)
     */
    private $xmlglobaltechdata;

    /**
     * @var string
     *
     * @ORM\Column(name="xmlPacking", type="text", length=65535, nullable=true)
     */
    private $xmlpacking;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="dateCreationRequest", type="datetime", nullable=true)
     */
    private $datecreationrequest;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="dateUpdateRequest", type="datetime", nullable=true)
     */
    private $dateupdaterequest;

    /**
     * @var string
     *
     * @ORM\Column(name="step", type="string", length=255, nullable=true)
     */
    private $step;

    /**
     * @var string
     *
     * @ORM\Column(name="estimateNumber", type="string", length=45, nullable=true)
     */
    private $estimatenumber;

    /**
     * @var string
     *
     * @ORM\Column(name="estimateVariantNumber", type="string", length=45, nullable=true)
     */
    private $estimatevariantnumber;

    /**
     * @var boolean
     *
     * @ORM\Column(name="optimizationStatus", type="boolean", nullable=false)
     */
    private $optimizationstatus = '0';

    /**
     * @var string
     *
     * @ORM\Column(name="estimateInitialPrice", type="string", length=45, nullable=true)
     */
    private $estimateinitialprice;

    /**
     * @var string
     *
     * @ORM\Column(name="estimatePrice", type="string", length=45, nullable=true)
     */
    private $estimateprice;

    /**
     * @var integer
     *
     * @ORM\Column(name="margin", type="integer", nullable=false)
     */
    private $margin = '0';

    /**
     * @var string
     *
     * @ORM\Column(name="modeCalculateMargin", type="string", length=255, nullable=true)
     */
    private $modecalculatemargin;

    /**
     * @var integer
     *
     * @ORM\Column(name="choicePacking", type="integer", nullable=false)
     */
    private $choicepacking = '1';

    /**
     * @var string
     *
     * @ORM\Column(name="commentPacking", type="text", length=65535, nullable=true)
     */
    private $commentpacking;

    /**
     * @var string
     *
     * @ORM\Column(name="estimateStatus", type="string", length=255, nullable=true)
     */
    private $estimatestatus;

    /**
     * @var string
     *
     * @ORM\Column(name="establishement", type="string", length=45, nullable=true)
     */
    private $establishement;

    /**
     * @var string
     *
     * @ORM\Column(name="delai", type="string", length=45, nullable=true)
     */
    private $delai;

    /**
     * @var boolean
     *
     * @ORM\Column(name="optionEnvoyerSeulMail", type="boolean", nullable=false)
     */
    private $optionenvoyerseulmail = '0';

    /**
     * @var integer
     *
     * @ORM\Column(name="idFormeDecoupe", type="integer", nullable=true)
     */
    private $idformedecoupe;

    /**
     * @var integer
     *
     * @ORM\Column(name="idFkRfqProduct", type="bigint", nullable=false)
     */
    private $idfkrfqproduct;

    /**
     * @var \Admin\Entity\User
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\User")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idFkUser", referencedColumnName="idUser")
     * })
     */
    private $idfkuser;



    /**
     * Get idrfq
     *
     * @return integer
     */
    public function getIdrfq()
    {
        return $this->idrfq;
    }

    /**
     * Set representativecode
     *
     * @param integer $representativecode
     *
     * @return Rfq
     */
    public function setRepresentativecode($representativecode)
    {
        $this->representativecode = $representativecode;

        return $this;
    }

    /**
     * Get representativecode
     *
     * @return integer
     */
    public function getRepresentativecode()
    {
        return $this->representativecode;
    }

    /**
     * Set namedeviseur
     *
     * @param string $namedeviseur
     *
     * @return Rfq
     */
    public function setNamedeviseur($namedeviseur)
    {
        $this->namedeviseur = $namedeviseur;

        return $this;
    }

    /**
     * Get namedeviseur
     *
     * @return string
     */
    public function getNamedeviseur()
    {
        return $this->namedeviseur;
    }

    /**
     * Set initialdeviseur
     *
     * @param string $initialdeviseur
     *
     * @return Rfq
     */
    public function setInitialdeviseur($initialdeviseur)
    {
        $this->initialdeviseur = $initialdeviseur;

        return $this;
    }

    /**
     * Get initialdeviseur
     *
     * @return string
     */
    public function getInitialdeviseur()
    {
        return $this->initialdeviseur;
    }

    /**
     * Set titlequote
     *
     * @param string $titlequote
     *
     * @return Rfq
     */
    public function setTitlequote($titlequote)
    {
        $this->titlequote = $titlequote;

        return $this;
    }

    /**
     * Get titlequote
     *
     * @return string
     */
    public function getTitlequote()
    {
        return $this->titlequote;
    }

    /**
     * Set commenttitlequote
     *
     * @param string $commenttitlequote
     *
     * @return Rfq
     */
    public function setCommenttitlequote($commenttitlequote)
    {
        $this->commenttitlequote = $commenttitlequote;

        return $this;
    }

    /**
     * Get commenttitlequote
     *
     * @return string
     */
    public function getCommenttitlequote()
    {
        return $this->commenttitlequote;
    }

    /**
     * Set quantity
     *
     * @param integer $quantity
     *
     * @return Rfq
     */
    public function setQuantity($quantity)
    {
        $this->quantity = $quantity;

        return $this;
    }

    /**
     * Get quantity
     *
     * @return integer
     */
    public function getQuantity()
    {
        return $this->quantity;
    }

    /**
     * Set codecustomer
     *
     * @param string $codecustomer
     *
     * @return Rfq
     */
    public function setCodecustomer($codecustomer)
    {
        $this->codecustomer = $codecustomer;

        return $this;
    }

    /**
     * Get codecustomer
     *
     * @return string
     */
    public function getCodecustomer()
    {
        return $this->codecustomer;
    }

    /**
     * Set namecustomer
     *
     * @param string $namecustomer
     *
     * @return Rfq
     */
    public function setNamecustomer($namecustomer)
    {
        $this->namecustomer = $namecustomer;

        return $this;
    }

    /**
     * Get namecustomer
     *
     * @return string
     */
    public function getNamecustomer()
    {
        return $this->namecustomer;
    }

    /**
     * Set contactseq
     *
     * @param string $contactseq
     *
     * @return Rfq
     */
    public function setContactseq($contactseq)
    {
        $this->contactseq = $contactseq;

        return $this;
    }

    /**
     * Get contactseq
     *
     * @return string
     */
    public function getContactseq()
    {
        return $this->contactseq;
    }

    /**
     * Set contactname
     *
     * @param string $contactname
     *
     * @return Rfq
     */
    public function setContactname($contactname)
    {
        $this->contactname = $contactname;

        return $this;
    }

    /**
     * Get contactname
     *
     * @return string
     */
    public function getContactname()
    {
        return $this->contactname;
    }

    /**
     * Set nbelement
     *
     * @param string $nbelement
     *
     * @return Rfq
     */
    public function setNbelement($nbelement)
    {
        $this->nbelement = $nbelement;

        return $this;
    }

    /**
     * Get nbelement
     *
     * @return string
     */
    public function getNbelement()
    {
        return $this->nbelement;
    }

    /**
     * Set xmlglobaltechdata
     *
     * @param string $xmlglobaltechdata
     *
     * @return Rfq
     */
    public function setXmlglobaltechdata($xmlglobaltechdata)
    {
        $this->xmlglobaltechdata = $xmlglobaltechdata;

        return $this;
    }

    /**
     * Get xmlglobaltechdata
     *
     * @return string
     */
    public function getXmlglobaltechdata()
    {
        return $this->xmlglobaltechdata;
    }

    /**
     * Set xmlpacking
     *
     * @param string $xmlpacking
     *
     * @return Rfq
     */
    public function setXmlpacking($xmlpacking)
    {
        $this->xmlpacking = $xmlpacking;

        return $this;
    }

    /**
     * Get xmlpacking
     *
     * @return string
     */
    public function getXmlpacking()
    {
        return $this->xmlpacking;
    }

    /**
     * Set datecreationrequest
     *
     * @param \DateTime $datecreationrequest
     *
     * @return Rfq
     */
    public function setDatecreationrequest($datecreationrequest)
    {
        $this->datecreationrequest = $datecreationrequest;

        return $this;
    }

    /**
     * Get datecreationrequest
     *
     * @return \DateTime
     */
    public function getDatecreationrequest()
    {
        return $this->datecreationrequest;
    }

    /**
     * Set dateupdaterequest
     *
     * @param \DateTime $dateupdaterequest
     *
     * @return Rfq
     */
    public function setDateupdaterequest($dateupdaterequest)
    {
        $this->dateupdaterequest = $dateupdaterequest;

        return $this;
    }

    /**
     * Get dateupdaterequest
     *
     * @return \DateTime
     */
    public function getDateupdaterequest()
    {
        return $this->dateupdaterequest;
    }

    /**
     * Set step
     *
     * @param string $step
     *
     * @return Rfq
     */
    public function setStep($step)
    {
        $this->step = $step;

        return $this;
    }

    /**
     * Get step
     *
     * @return string
     */
    public function getStep()
    {
        return $this->step;
    }

    /**
     * Set estimatenumber
     *
     * @param string $estimatenumber
     *
     * @return Rfq
     */
    public function setEstimatenumber($estimatenumber)
    {
        $this->estimatenumber = $estimatenumber;

        return $this;
    }

    /**
     * Get estimatenumber
     *
     * @return string
     */
    public function getEstimatenumber()
    {
        return $this->estimatenumber;
    }

    /**
     * Set estimatevariantnumber
     *
     * @param string $estimatevariantnumber
     *
     * @return Rfq
     */
    public function setEstimatevariantnumber($estimatevariantnumber)
    {
        $this->estimatevariantnumber = $estimatevariantnumber;

        return $this;
    }

    /**
     * Get estimatevariantnumber
     *
     * @return string
     */
    public function getEstimatevariantnumber()
    {
        return $this->estimatevariantnumber;
    }

    /**
     * Set optimizationstatus
     *
     * @param boolean $optimizationstatus
     *
     * @return Rfq
     */
    public function setOptimizationstatus($optimizationstatus)
    {
        $this->optimizationstatus = $optimizationstatus;

        return $this;
    }

    /**
     * Get optimizationstatus
     *
     * @return boolean
     */
    public function getOptimizationstatus()
    {
        return $this->optimizationstatus;
    }

    /**
     * Set estimateinitialprice
     *
     * @param string $estimateinitialprice
     *
     * @return Rfq
     */
    public function setEstimateinitialprice($estimateinitialprice)
    {
        $this->estimateinitialprice = $estimateinitialprice;

        return $this;
    }

    /**
     * Get estimateinitialprice
     *
     * @return string
     */
    public function getEstimateinitialprice()
    {
        return $this->estimateinitialprice;
    }

    /**
     * Set estimateprice
     *
     * @param string $estimateprice
     *
     * @return Rfq
     */
    public function setEstimateprice($estimateprice)
    {
        $this->estimateprice = $estimateprice;

        return $this;
    }

    /**
     * Get estimateprice
     *
     * @return string
     */
    public function getEstimateprice()
    {
        return $this->estimateprice;
    }

    /**
     * Set margin
     *
     * @param integer $margin
     *
     * @return Rfq
     */
    public function setMargin($margin)
    {
        $this->margin = $margin;

        return $this;
    }

    /**
     * Get margin
     *
     * @return integer
     */
    public function getMargin()
    {
        return $this->margin;
    }

    /**
     * Set modecalculatemargin
     *
     * @param string $modecalculatemargin
     *
     * @return Rfq
     */
    public function setModecalculatemargin($modecalculatemargin)
    {
        $this->modecalculatemargin = $modecalculatemargin;

        return $this;
    }

    /**
     * Get modecalculatemargin
     *
     * @return string
     */
    public function getModecalculatemargin()
    {
        return $this->modecalculatemargin;
    }

    /**
     * Set choicepacking
     *
     * @param integer $choicepacking
     *
     * @return Rfq
     */
    public function setChoicepacking($choicepacking)
    {
        $this->choicepacking = $choicepacking;

        return $this;
    }

    /**
     * Get choicepacking
     *
     * @return integer
     */
    public function getChoicepacking()
    {
        return $this->choicepacking;
    }

    /**
     * Set commentpacking
     *
     * @param string $commentpacking
     *
     * @return Rfq
     */
    public function setCommentpacking($commentpacking)
    {
        $this->commentpacking = $commentpacking;

        return $this;
    }

    /**
     * Get commentpacking
     *
     * @return string
     */
    public function getCommentpacking()
    {
        return $this->commentpacking;
    }

    /**
     * Set estimatestatus
     *
     * @param string $estimatestatus
     *
     * @return Rfq
     */
    public function setEstimatestatus($estimatestatus)
    {
        $this->estimatestatus = $estimatestatus;

        return $this;
    }

    /**
     * Get estimatestatus
     *
     * @return string
     */
    public function getEstimatestatus()
    {
        return $this->estimatestatus;
    }

    /**
     * Set establishement
     *
     * @param string $establishement
     *
     * @return Rfq
     */
    public function setEstablishement($establishement)
    {
        $this->establishement = $establishement;

        return $this;
    }

    /**
     * Get establishement
     *
     * @return string
     */
    public function getEstablishement()
    {
        return $this->establishement;
    }

    /**
     * Set delai
     *
     * @param string $delai
     *
     * @return Rfq
     */
    public function setDelai($delai)
    {
        $this->delai = $delai;

        return $this;
    }

    /**
     * Get delai
     *
     * @return string
     */
    public function getDelai()
    {
        return $this->delai;
    }

    /**
     * Set optionenvoyerseulmail
     *
     * @param boolean $optionenvoyerseulmail
     *
     * @return Rfq
     */
    public function setOptionenvoyerseulmail($optionenvoyerseulmail)
    {
        $this->optionenvoyerseulmail = $optionenvoyerseulmail;

        return $this;
    }

    /**
     * Get optionenvoyerseulmail
     *
     * @return boolean
     */
    public function getOptionenvoyerseulmail()
    {
        return $this->optionenvoyerseulmail;
    }

    /**
     * Set idformedecoupe
     *
     * @param integer $idformedecoupe
     *
     * @return Rfq
     */
    public function setIdformedecoupe($idformedecoupe)
    {
        $this->idformedecoupe = $idformedecoupe;

        return $this;
    }

    /**
     * Get idformedecoupe
     *
     * @return integer
     */
    public function getIdformedecoupe()
    {
        return $this->idformedecoupe;
    }

    /**
     * Set idfkrfqproduct
     *
     * @param integer $idfkrfqproduct
     *
     * @return Rfq
     */
    public function setIdfkrfqproduct($idfkrfqproduct)
    {
        $this->idfkrfqproduct = $idfkrfqproduct;

        return $this;
    }

    /**
     * Get idfkrfqproduct
     *
     * @return integer
     */
    public function getIdfkrfqproduct()
    {
        return $this->idfkrfqproduct;
    }

    /**
     * Set idfkuser
     *
     * @param \Admin\Entity\User $idfkuser
     *
     * @return Rfq
     */
    public function setIdfkuser(\Admin\Entity\User $idfkuser = null)
    {
        $this->idfkuser = $idfkuser;

        return $this;
    }

    /**
     * Get idfkuser
     *
     * @return \Admin\Entity\User
     */
    public function getIdfkuser()
    {
        return $this->idfkuser;
    }
}
