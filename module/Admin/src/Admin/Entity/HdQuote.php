<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * HdQuote
 *
 * @ORM\Table(name="hd_quote", indexes={@ORM\Index(name="idFkSupplier", columns={"idFkSupplier"})})
 * @ORM\Entity
 */
class HdQuote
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
     * @ORM\Column(name="dateCreationQuote", type="datetime", nullable=true)
     */
    private $datecreationquote;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="dateUpdateQuote", type="datetime", nullable=true)
     */
    private $dateupdatequote;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="dateExpiration", type="datetime", nullable=true)
     */
    private $dateexpiration;

    /**
     * @var string
     *
     * @ORM\Column(name="conditionPaiment", type="string", length=255, nullable=true)
     */
    private $conditionpaiment;

    /**
     * @var integer
     *
     * @ORM\Column(name="quoteNumber", type="bigint", nullable=true)
     */
    private $quotenumber;

    /**
     * @var integer
     *
     * @ORM\Column(name="varNumber", type="integer", nullable=false)
     */
    private $varnumber = '0';

    /**
     * @var string
     *
     * @ORM\Column(name="quoteTitle", type="text", length=65535, nullable=true)
     */
    private $quotetitle;

    /**
     * @var string
     *
     * @ORM\Column(name="quantitySelect", type="string", length=45, nullable=true)
     */
    private $quantityselect;

    /**
     * @var integer
     *
     * @ORM\Column(name="quantity", type="integer", nullable=true)
     */
    private $quantity;

    /**
     * @var string
     *
     * @ORM\Column(name="varQuantities", type="string", length=255, nullable=true)
     */
    private $varquantities;

    /**
     * @var integer
     *
     * @ORM\Column(name="delai", type="integer", nullable=true)
     */
    private $delai;

    /**
     * @var string
     *
     * @ORM\Column(name="autreContact", type="string", length=255, nullable=true)
     */
    private $autrecontact;

    /**
     * @var string
     *
     * @ORM\Column(name="emailContact", type="string", length=255, nullable=true)
     */
    private $emailcontact;

    /**
     * @var string
     *
     * @ORM\Column(name="telContact", type="string", length=255, nullable=true)
     */
    private $telcontact;

    /**
     * @var string
     *
     * @ORM\Column(name="mobileContact", type="string", length=255, nullable=true)
     */
    private $mobilecontact;

    /**
     * @var boolean
     *
     * @ORM\Column(name="optionPasEnvoiAuto", type="boolean", nullable=false)
     */
    private $optionpasenvoiauto = '0';

    /**
     * @var string
     *
     * @ORM\Column(name="txtNbModel", type="string", length=255, nullable=true)
     */
    private $txtnbmodel;

    /**
     * @var string
     *
     * @ORM\Column(name="txtAutreNbModel", type="text", length=65535, nullable=true)
     */
    private $txtautrenbmodel;

    /**
     * @var string
     *
     * @ORM\Column(name="txtOptionPao", type="string", length=255, nullable=true)
     */
    private $txtoptionpao;

    /**
     * @var string
     *
     * @ORM\Column(name="txtPrepressPao", type="text", length=65535, nullable=true)
     */
    private $txtprepresspao;

    /**
     * @var string
     *
     * @ORM\Column(name="txtDescription", type="text", length=65535, nullable=true)
     */
    private $txtdescription;

    /**
     * @var string
     *
     * @ORM\Column(name="txtAssemblageSelect", type="text", length=65535, nullable=true)
     */
    private $txtassemblageselect;

    /**
     * @var string
     *
     * @ORM\Column(name="txtAssemblage", type="text", length=65535, nullable=true)
     */
    private $txtassemblage;

    /**
     * @var string
     *
     * @ORM\Column(name="txtRemGeneral", type="text", length=65535, nullable=true)
     */
    private $txtremgeneral;

    /**
     * @var string
     *
     * @ORM\Column(name="txtEmballage", type="text", length=65535, nullable=true)
     */
    private $txtemballage;

    /**
     * @var string
     *
     * @ORM\Column(name="txtTransportSelect", type="text", length=65535, nullable=true)
     */
    private $txttransportselect;

    /**
     * @var string
     *
     * @ORM\Column(name="txtExpedition", type="text", length=65535, nullable=true)
     */
    private $txtexpedition;

    /**
     * @var string
     *
     * @ORM\Column(name="txtFinitionGenralSelect", type="text", length=65535, nullable=true)
     */
    private $txtfinitiongenralselect;

    /**
     * @var string
     *
     * @ORM\Column(name="txtFaconnageFinGenral", type="text", length=65535, nullable=true)
     */
    private $txtfaconnagefingenral;

    /**
     * @var string
     *
     * @ORM\Column(name="prixPropose", type="decimal", precision=10, scale=2, nullable=true)
     */
    private $prixpropose;

    /**
     * @var string
     *
     * @ORM\Column(name="prixPao", type="decimal", precision=10, scale=2, nullable=true)
     */
    private $prixpao;

    /**
     * @var string
     *
     * @ORM\Column(name="prixFournisseur", type="decimal", precision=10, scale=2, nullable=true)
     */
    private $prixfournisseur;

    /**
     * @var string
     *
     * @ORM\Column(name="prixValide", type="decimal", precision=10, scale=2, nullable=true)
     */
    private $prixvalide;

    /**
     * @var string
     *
     * @ORM\Column(name="quoteStatus", type="string", length=45, nullable=true)
     */
    private $quotestatus;

    /**
     * @var string
     *
     * @ORM\Column(name="adressFacturationOne", type="text", length=65535, nullable=true)
     */
    private $adressfacturationone;

    /**
     * @var string
     *
     * @ORM\Column(name="adressFacturationTwo", type="text", length=65535, nullable=true)
     */
    private $adressfacturationtwo;

    /**
     * @var string
     *
     * @ORM\Column(name="zipCodeFacturation", type="string", length=45, nullable=true)
     */
    private $zipcodefacturation;

    /**
     * @var string
     *
     * @ORM\Column(name="cityFacturation", type="string", length=255, nullable=true)
     */
    private $cityfacturation;

    /**
     * @var string
     *
     * @ORM\Column(name="txtPrecisionFacturation", type="text", length=65535, nullable=true)
     */
    private $txtprecisionfacturation;

    /**
     * @var string
     *
     * @ORM\Column(name="commercialName", type="string", length=255, nullable=true)
     */
    private $commercialname;

    /**
     * @var integer
     *
     * @ORM\Column(name="commercialCode", type="integer", nullable=true)
     */
    private $commercialcode;

    /**
     * @var string
     *
     * @ORM\Column(name="quoteSupplier", type="string", length=255, nullable=true)
     */
    private $quotesupplier;

    /**
     * @var boolean
     *
     * @ORM\Column(name="isInjectedInCrm", type="boolean", nullable=false)
     */
    private $isinjectedincrm = '0';

    /**
     * @var string
     *
     * @ORM\Column(name="txtCodeRefus", type="string", length=255, nullable=true)
     */
    private $txtcoderefus;

    /**
     * @var string
     *
     * @ORM\Column(name="txtCmtActionsRefusOrAcceptation", type="text", length=65535, nullable=true)
     */
    private $txtcmtactionsrefusoracceptation;

    /**
     * @var integer
     *
     * @ORM\Column(name="typeEmballage", type="integer", nullable=true)
     */
    private $typeemballage;

    /**
     * @var integer
     *
     * @ORM\Column(name="qteGlobalEmballage", type="integer", nullable=true)
     */
    private $qteglobalemballage;

    /**
     * @var integer
     *
     * @ORM\Column(name="idfkcontact", type="bigint", nullable=true)
     */
    private $idfkcontact;

    /**
     * @var integer
     *
     * @ORM\Column(name="idfkclient", type="bigint", nullable=true)
     */
    private $idfkclient;

    /**
     * @var integer
     *
     * @ORM\Column(name="idfkfamilyproduct", type="bigint", nullable=true)
     */
    private $idfkfamilyproduct;

    /**
     * @var integer
     *
     * @ORM\Column(name="idRfqRetenu", type="bigint", nullable=true)
     */
    private $idrfqretenu;

    /**
     * @var integer
     *
     * @ORM\Column(name="idfkUser", type="bigint", nullable=true)
     */
    private $idfkuser;

    /**
     * @var boolean
     *
     * @ORM\Column(name="signe", type="boolean", nullable=true)
     */
    private $signe = '0';

    /**
     * @var string
     *
     * @ORM\Column(name="pathsigne", type="string", length=255, nullable=true)
     */
    private $pathsigne;

    /**
     * @var boolean
     *
     * @ORM\Column(name="isUrgent", type="boolean", nullable=false)
     */
    private $isurgent = '0';

    /**
     * @var integer
     *
     * @ORM\Column(name="idProductQuote", type="bigint", nullable=true)
     */
    private $idproductquote;

    /**
     * @var integer
     *
     * @ORM\Column(name="currency_id", type="integer", nullable=true)
     */
    private $currencyId = '1';

    /**
     * @var integer
     *
     * @ORM\Column(name="project_manager_id", type="integer", nullable=false)
     */
    private $projectManagerId = '1';

    /**
     * @var \Admin\Entity\HdSupplier
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\HdSupplier")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idFkSupplier", referencedColumnName="id")
     * })
     */
    private $idfksupplier;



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
     * Set datecreationquote
     *
     * @param \DateTime $datecreationquote
     *
     * @return HdQuote
     */
    public function setDatecreationquote($datecreationquote)
    {
        $this->datecreationquote = $datecreationquote;

        return $this;
    }

    /**
     * Get datecreationquote
     *
     * @return \DateTime
     */
    public function getDatecreationquote()
    {
        return $this->datecreationquote;
    }

    /**
     * Set dateupdatequote
     *
     * @param \DateTime $dateupdatequote
     *
     * @return HdQuote
     */
    public function setDateupdatequote($dateupdatequote)
    {
        $this->dateupdatequote = $dateupdatequote;

        return $this;
    }

    /**
     * Get dateupdatequote
     *
     * @return \DateTime
     */
    public function getDateupdatequote()
    {
        return $this->dateupdatequote;
    }

    /**
     * Set dateexpiration
     *
     * @param \DateTime $dateexpiration
     *
     * @return HdQuote
     */
    public function setDateexpiration($dateexpiration)
    {
        $this->dateexpiration = $dateexpiration;

        return $this;
    }

    /**
     * Get dateexpiration
     *
     * @return \DateTime
     */
    public function getDateexpiration()
    {
        return $this->dateexpiration;
    }

    /**
     * Set conditionpaiment
     *
     * @param string $conditionpaiment
     *
     * @return HdQuote
     */
    public function setConditionpaiment($conditionpaiment)
    {
        $this->conditionpaiment = $conditionpaiment;

        return $this;
    }

    /**
     * Get conditionpaiment
     *
     * @return string
     */
    public function getConditionpaiment()
    {
        return $this->conditionpaiment;
    }

    /**
     * Set quotenumber
     *
     * @param integer $quotenumber
     *
     * @return HdQuote
     */
    public function setQuotenumber($quotenumber)
    {
        $this->quotenumber = $quotenumber;

        return $this;
    }

    /**
     * Get quotenumber
     *
     * @return integer
     */
    public function getQuotenumber()
    {
        return $this->quotenumber;
    }

    /**
     * Set varnumber
     *
     * @param integer $varnumber
     *
     * @return HdQuote
     */
    public function setVarnumber($varnumber)
    {
        $this->varnumber = $varnumber;

        return $this;
    }

    /**
     * Get varnumber
     *
     * @return integer
     */
    public function getVarnumber()
    {
        return $this->varnumber;
    }

    /**
     * Set quotetitle
     *
     * @param string $quotetitle
     *
     * @return HdQuote
     */
    public function setQuotetitle($quotetitle)
    {
        $this->quotetitle = $quotetitle;

        return $this;
    }

    /**
     * Get quotetitle
     *
     * @return string
     */
    public function getQuotetitle()
    {
        return $this->quotetitle;
    }

    /**
     * Set quantityselect
     *
     * @param string $quantityselect
     *
     * @return HdQuote
     */
    public function setQuantityselect($quantityselect)
    {
        $this->quantityselect = $quantityselect;

        return $this;
    }

    /**
     * Get quantityselect
     *
     * @return string
     */
    public function getQuantityselect()
    {
        return $this->quantityselect;
    }

    /**
     * Set quantity
     *
     * @param integer $quantity
     *
     * @return HdQuote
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
     * Set varquantities
     *
     * @param string $varquantities
     *
     * @return HdQuote
     */
    public function setVarquantities($varquantities)
    {
        $this->varquantities = $varquantities;

        return $this;
    }

    /**
     * Get varquantities
     *
     * @return string
     */
    public function getVarquantities()
    {
        return $this->varquantities;
    }

    /**
     * Set delai
     *
     * @param integer $delai
     *
     * @return HdQuote
     */
    public function setDelai($delai)
    {
        $this->delai = $delai;

        return $this;
    }

    /**
     * Get delai
     *
     * @return integer
     */
    public function getDelai()
    {
        return $this->delai;
    }

    /**
     * Set autrecontact
     *
     * @param string $autrecontact
     *
     * @return HdQuote
     */
    public function setAutrecontact($autrecontact)
    {
        $this->autrecontact = $autrecontact;

        return $this;
    }

    /**
     * Get autrecontact
     *
     * @return string
     */
    public function getAutrecontact()
    {
        return $this->autrecontact;
    }

    /**
     * Set emailcontact
     *
     * @param string $emailcontact
     *
     * @return HdQuote
     */
    public function setEmailcontact($emailcontact)
    {
        $this->emailcontact = $emailcontact;

        return $this;
    }

    /**
     * Get emailcontact
     *
     * @return string
     */
    public function getEmailcontact()
    {
        return $this->emailcontact;
    }

    /**
     * Set telcontact
     *
     * @param string $telcontact
     *
     * @return HdQuote
     */
    public function setTelcontact($telcontact)
    {
        $this->telcontact = $telcontact;

        return $this;
    }

    /**
     * Get telcontact
     *
     * @return string
     */
    public function getTelcontact()
    {
        return $this->telcontact;
    }

    /**
     * Set mobilecontact
     *
     * @param string $mobilecontact
     *
     * @return HdQuote
     */
    public function setMobilecontact($mobilecontact)
    {
        $this->mobilecontact = $mobilecontact;

        return $this;
    }

    /**
     * Get mobilecontact
     *
     * @return string
     */
    public function getMobilecontact()
    {
        return $this->mobilecontact;
    }

    /**
     * Set optionpasenvoiauto
     *
     * @param boolean $optionpasenvoiauto
     *
     * @return HdQuote
     */
    public function setOptionpasenvoiauto($optionpasenvoiauto)
    {
        $this->optionpasenvoiauto = $optionpasenvoiauto;

        return $this;
    }

    /**
     * Get optionpasenvoiauto
     *
     * @return boolean
     */
    public function getOptionpasenvoiauto()
    {
        return $this->optionpasenvoiauto;
    }

    /**
     * Set txtnbmodel
     *
     * @param string $txtnbmodel
     *
     * @return HdQuote
     */
    public function setTxtnbmodel($txtnbmodel)
    {
        $this->txtnbmodel = $txtnbmodel;

        return $this;
    }

    /**
     * Get txtnbmodel
     *
     * @return string
     */
    public function getTxtnbmodel()
    {
        return $this->txtnbmodel;
    }

    /**
     * Set txtautrenbmodel
     *
     * @param string $txtautrenbmodel
     *
     * @return HdQuote
     */
    public function setTxtautrenbmodel($txtautrenbmodel)
    {
        $this->txtautrenbmodel = $txtautrenbmodel;

        return $this;
    }

    /**
     * Get txtautrenbmodel
     *
     * @return string
     */
    public function getTxtautrenbmodel()
    {
        return $this->txtautrenbmodel;
    }

    /**
     * Set txtoptionpao
     *
     * @param string $txtoptionpao
     *
     * @return HdQuote
     */
    public function setTxtoptionpao($txtoptionpao)
    {
        $this->txtoptionpao = $txtoptionpao;

        return $this;
    }

    /**
     * Get txtoptionpao
     *
     * @return string
     */
    public function getTxtoptionpao()
    {
        return $this->txtoptionpao;
    }

    /**
     * Set txtprepresspao
     *
     * @param string $txtprepresspao
     *
     * @return HdQuote
     */
    public function setTxtprepresspao($txtprepresspao)
    {
        $this->txtprepresspao = $txtprepresspao;

        return $this;
    }

    /**
     * Get txtprepresspao
     *
     * @return string
     */
    public function getTxtprepresspao()
    {
        return $this->txtprepresspao;
    }

    /**
     * Set txtdescription
     *
     * @param string $txtdescription
     *
     * @return HdQuote
     */
    public function setTxtdescription($txtdescription)
    {
        $this->txtdescription = $txtdescription;

        return $this;
    }

    /**
     * Get txtdescription
     *
     * @return string
     */
    public function getTxtdescription()
    {
        return $this->txtdescription;
    }

    /**
     * Set txtassemblageselect
     *
     * @param string $txtassemblageselect
     *
     * @return HdQuote
     */
    public function setTxtassemblageselect($txtassemblageselect)
    {
        $this->txtassemblageselect = $txtassemblageselect;

        return $this;
    }

    /**
     * Get txtassemblageselect
     *
     * @return string
     */
    public function getTxtassemblageselect()
    {
        return $this->txtassemblageselect;
    }

    /**
     * Set txtassemblage
     *
     * @param string $txtassemblage
     *
     * @return HdQuote
     */
    public function setTxtassemblage($txtassemblage)
    {
        $this->txtassemblage = $txtassemblage;

        return $this;
    }

    /**
     * Get txtassemblage
     *
     * @return string
     */
    public function getTxtassemblage()
    {
        return $this->txtassemblage;
    }

    /**
     * Set txtremgeneral
     *
     * @param string $txtremgeneral
     *
     * @return HdQuote
     */
    public function setTxtremgeneral($txtremgeneral)
    {
        $this->txtremgeneral = $txtremgeneral;

        return $this;
    }

    /**
     * Get txtremgeneral
     *
     * @return string
     */
    public function getTxtremgeneral()
    {
        return $this->txtremgeneral;
    }

    /**
     * Set txtemballage
     *
     * @param string $txtemballage
     *
     * @return HdQuote
     */
    public function setTxtemballage($txtemballage)
    {
        $this->txtemballage = $txtemballage;

        return $this;
    }

    /**
     * Get txtemballage
     *
     * @return string
     */
    public function getTxtemballage()
    {
        return $this->txtemballage;
    }

    /**
     * Set txttransportselect
     *
     * @param string $txttransportselect
     *
     * @return HdQuote
     */
    public function setTxttransportselect($txttransportselect)
    {
        $this->txttransportselect = $txttransportselect;

        return $this;
    }

    /**
     * Get txttransportselect
     *
     * @return string
     */
    public function getTxttransportselect()
    {
        return $this->txttransportselect;
    }

    /**
     * Set txtexpedition
     *
     * @param string $txtexpedition
     *
     * @return HdQuote
     */
    public function setTxtexpedition($txtexpedition)
    {
        $this->txtexpedition = $txtexpedition;

        return $this;
    }

    /**
     * Get txtexpedition
     *
     * @return string
     */
    public function getTxtexpedition()
    {
        return $this->txtexpedition;
    }

    /**
     * Set txtfinitiongenralselect
     *
     * @param string $txtfinitiongenralselect
     *
     * @return HdQuote
     */
    public function setTxtfinitiongenralselect($txtfinitiongenralselect)
    {
        $this->txtfinitiongenralselect = $txtfinitiongenralselect;

        return $this;
    }

    /**
     * Get txtfinitiongenralselect
     *
     * @return string
     */
    public function getTxtfinitiongenralselect()
    {
        return $this->txtfinitiongenralselect;
    }

    /**
     * Set txtfaconnagefingenral
     *
     * @param string $txtfaconnagefingenral
     *
     * @return HdQuote
     */
    public function setTxtfaconnagefingenral($txtfaconnagefingenral)
    {
        $this->txtfaconnagefingenral = $txtfaconnagefingenral;

        return $this;
    }

    /**
     * Get txtfaconnagefingenral
     *
     * @return string
     */
    public function getTxtfaconnagefingenral()
    {
        return $this->txtfaconnagefingenral;
    }

    /**
     * Set prixpropose
     *
     * @param string $prixpropose
     *
     * @return HdQuote
     */
    public function setPrixpropose($prixpropose)
    {
        $this->prixpropose = $prixpropose;

        return $this;
    }

    /**
     * Get prixpropose
     *
     * @return string
     */
    public function getPrixpropose()
    {
        return $this->prixpropose;
    }

    /**
     * Set prixpao
     *
     * @param string $prixpao
     *
     * @return HdQuote
     */
    public function setPrixpao($prixpao)
    {
        $this->prixpao = $prixpao;

        return $this;
    }

    /**
     * Get prixpao
     *
     * @return string
     */
    public function getPrixpao()
    {
        return $this->prixpao;
    }

    /**
     * Set prixfournisseur
     *
     * @param string $prixfournisseur
     *
     * @return HdQuote
     */
    public function setPrixfournisseur($prixfournisseur)
    {
        $this->prixfournisseur = $prixfournisseur;

        return $this;
    }

    /**
     * Get prixfournisseur
     *
     * @return string
     */
    public function getPrixfournisseur()
    {
        return $this->prixfournisseur;
    }

    /**
     * Set prixvalide
     *
     * @param string $prixvalide
     *
     * @return HdQuote
     */
    public function setPrixvalide($prixvalide)
    {
        $this->prixvalide = $prixvalide;

        return $this;
    }

    /**
     * Get prixvalide
     *
     * @return string
     */
    public function getPrixvalide()
    {
        return $this->prixvalide;
    }

    /**
     * Set quotestatus
     *
     * @param string $quotestatus
     *
     * @return HdQuote
     */
    public function setQuotestatus($quotestatus)
    {
        $this->quotestatus = $quotestatus;

        return $this;
    }

    /**
     * Get quotestatus
     *
     * @return string
     */
    public function getQuotestatus()
    {
        return $this->quotestatus;
    }

    /**
     * Set adressfacturationone
     *
     * @param string $adressfacturationone
     *
     * @return HdQuote
     */
    public function setAdressfacturationone($adressfacturationone)
    {
        $this->adressfacturationone = $adressfacturationone;

        return $this;
    }

    /**
     * Get adressfacturationone
     *
     * @return string
     */
    public function getAdressfacturationone()
    {
        return $this->adressfacturationone;
    }

    /**
     * Set adressfacturationtwo
     *
     * @param string $adressfacturationtwo
     *
     * @return HdQuote
     */
    public function setAdressfacturationtwo($adressfacturationtwo)
    {
        $this->adressfacturationtwo = $adressfacturationtwo;

        return $this;
    }

    /**
     * Get adressfacturationtwo
     *
     * @return string
     */
    public function getAdressfacturationtwo()
    {
        return $this->adressfacturationtwo;
    }

    /**
     * Set zipcodefacturation
     *
     * @param string $zipcodefacturation
     *
     * @return HdQuote
     */
    public function setZipcodefacturation($zipcodefacturation)
    {
        $this->zipcodefacturation = $zipcodefacturation;

        return $this;
    }

    /**
     * Get zipcodefacturation
     *
     * @return string
     */
    public function getZipcodefacturation()
    {
        return $this->zipcodefacturation;
    }

    /**
     * Set cityfacturation
     *
     * @param string $cityfacturation
     *
     * @return HdQuote
     */
    public function setCityfacturation($cityfacturation)
    {
        $this->cityfacturation = $cityfacturation;

        return $this;
    }

    /**
     * Get cityfacturation
     *
     * @return string
     */
    public function getCityfacturation()
    {
        return $this->cityfacturation;
    }

    /**
     * Set txtprecisionfacturation
     *
     * @param string $txtprecisionfacturation
     *
     * @return HdQuote
     */
    public function setTxtprecisionfacturation($txtprecisionfacturation)
    {
        $this->txtprecisionfacturation = $txtprecisionfacturation;

        return $this;
    }

    /**
     * Get txtprecisionfacturation
     *
     * @return string
     */
    public function getTxtprecisionfacturation()
    {
        return $this->txtprecisionfacturation;
    }

    /**
     * Set commercialname
     *
     * @param string $commercialname
     *
     * @return HdQuote
     */
    public function setCommercialname($commercialname)
    {
        $this->commercialname = $commercialname;

        return $this;
    }

    /**
     * Get commercialname
     *
     * @return string
     */
    public function getCommercialname()
    {
        return $this->commercialname;
    }

    /**
     * Set commercialcode
     *
     * @param integer $commercialcode
     *
     * @return HdQuote
     */
    public function setCommercialcode($commercialcode)
    {
        $this->commercialcode = $commercialcode;

        return $this;
    }

    /**
     * Get commercialcode
     *
     * @return integer
     */
    public function getCommercialcode()
    {
        return $this->commercialcode;
    }

    /**
     * Set quotesupplier
     *
     * @param string $quotesupplier
     *
     * @return HdQuote
     */
    public function setQuotesupplier($quotesupplier)
    {
        $this->quotesupplier = $quotesupplier;

        return $this;
    }

    /**
     * Get quotesupplier
     *
     * @return string
     */
    public function getQuotesupplier()
    {
        return $this->quotesupplier;
    }

    /**
     * Set isinjectedincrm
     *
     * @param boolean $isinjectedincrm
     *
     * @return HdQuote
     */
    public function setIsinjectedincrm($isinjectedincrm)
    {
        $this->isinjectedincrm = $isinjectedincrm;

        return $this;
    }

    /**
     * Get isinjectedincrm
     *
     * @return boolean
     */
    public function getIsinjectedincrm()
    {
        return $this->isinjectedincrm;
    }

    /**
     * Set txtcoderefus
     *
     * @param string $txtcoderefus
     *
     * @return HdQuote
     */
    public function setTxtcoderefus($txtcoderefus)
    {
        $this->txtcoderefus = $txtcoderefus;

        return $this;
    }

    /**
     * Get txtcoderefus
     *
     * @return string
     */
    public function getTxtcoderefus()
    {
        return $this->txtcoderefus;
    }

    /**
     * Set txtcmtactionsrefusoracceptation
     *
     * @param string $txtcmtactionsrefusoracceptation
     *
     * @return HdQuote
     */
    public function setTxtcmtactionsrefusoracceptation($txtcmtactionsrefusoracceptation)
    {
        $this->txtcmtactionsrefusoracceptation = $txtcmtactionsrefusoracceptation;

        return $this;
    }

    /**
     * Get txtcmtactionsrefusoracceptation
     *
     * @return string
     */
    public function getTxtcmtactionsrefusoracceptation()
    {
        return $this->txtcmtactionsrefusoracceptation;
    }

    /**
     * Set typeemballage
     *
     * @param integer $typeemballage
     *
     * @return HdQuote
     */
    public function setTypeemballage($typeemballage)
    {
        $this->typeemballage = $typeemballage;

        return $this;
    }

    /**
     * Get typeemballage
     *
     * @return integer
     */
    public function getTypeemballage()
    {
        return $this->typeemballage;
    }

    /**
     * Set qteglobalemballage
     *
     * @param integer $qteglobalemballage
     *
     * @return HdQuote
     */
    public function setQteglobalemballage($qteglobalemballage)
    {
        $this->qteglobalemballage = $qteglobalemballage;

        return $this;
    }

    /**
     * Get qteglobalemballage
     *
     * @return integer
     */
    public function getQteglobalemballage()
    {
        return $this->qteglobalemballage;
    }

    /**
     * Set idfkcontact
     *
     * @param integer $idfkcontact
     *
     * @return HdQuote
     */
    public function setIdfkcontact($idfkcontact)
    {
        $this->idfkcontact = $idfkcontact;

        return $this;
    }

    /**
     * Get idfkcontact
     *
     * @return integer
     */
    public function getIdfkcontact()
    {
        return $this->idfkcontact;
    }

    /**
     * Set idfkclient
     *
     * @param integer $idfkclient
     *
     * @return HdQuote
     */
    public function setIdfkclient($idfkclient)
    {
        $this->idfkclient = $idfkclient;

        return $this;
    }

    /**
     * Get idfkclient
     *
     * @return integer
     */
    public function getIdfkclient()
    {
        return $this->idfkclient;
    }

    /**
     * Set idfkfamilyproduct
     *
     * @param integer $idfkfamilyproduct
     *
     * @return HdQuote
     */
    public function setIdfkfamilyproduct($idfkfamilyproduct)
    {
        $this->idfkfamilyproduct = $idfkfamilyproduct;

        return $this;
    }

    /**
     * Get idfkfamilyproduct
     *
     * @return integer
     */
    public function getIdfkfamilyproduct()
    {
        return $this->idfkfamilyproduct;
    }

    /**
     * Set idrfqretenu
     *
     * @param integer $idrfqretenu
     *
     * @return HdQuote
     */
    public function setIdrfqretenu($idrfqretenu)
    {
        $this->idrfqretenu = $idrfqretenu;

        return $this;
    }

    /**
     * Get idrfqretenu
     *
     * @return integer
     */
    public function getIdrfqretenu()
    {
        return $this->idrfqretenu;
    }

    /**
     * Set idfkuser
     *
     * @param integer $idfkuser
     *
     * @return HdQuote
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
     * Set signe
     *
     * @param boolean $signe
     *
     * @return HdQuote
     */
    public function setSigne($signe)
    {
        $this->signe = $signe;

        return $this;
    }

    /**
     * Get signe
     *
     * @return boolean
     */
    public function getSigne()
    {
        return $this->signe;
    }

    /**
     * Set pathsigne
     *
     * @param string $pathsigne
     *
     * @return HdQuote
     */
    public function setPathsigne($pathsigne)
    {
        $this->pathsigne = $pathsigne;

        return $this;
    }

    /**
     * Get pathsigne
     *
     * @return string
     */
    public function getPathsigne()
    {
        return $this->pathsigne;
    }

    /**
     * Set isurgent
     *
     * @param boolean $isurgent
     *
     * @return HdQuote
     */
    public function setIsurgent($isurgent)
    {
        $this->isurgent = $isurgent;

        return $this;
    }

    /**
     * Get isurgent
     *
     * @return boolean
     */
    public function getIsurgent()
    {
        return $this->isurgent;
    }

    /**
     * Set idproductquote
     *
     * @param integer $idproductquote
     *
     * @return HdQuote
     */
    public function setIdproductquote($idproductquote)
    {
        $this->idproductquote = $idproductquote;

        return $this;
    }

    /**
     * Get idproductquote
     *
     * @return integer
     */
    public function getIdproductquote()
    {
        return $this->idproductquote;
    }

    /**
     * Set currencyId
     *
     * @param integer $currencyId
     *
     * @return HdQuote
     */
    public function setCurrencyId($currencyId)
    {
        $this->currencyId = $currencyId;

        return $this;
    }

    /**
     * Get currencyId
     *
     * @return integer
     */
    public function getCurrencyId()
    {
        return $this->currencyId;
    }

    /**
     * Set projectManagerId
     *
     * @param integer $projectManagerId
     *
     * @return HdQuote
     */
    public function setProjectManagerId($projectManagerId)
    {
        $this->projectManagerId = $projectManagerId;

        return $this;
    }

    /**
     * Get projectManagerId
     *
     * @return integer
     */
    public function getProjectManagerId()
    {
        return $this->projectManagerId;
    }

    /**
     * Set idfksupplier
     *
     * @param \Admin\Entity\HdSupplier $idfksupplier
     *
     * @return HdQuote
     */
    public function setIdfksupplier(\Admin\Entity\HdSupplier $idfksupplier = null)
    {
        $this->idfksupplier = $idfksupplier;

        return $this;
    }

    /**
     * Get idfksupplier
     *
     * @return \Admin\Entity\HdSupplier
     */
    public function getIdfksupplier()
    {
        return $this->idfksupplier;
    }
}
