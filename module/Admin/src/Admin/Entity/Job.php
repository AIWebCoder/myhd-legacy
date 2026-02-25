<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Job
 *
 * @ORM\Table(name="job", uniqueConstraints={@ORM\UniqueConstraint(name="id_UNIQUE", columns={"idJob"})}, indexes={@ORM\Index(name="fk_JOBS_JOBS_STATUS1_idx", columns={"jobstatusid"}), @ORM\Index(name="fk_JOBS_JOBS_STATES1_idx", columns={"jobstatesid"}), @ORM\Index(name="fk_JOBS_CONTACTS1_idx", columns={"contactsid"}), @ORM\Index(name="customerid", columns={"customerid"}), @ORM\Index(name="packingId", columns={"packingId"}), @ORM\Index(name="productId", columns={"productId"}), @ORM\Index(name="prepressId", columns={"prepressId"}), @ORM\Index(name="jobnumber", columns={"jobnumber"}), @ORM\Index(name="identifiantProduit", columns={"identifiantProduit"}), @ORM\Index(name="order_prinflux", columns={"order_prinflux"}), @ORM\Index(name="is_printflux", columns={"is_printflux"}), @ORM\Index(name="jobnumber_printflux", columns={"jobnumber_printflux"}), @ORM\Index(name="id_amalgame", columns={"id_amalgame"}), @ORM\Index(name="idJob", columns={"idJob"}), @ORM\Index(name="idFkSupplier", columns={"idFkSupplier"}), @ORM\Index(name="id_jobstatusproduction", columns={"id_jobstatusproduction"}), @ORM\Index(name="ifkquote", columns={"ifkquote"}), @ORM\Index(name="is_myhdcommande", columns={"is_myhdcommande"}), @ORM\Index(name="idFacture", columns={"idFacture"}), @ORM\Index(name="Idfkuser", columns={"Idfkuser"})})
 * @ORM\Entity
 */
class Job
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idJob", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idjob;

    /**
     * @var string
     *
     * @ORM\Column(name="jobnumber", type="string", length=45, nullable=true)
     */
    private $jobnumber;

    /**
     * @var string
     *
     * @ORM\Column(name="numWTP", type="string", length=15, nullable=true)
     */
    private $numwtp;

    /**
     * @var string
     *
     * @ORM\Column(name="numberCdePrintFlux", type="text", length=65535, nullable=true)
     */
    private $numbercdeprintflux;

    /**
     * @var integer
     *
     * @ORM\Column(name="numcsp", type="bigint", nullable=true)
     */
    private $numcsp;

    /**
     * @var integer
     *
     * @ORM\Column(name="versioncsp", type="integer", nullable=true)
     */
    private $versioncsp;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="date", type="date", nullable=true)
     */
    private $date;

    /**
     * @var string
     *
     * @ORM\Column(name="title", type="text", length=65535, nullable=true)
     */
    private $title;

    /**
     * @var string
     *
     * @ORM\Column(name="product", type="string", length=255, nullable=true)
     */
    private $product;

    /**
     * @var string
     *
     * @ORM\Column(name="quantity", type="string", length=45, nullable=true)
     */
    private $quantity;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="batdate", type="date", nullable=true)
     */
    private $batdate;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="batSendmailDate", type="datetime", nullable=true)
     */
    private $batsendmaildate;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="batFirstRevivalMailDate", type="datetime", nullable=true)
     */
    private $batfirstrevivalmaildate;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="batLastRevivalMailDate", type="datetime", nullable=true)
     */
    private $batlastrevivalmaildate;

    /**
     * @var integer
     *
     * @ORM\Column(name="successSendMailBat", type="integer", nullable=true)
     */
    private $successsendmailbat = '3';

    /**
     * @var integer
     *
     * @ORM\Column(name="cptRevival", type="integer", nullable=false)
     */
    private $cptrevival = '0';

    /**
     * @var boolean
     *
     * @ORM\Column(name="isAutorizeToAutoRevival", type="boolean", nullable=true)
     */
    private $isautorizetoautorevival = '1';

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="departuredate", type="date", nullable=true)
     */
    private $departuredate;

    /**
     * @var string
     *
     * @ORM\Column(name="departureState", type="string", length=45, nullable=true)
     */
    private $departurestate;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="printDate", type="date", nullable=true)
     */
    private $printdate;

    /**
     * @var string
     *
     * @ORM\Column(name="printState", type="string", length=45, nullable=true)
     */
    private $printstate;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="finishingDate", type="date", nullable=true)
     */
    private $finishingdate;

    /**
     * @var string
     *
     * @ORM\Column(name="finishingState", type="string", length=45, nullable=true)
     */
    private $finishingstate;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="bipDate", type="date", nullable=true)
     */
    private $bipdate;

    /**
     * @var string
     *
     * @ORM\Column(name="fabname", type="string", length=45, nullable=true)
     */
    private $fabname;

    /**
     * @var string
     *
     * @ORM\Column(name="token", type="string", length=255, nullable=true)
     */
    private $token;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="tokenDate", type="datetime", nullable=true)
     */
    private $tokendate;

    /**
     * @var integer
     *
     * @ORM\Column(name="contactsid", type="bigint", nullable=true)
     */
    private $contactsid;

    /**
     * @var integer
     *
     * @ORM\Column(name="customerid", type="bigint", nullable=false)
     */
    private $customerid;

    /**
     * @var string
     *
     * @ORM\Column(name="nbmodels", type="string", length=45, nullable=true)
     */
    private $nbmodels;

    /**
     * @var string
     *
     * @ORM\Column(name="xml_techdatas", type="text", length=65535, nullable=true)
     */
    private $xmlTechdatas;

    /**
     * @var string
     *
     * @ORM\Column(name="estimatePrice", type="string", length=45, nullable=true)
     */
    private $estimateprice;

    /**
     * @var string
     *
     * @ORM\Column(name="price", type="decimal", precision=10, scale=2, nullable=true)
     */
    private $price;

    /**
     * @var string
     *
     * @ORM\Column(name="priceFournisseur", type="decimal", precision=10, scale=2, nullable=true)
     */
    private $pricefournisseur;

    /**
     * @var string
     *
     * @ORM\Column(name="pricePao", type="decimal", precision=10, scale=2, nullable=true)
     */
    private $pricepao;

    /**
     * @var string
     *
     * @ORM\Column(name="priceCommission", type="decimal", precision=10, scale=2, nullable=true)
     */
    private $pricecommission;

    /**
     * @var string
     *
     * @ORM\Column(name="PriceOldCommission", type="decimal", precision=10, scale=2, nullable=true)
     */
    private $priceoldcommission;

    /**
     * @var string
     *
     * @ORM\Column(name="totalTaxCsp", type="decimal", precision=10, scale=2, nullable=true)
     */
    private $totaltaxcsp;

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
     * @var string
     *
     * @ORM\Column(name="oldJobNumber", type="string", length=45, nullable=true)
     */
    private $oldjobnumber;

    /**
     * @var string
     *
     * @ORM\Column(name="productRef", type="text", length=65535, nullable=true)
     */
    private $productref;

    /**
     * @var string
     *
     * @ORM\Column(name="orderNumber", type="string", length=45, nullable=true)
     */
    private $ordernumber;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="expeditionPrevueDate", type="datetime", nullable=true)
     */
    private $expeditionprevuedate;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="deliveryDate", type="date", nullable=true)
     */
    private $deliverydate;

    /**
     * @var string
     *
     * @ORM\Column(name="deliveryName", type="string", length=255, nullable=true)
     */
    private $deliveryname;

    /**
     * @var string
     *
     * @ORM\Column(name="thirdPartyRef", type="text", length=65535, nullable=true)
     */
    private $thirdpartyref;

    /**
     * @var string
     *
     * @ORM\Column(name="printingNotes", type="text", length=65535, nullable=true)
     */
    private $printingnotes;

    /**
     * @var string
     *
     * @ORM\Column(name="finishingNotes", type="text", length=65535, nullable=true)
     */
    private $finishingnotes;

    /**
     * @var string
     *
     * @ORM\Column(name="deliveryNotes", type="text", length=65535, nullable=true)
     */
    private $deliverynotes;

    /**
     * @var string
     *
     * @ORM\Column(name="finishingInformations", type="text", length=65535, nullable=true)
     */
    private $finishinginformations;

    /**
     * @var string
     *
     * @ORM\Column(name="invoicingInformations", type="text", length=65535, nullable=true)
     */
    private $invoicinginformations;

    /**
     * @var string
     *
     * @ORM\Column(name="SalesRepresentativeCode", type="string", length=45, nullable=true)
     */
    private $salesrepresentativecode;

    /**
     * @var string
     *
     * @ORM\Column(name="SalesRepresentativeName", type="string", length=255, nullable=true)
     */
    private $salesrepresentativename;

    /**
     * @var integer
     *
     * @ORM\Column(name="gamesys", type="integer", nullable=true)
     */
    private $gamesys;

    /**
     * @var string
     *
     * @ORM\Column(name="txtEmballage", type="string", length=255, nullable=true)
     */
    private $txtemballage;

    /**
     * @var boolean
     *
     * @ORM\Column(name="webToEasily", type="boolean", nullable=true)
     */
    private $webtoeasily = '0';

    /**
     * @var boolean
     *
     * @ORM\Column(name="webserviceWebToEasily", type="boolean", nullable=false)
     */
    private $webservicewebtoeasily = '0';

    /**
     * @var boolean
     *
     * @ORM\Column(name="is_amalgame", type="boolean", nullable=false)
     */
    private $isAmalgame = '0';

    /**
     * @var string
     *
     * @ORM\Column(name="path_file_amalgame", type="text", length=65535, nullable=true)
     */
    private $pathFileAmalgame;

    /**
     * @var boolean
     *
     * @ORM\Column(name="auto_impression", type="boolean", nullable=false)
     */
    private $autoImpression = '0';

    /**
     * @var integer
     *
     * @ORM\Column(name="num_panier", type="integer", nullable=true)
     */
    private $numPanier;

    /**
     * @var string
     *
     * @ORM\Column(name="numColis", type="string", length=255, nullable=true)
     */
    private $numcolis;

    /**
     * @var string
     *
     * @ORM\Column(name="urlTracking", type="text", length=65535, nullable=true)
     */
    private $urltracking;

    /**
     * @var boolean
     *
     * @ORM\Column(name="planified", type="boolean", nullable=false)
     */
    private $planified = '0';

    /**
     * @var boolean
     *
     * @ORM\Column(name="delai_imperative", type="boolean", nullable=false)
     */
    private $delaiImperative = '0';

    /**
     * @var boolean
     *
     * @ORM\Column(name="is_printflux", type="boolean", nullable=false)
     */
    private $isPrintflux = '0';

    /**
     * @var boolean
     *
     * @ORM\Column(name="notifMailExpedition", type="boolean", nullable=false)
     */
    private $notifmailexpedition = '1';

    /**
     * @var string
     *
     * @ORM\Column(name="jobnumber_printflux", type="string", length=255, nullable=true)
     */
    private $jobnumberPrintflux;

    /**
     * @var string
     *
     * @ORM\Column(name="order_prinflux", type="string", length=255, nullable=true)
     */
    private $orderPrinflux;

    /**
     * @var string
     *
     * @ORM\Column(name="id_amalgame", type="string", length=255, nullable=true)
     */
    private $idAmalgame;

    /**
     * @var string
     *
     * @ORM\Column(name="idclientpintflux", type="string", length=255, nullable=true)
     */
    private $idclientpintflux;

    /**
     * @var string
     *
     * @ORM\Column(name="identifiantProduit", type="string", length=255, nullable=true)
     */
    private $identifiantproduit;

    /**
     * @var string
     *
     * @ORM\Column(name="formatpf", type="string", length=255, nullable=true)
     */
    private $formatpf;

    /**
     * @var string
     *
     * @ORM\Column(name="profilpf", type="string", length=255, nullable=true)
     */
    private $profilpf;

    /**
     * @var string
     *
     * @ORM\Column(name="paperpf", type="string", length=255, nullable=true)
     */
    private $paperpf;

    /**
     * @var boolean
     *
     * @ORM\Column(name="manuelle", type="boolean", nullable=true)
     */
    private $manuelle;

    /**
     * @var string
     *
     * @ORM\Column(name="idexport", type="string", length=255, nullable=true)
     */
    private $idexport;

    /**
     * @var string
     *
     * @ORM\Column(name="idlogpf", type="string", length=255, nullable=true)
     */
    private $idlogpf;

    /**
     * @var integer
     *
     * @ORM\Column(name="exportid", type="integer", nullable=true)
     */
    private $exportid;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="date_etat_cmd", type="datetime", nullable=true)
     */
    private $dateEtatCmd;

    /**
     * @var string
     *
     * @ORM\Column(name="num_commande_externe", type="string", length=255, nullable=true)
     */
    private $numCommandeExterne;

    /**
     * @var integer
     *
     * @ORM\Column(name="delaiSouhaiteAb", type="integer", nullable=true)
     */
    private $delaisouhaiteab;

    /**
     * @var boolean
     *
     * @ORM\Column(name="is_myhdcommande", type="boolean", nullable=true)
     */
    private $isMyhdcommande = '0';

    /**
     * @var boolean
     *
     * @ORM\Column(name="revised", type="boolean", nullable=false)
     */
    private $revised = '0';

    /**
     * @var boolean
     *
     * @ORM\Column(name="selected", type="boolean", nullable=false)
     */
    private $selected = '0';

    /**
     * @var integer
     *
     * @ORM\Column(name="delaiLivraisonFr", type="integer", nullable=true)
     */
    private $delailivraisonfr = '0';

    /**
     * @var integer
     *
     * @ORM\Column(name="quantite_expedie_job", type="integer", nullable=true)
     */
    private $quantiteExpedieJob;

    /**
     * @var string
     *
     * @ORM\Column(name="linkVisualSm", type="string", length=255, nullable=true)
     */
    private $linkvisualsm;

    /**
     * @var string
     *
     * @ORM\Column(name="linkVisualMd", type="string", length=255, nullable=true)
     */
    private $linkvisualmd;

    /**
     * @var string
     *
     * @ORM\Column(name="linkVisualLg", type="string", length=255, nullable=true)
     */
    private $linkvisuallg;

    /**
     * @var string
     *
     * @ORM\Column(name="linkVisualPdf", type="string", length=255, nullable=true)
     */
    private $linkvisualpdf;

    /**
     * @var string
     *
     * @ORM\Column(name="numBdcExterne", type="string", length=255, nullable=true)
     */
    private $numbdcexterne;

    /**
     * @var string
     *
     * @ORM\Column(name="codeImputation", type="string", length=255, nullable=true)
     */
    private $codeimputation;

    /**
     * @var string
     *
     * @ORM\Column(name="comment", type="string", length=255, nullable=true)
     */
    private $comment;

    /**
     * @var string
     *
     * @ORM\Column(name="prixLivraison", type="string", length=255, nullable=true)
     */
    private $prixlivraison;

    /**
     * @var string
     *
     * @ORM\Column(name="LINKPDFBAT", type="string", length=255, nullable=true)
     */
    private $linkpdfbat;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="datemodifsynchrowtp", type="datetime", nullable=true)
     */
    private $datemodifsynchrowtp;

    /**
     * @var integer
     *
     * @ORM\Column(name="Commercialcode", type="integer", nullable=true)
     */
    private $commercialcode;

    /**
     * @var string
     *
     * @ORM\Column(name="Commercialname", type="string", length=255, nullable=true)
     */
    private $commercialname;

    /**
     * @var integer
     *
     * @ORM\Column(name="idfab", type="bigint", nullable=true)
     */
    private $idfab;

    /**
     * @var boolean
     *
     * @ORM\Column(name="isactive_cmd", type="boolean", nullable=false)
     */
    private $isactiveCmd = '1';

    /**
     * @var boolean
     *
     * @ORM\Column(name="priseencharge", type="boolean", nullable=true)
     */
    private $priseencharge = '0';

    /**
     * @var string
     *
     * @ORM\Column(name="priseenchargefrs", type="string", length=255, nullable=true)
     */
    private $priseenchargefrs;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="priseenchargedate", type="datetime", nullable=true)
     */
    private $priseenchargedate;

    /**
     * @var string
     *
     * @ORM\Column(name="frsname", type="string", length=255, nullable=true)
     */
    private $frsname;

    /**
     * @var boolean
     *
     * @ORM\Column(name="isAssociedWithFactureFromXls", type="boolean", nullable=true)
     */
    private $isassociedwithfacturefromxls = '0';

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
     * @var \Admin\Entity\Packing
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\Packing")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="packingId", referencedColumnName="idPacking")
     * })
     */
    private $packingid;

    /**
     * @var \Admin\Entity\Prepress
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\Prepress")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="prepressId", referencedColumnName="idPrepress")
     * })
     */
    private $prepressid;

    /**
     * @var \Admin\Entity\Product
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\Product")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="productId", referencedColumnName="idProduct")
     * })
     */
    private $productid;

    /**
     * @var \Admin\Entity\Jobstate
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\Jobstate")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="jobstatesid", referencedColumnName="id")
     * })
     */
    private $jobstatesid;

    /**
     * @var \Admin\Entity\Jobstatus
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\Jobstatus")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="jobstatusid", referencedColumnName="id")
     * })
     */
    private $jobstatusid;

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
     * @var \Admin\Entity\Jobstatusproduction
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\Jobstatusproduction")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_jobstatusproduction", referencedColumnName="id")
     * })
     */
    private $idJobstatusproduction;

    /**
     * @var \Admin\Entity\HdQuote
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\HdQuote")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="ifkquote", referencedColumnName="id")
     * })
     */
    private $ifkquote;

    /**
     * @var \Admin\Entity\HdFacture
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\HdFacture")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idFacture", referencedColumnName="id")
     * })
     */
    private $idfacture;

    /**
     * @var \Admin\Entity\User
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\User")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="Idfkuser", referencedColumnName="idUser")
     * })
     */
    private $idfkuser;



    /**
     * Get idjob
     *
     * @return integer
     */
    public function getIdjob()
    {
        return $this->idjob;
    }

    /**
     * Set jobnumber
     *
     * @param string $jobnumber
     *
     * @return Job
     */
    public function setJobnumber($jobnumber)
    {
        $this->jobnumber = $jobnumber;

        return $this;
    }

    /**
     * Get jobnumber
     *
     * @return string
     */
    public function getJobnumber()
    {
        return $this->jobnumber;
    }

    /**
     * Set numwtp
     *
     * @param string $numwtp
     *
     * @return Job
     */
    public function setNumwtp($numwtp)
    {
        $this->numwtp = $numwtp;

        return $this;
    }

    /**
     * Get numwtp
     *
     * @return string
     */
    public function getNumwtp()
    {
        return $this->numwtp;
    }

    /**
     * Set numbercdeprintflux
     *
     * @param string $numbercdeprintflux
     *
     * @return Job
     */
    public function setNumbercdeprintflux($numbercdeprintflux)
    {
        $this->numbercdeprintflux = $numbercdeprintflux;

        return $this;
    }

    /**
     * Get numbercdeprintflux
     *
     * @return string
     */
    public function getNumbercdeprintflux()
    {
        return $this->numbercdeprintflux;
    }

    /**
     * Set numcsp
     *
     * @param integer $numcsp
     *
     * @return Job
     */
    public function setNumcsp($numcsp)
    {
        $this->numcsp = $numcsp;

        return $this;
    }

    /**
     * Get numcsp
     *
     * @return integer
     */
    public function getNumcsp()
    {
        return $this->numcsp;
    }

    /**
     * Set versioncsp
     *
     * @param integer $versioncsp
     *
     * @return Job
     */
    public function setVersioncsp($versioncsp)
    {
        $this->versioncsp = $versioncsp;

        return $this;
    }

    /**
     * Get versioncsp
     *
     * @return integer
     */
    public function getVersioncsp()
    {
        return $this->versioncsp;
    }

    /**
     * Set date
     *
     * @param \DateTime $date
     *
     * @return Job
     */
    public function setDate($date)
    {
        $this->date = $date;

        return $this;
    }

    /**
     * Get date
     *
     * @return \DateTime
     */
    public function getDate()
    {
        return $this->date;
    }

    /**
     * Set title
     *
     * @param string $title
     *
     * @return Job
     */
    public function setTitle($title)
    {
        $this->title = $title;

        return $this;
    }

    /**
     * Get title
     *
     * @return string
     */
    public function getTitle()
    {
        return $this->title;
    }

    /**
     * Set product
     *
     * @param string $product
     *
     * @return Job
     */
    public function setProduct($product)
    {
        $this->product = $product;

        return $this;
    }

    /**
     * Get product
     *
     * @return string
     */
    public function getProduct()
    {
        return $this->product;
    }

    /**
     * Set quantity
     *
     * @param string $quantity
     *
     * @return Job
     */
    public function setQuantity($quantity)
    {
        $this->quantity = $quantity;

        return $this;
    }

    /**
     * Get quantity
     *
     * @return string
     */
    public function getQuantity()
    {
        return $this->quantity;
    }

    /**
     * Set batdate
     *
     * @param \DateTime $batdate
     *
     * @return Job
     */
    public function setBatdate($batdate)
    {
        $this->batdate = $batdate;

        return $this;
    }

    /**
     * Get batdate
     *
     * @return \DateTime
     */
    public function getBatdate()
    {
        return $this->batdate;
    }

    /**
     * Set batsendmaildate
     *
     * @param \DateTime $batsendmaildate
     *
     * @return Job
     */
    public function setBatsendmaildate($batsendmaildate)
    {
        $this->batsendmaildate = $batsendmaildate;

        return $this;
    }

    /**
     * Get batsendmaildate
     *
     * @return \DateTime
     */
    public function getBatsendmaildate()
    {
        return $this->batsendmaildate;
    }

    /**
     * Set batfirstrevivalmaildate
     *
     * @param \DateTime $batfirstrevivalmaildate
     *
     * @return Job
     */
    public function setBatfirstrevivalmaildate($batfirstrevivalmaildate)
    {
        $this->batfirstrevivalmaildate = $batfirstrevivalmaildate;

        return $this;
    }

    /**
     * Get batfirstrevivalmaildate
     *
     * @return \DateTime
     */
    public function getBatfirstrevivalmaildate()
    {
        return $this->batfirstrevivalmaildate;
    }

    /**
     * Set batlastrevivalmaildate
     *
     * @param \DateTime $batlastrevivalmaildate
     *
     * @return Job
     */
    public function setBatlastrevivalmaildate($batlastrevivalmaildate)
    {
        $this->batlastrevivalmaildate = $batlastrevivalmaildate;

        return $this;
    }

    /**
     * Get batlastrevivalmaildate
     *
     * @return \DateTime
     */
    public function getBatlastrevivalmaildate()
    {
        return $this->batlastrevivalmaildate;
    }

    /**
     * Set successsendmailbat
     *
     * @param integer $successsendmailbat
     *
     * @return Job
     */
    public function setSuccesssendmailbat($successsendmailbat)
    {
        $this->successsendmailbat = $successsendmailbat;

        return $this;
    }

    /**
     * Get successsendmailbat
     *
     * @return integer
     */
    public function getSuccesssendmailbat()
    {
        return $this->successsendmailbat;
    }

    /**
     * Set cptrevival
     *
     * @param integer $cptrevival
     *
     * @return Job
     */
    public function setCptrevival($cptrevival)
    {
        $this->cptrevival = $cptrevival;

        return $this;
    }

    /**
     * Get cptrevival
     *
     * @return integer
     */
    public function getCptrevival()
    {
        return $this->cptrevival;
    }

    /**
     * Set isautorizetoautorevival
     *
     * @param boolean $isautorizetoautorevival
     *
     * @return Job
     */
    public function setIsautorizetoautorevival($isautorizetoautorevival)
    {
        $this->isautorizetoautorevival = $isautorizetoautorevival;

        return $this;
    }

    /**
     * Get isautorizetoautorevival
     *
     * @return boolean
     */
    public function getIsautorizetoautorevival()
    {
        return $this->isautorizetoautorevival;
    }

    /**
     * Set departuredate
     *
     * @param \DateTime $departuredate
     *
     * @return Job
     */
    public function setDeparturedate($departuredate)
    {
        $this->departuredate = $departuredate;

        return $this;
    }

    /**
     * Get departuredate
     *
     * @return \DateTime
     */
    public function getDeparturedate()
    {
        return $this->departuredate;
    }

    /**
     * Set departurestate
     *
     * @param string $departurestate
     *
     * @return Job
     */
    public function setDeparturestate($departurestate)
    {
        $this->departurestate = $departurestate;

        return $this;
    }

    /**
     * Get departurestate
     *
     * @return string
     */
    public function getDeparturestate()
    {
        return $this->departurestate;
    }

    /**
     * Set printdate
     *
     * @param \DateTime $printdate
     *
     * @return Job
     */
    public function setPrintdate($printdate)
    {
        $this->printdate = $printdate;

        return $this;
    }

    /**
     * Get printdate
     *
     * @return \DateTime
     */
    public function getPrintdate()
    {
        return $this->printdate;
    }

    /**
     * Set printstate
     *
     * @param string $printstate
     *
     * @return Job
     */
    public function setPrintstate($printstate)
    {
        $this->printstate = $printstate;

        return $this;
    }

    /**
     * Get printstate
     *
     * @return string
     */
    public function getPrintstate()
    {
        return $this->printstate;
    }

    /**
     * Set finishingdate
     *
     * @param \DateTime $finishingdate
     *
     * @return Job
     */
    public function setFinishingdate($finishingdate)
    {
        $this->finishingdate = $finishingdate;

        return $this;
    }

    /**
     * Get finishingdate
     *
     * @return \DateTime
     */
    public function getFinishingdate()
    {
        return $this->finishingdate;
    }

    /**
     * Set finishingstate
     *
     * @param string $finishingstate
     *
     * @return Job
     */
    public function setFinishingstate($finishingstate)
    {
        $this->finishingstate = $finishingstate;

        return $this;
    }

    /**
     * Get finishingstate
     *
     * @return string
     */
    public function getFinishingstate()
    {
        return $this->finishingstate;
    }

    /**
     * Set bipdate
     *
     * @param \DateTime $bipdate
     *
     * @return Job
     */
    public function setBipdate($bipdate)
    {
        $this->bipdate = $bipdate;

        return $this;
    }

    /**
     * Get bipdate
     *
     * @return \DateTime
     */
    public function getBipdate()
    {
        return $this->bipdate;
    }

    /**
     * Set fabname
     *
     * @param string $fabname
     *
     * @return Job
     */
    public function setFabname($fabname)
    {
        $this->fabname = $fabname;

        return $this;
    }

    /**
     * Get fabname
     *
     * @return string
     */
    public function getFabname()
    {
        return $this->fabname;
    }

    /**
     * Set token
     *
     * @param string $token
     *
     * @return Job
     */
    public function setToken($token)
    {
        $this->token = $token;

        return $this;
    }

    /**
     * Get token
     *
     * @return string
     */
    public function getToken()
    {
        return $this->token;
    }

    /**
     * Set tokendate
     *
     * @param \DateTime $tokendate
     *
     * @return Job
     */
    public function setTokendate($tokendate)
    {
        $this->tokendate = $tokendate;

        return $this;
    }

    /**
     * Get tokendate
     *
     * @return \DateTime
     */
    public function getTokendate()
    {
        return $this->tokendate;
    }

    /**
     * Set contactsid
     *
     * @param integer $contactsid
     *
     * @return Job
     */
    public function setContactsid($contactsid)
    {
        $this->contactsid = $contactsid;

        return $this;
    }

    /**
     * Get contactsid
     *
     * @return integer
     */
    public function getContactsid()
    {
        return $this->contactsid;
    }

    /**
     * Set customerid
     *
     * @param integer $customerid
     *
     * @return Job
     */
    public function setCustomerid($customerid)
    {
        $this->customerid = $customerid;

        return $this;
    }

    /**
     * Get customerid
     *
     * @return integer
     */
    public function getCustomerid()
    {
        return $this->customerid;
    }

    /**
     * Set nbmodels
     *
     * @param string $nbmodels
     *
     * @return Job
     */
    public function setNbmodels($nbmodels)
    {
        $this->nbmodels = $nbmodels;

        return $this;
    }

    /**
     * Get nbmodels
     *
     * @return string
     */
    public function getNbmodels()
    {
        return $this->nbmodels;
    }

    /**
     * Set xmlTechdatas
     *
     * @param string $xmlTechdatas
     *
     * @return Job
     */
    public function setXmlTechdatas($xmlTechdatas)
    {
        $this->xmlTechdatas = $xmlTechdatas;

        return $this;
    }

    /**
     * Get xmlTechdatas
     *
     * @return string
     */
    public function getXmlTechdatas()
    {
        return $this->xmlTechdatas;
    }

    /**
     * Set estimateprice
     *
     * @param string $estimateprice
     *
     * @return Job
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
     * Set price
     *
     * @param string $price
     *
     * @return Job
     */
    public function setPrice($price)
    {
        $this->price = $price;

        return $this;
    }

    /**
     * Get price
     *
     * @return string
     */
    public function getPrice()
    {
        return $this->price;
    }

    /**
     * Set pricefournisseur
     *
     * @param string $pricefournisseur
     *
     * @return Job
     */
    public function setPricefournisseur($pricefournisseur)
    {
        $this->pricefournisseur = $pricefournisseur;

        return $this;
    }

    /**
     * Get pricefournisseur
     *
     * @return string
     */
    public function getPricefournisseur()
    {
        return $this->pricefournisseur;
    }

    /**
     * Set pricepao
     *
     * @param string $pricepao
     *
     * @return Job
     */
    public function setPricepao($pricepao)
    {
        $this->pricepao = $pricepao;

        return $this;
    }

    /**
     * Get pricepao
     *
     * @return string
     */
    public function getPricepao()
    {
        return $this->pricepao;
    }

    /**
     * Set pricecommission
     *
     * @param string $pricecommission
     *
     * @return Job
     */
    public function setPricecommission($pricecommission)
    {
        $this->pricecommission = $pricecommission;

        return $this;
    }

    /**
     * Get pricecommission
     *
     * @return string
     */
    public function getPricecommission()
    {
        return $this->pricecommission;
    }

    /**
     * Set priceoldcommission
     *
     * @param string $priceoldcommission
     *
     * @return Job
     */
    public function setPriceoldcommission($priceoldcommission)
    {
        $this->priceoldcommission = $priceoldcommission;

        return $this;
    }

    /**
     * Get priceoldcommission
     *
     * @return string
     */
    public function getPriceoldcommission()
    {
        return $this->priceoldcommission;
    }

    /**
     * Set totaltaxcsp
     *
     * @param string $totaltaxcsp
     *
     * @return Job
     */
    public function setTotaltaxcsp($totaltaxcsp)
    {
        $this->totaltaxcsp = $totaltaxcsp;

        return $this;
    }

    /**
     * Get totaltaxcsp
     *
     * @return string
     */
    public function getTotaltaxcsp()
    {
        return $this->totaltaxcsp;
    }

    /**
     * Set estimatenumber
     *
     * @param string $estimatenumber
     *
     * @return Job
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
     * @return Job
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
     * Set oldjobnumber
     *
     * @param string $oldjobnumber
     *
     * @return Job
     */
    public function setOldjobnumber($oldjobnumber)
    {
        $this->oldjobnumber = $oldjobnumber;

        return $this;
    }

    /**
     * Get oldjobnumber
     *
     * @return string
     */
    public function getOldjobnumber()
    {
        return $this->oldjobnumber;
    }

    /**
     * Set productref
     *
     * @param string $productref
     *
     * @return Job
     */
    public function setProductref($productref)
    {
        $this->productref = $productref;

        return $this;
    }

    /**
     * Get productref
     *
     * @return string
     */
    public function getProductref()
    {
        return $this->productref;
    }

    /**
     * Set ordernumber
     *
     * @param string $ordernumber
     *
     * @return Job
     */
    public function setOrdernumber($ordernumber)
    {
        $this->ordernumber = $ordernumber;

        return $this;
    }

    /**
     * Get ordernumber
     *
     * @return string
     */
    public function getOrdernumber()
    {
        return $this->ordernumber;
    }

    /**
     * Set expeditionprevuedate
     *
     * @param \DateTime $expeditionprevuedate
     *
     * @return Job
     */
    public function setExpeditionprevuedate($expeditionprevuedate)
    {
        $this->expeditionprevuedate = $expeditionprevuedate;

        return $this;
    }

    /**
     * Get expeditionprevuedate
     *
     * @return \DateTime
     */
    public function getExpeditionprevuedate()
    {
        return $this->expeditionprevuedate;
    }

    /**
     * Set deliverydate
     *
     * @param \DateTime $deliverydate
     *
     * @return Job
     */
    public function setDeliverydate($deliverydate)
    {
        $this->deliverydate = $deliverydate;

        return $this;
    }

    /**
     * Get deliverydate
     *
     * @return \DateTime
     */
    public function getDeliverydate()
    {
        return $this->deliverydate;
    }

    /**
     * Set deliveryname
     *
     * @param string $deliveryname
     *
     * @return Job
     */
    public function setDeliveryname($deliveryname)
    {
        $this->deliveryname = $deliveryname;

        return $this;
    }

    /**
     * Get deliveryname
     *
     * @return string
     */
    public function getDeliveryname()
    {
        return $this->deliveryname;
    }

    /**
     * Set thirdpartyref
     *
     * @param string $thirdpartyref
     *
     * @return Job
     */
    public function setThirdpartyref($thirdpartyref)
    {
        $this->thirdpartyref = $thirdpartyref;

        return $this;
    }

    /**
     * Get thirdpartyref
     *
     * @return string
     */
    public function getThirdpartyref()
    {
        return $this->thirdpartyref;
    }

    /**
     * Set printingnotes
     *
     * @param string $printingnotes
     *
     * @return Job
     */
    public function setPrintingnotes($printingnotes)
    {
        $this->printingnotes = $printingnotes;

        return $this;
    }

    /**
     * Get printingnotes
     *
     * @return string
     */
    public function getPrintingnotes()
    {
        return $this->printingnotes;
    }

    /**
     * Set finishingnotes
     *
     * @param string $finishingnotes
     *
     * @return Job
     */
    public function setFinishingnotes($finishingnotes)
    {
        $this->finishingnotes = $finishingnotes;

        return $this;
    }

    /**
     * Get finishingnotes
     *
     * @return string
     */
    public function getFinishingnotes()
    {
        return $this->finishingnotes;
    }

    /**
     * Set deliverynotes
     *
     * @param string $deliverynotes
     *
     * @return Job
     */
    public function setDeliverynotes($deliverynotes)
    {
        $this->deliverynotes = $deliverynotes;

        return $this;
    }

    /**
     * Get deliverynotes
     *
     * @return string
     */
    public function getDeliverynotes()
    {
        return $this->deliverynotes;
    }

    /**
     * Set finishinginformations
     *
     * @param string $finishinginformations
     *
     * @return Job
     */
    public function setFinishinginformations($finishinginformations)
    {
        $this->finishinginformations = $finishinginformations;

        return $this;
    }

    /**
     * Get finishinginformations
     *
     * @return string
     */
    public function getFinishinginformations()
    {
        return $this->finishinginformations;
    }

    /**
     * Set invoicinginformations
     *
     * @param string $invoicinginformations
     *
     * @return Job
     */
    public function setInvoicinginformations($invoicinginformations)
    {
        $this->invoicinginformations = $invoicinginformations;

        return $this;
    }

    /**
     * Get invoicinginformations
     *
     * @return string
     */
    public function getInvoicinginformations()
    {
        return $this->invoicinginformations;
    }

    /**
     * Set salesrepresentativecode
     *
     * @param string $salesrepresentativecode
     *
     * @return Job
     */
    public function setSalesrepresentativecode($salesrepresentativecode)
    {
        $this->salesrepresentativecode = $salesrepresentativecode;

        return $this;
    }

    /**
     * Get salesrepresentativecode
     *
     * @return string
     */
    public function getSalesrepresentativecode()
    {
        return $this->salesrepresentativecode;
    }

    /**
     * Set salesrepresentativename
     *
     * @param string $salesrepresentativename
     *
     * @return Job
     */
    public function setSalesrepresentativename($salesrepresentativename)
    {
        $this->salesrepresentativename = $salesrepresentativename;

        return $this;
    }

    /**
     * Get salesrepresentativename
     *
     * @return string
     */
    public function getSalesrepresentativename()
    {
        return $this->salesrepresentativename;
    }

    /**
     * Set gamesys
     *
     * @param integer $gamesys
     *
     * @return Job
     */
    public function setGamesys($gamesys)
    {
        $this->gamesys = $gamesys;

        return $this;
    }

    /**
     * Get gamesys
     *
     * @return integer
     */
    public function getGamesys()
    {
        return $this->gamesys;
    }

    /**
     * Set txtemballage
     *
     * @param string $txtemballage
     *
     * @return Job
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
     * Set webtoeasily
     *
     * @param boolean $webtoeasily
     *
     * @return Job
     */
    public function setWebtoeasily($webtoeasily)
    {
        $this->webtoeasily = $webtoeasily;

        return $this;
    }

    /**
     * Get webtoeasily
     *
     * @return boolean
     */
    public function getWebtoeasily()
    {
        return $this->webtoeasily;
    }

    /**
     * Set webservicewebtoeasily
     *
     * @param boolean $webservicewebtoeasily
     *
     * @return Job
     */
    public function setWebservicewebtoeasily($webservicewebtoeasily)
    {
        $this->webservicewebtoeasily = $webservicewebtoeasily;

        return $this;
    }

    /**
     * Get webservicewebtoeasily
     *
     * @return boolean
     */
    public function getWebservicewebtoeasily()
    {
        return $this->webservicewebtoeasily;
    }

    /**
     * Set isAmalgame
     *
     * @param boolean $isAmalgame
     *
     * @return Job
     */
    public function setIsAmalgame($isAmalgame)
    {
        $this->isAmalgame = $isAmalgame;

        return $this;
    }

    /**
     * Get isAmalgame
     *
     * @return boolean
     */
    public function getIsAmalgame()
    {
        return $this->isAmalgame;
    }

    /**
     * Set pathFileAmalgame
     *
     * @param string $pathFileAmalgame
     *
     * @return Job
     */
    public function setPathFileAmalgame($pathFileAmalgame)
    {
        $this->pathFileAmalgame = $pathFileAmalgame;

        return $this;
    }

    /**
     * Get pathFileAmalgame
     *
     * @return string
     */
    public function getPathFileAmalgame()
    {
        return $this->pathFileAmalgame;
    }

    /**
     * Set autoImpression
     *
     * @param boolean $autoImpression
     *
     * @return Job
     */
    public function setAutoImpression($autoImpression)
    {
        $this->autoImpression = $autoImpression;

        return $this;
    }

    /**
     * Get autoImpression
     *
     * @return boolean
     */
    public function getAutoImpression()
    {
        return $this->autoImpression;
    }

    /**
     * Set numPanier
     *
     * @param integer $numPanier
     *
     * @return Job
     */
    public function setNumPanier($numPanier)
    {
        $this->numPanier = $numPanier;

        return $this;
    }

    /**
     * Get numPanier
     *
     * @return integer
     */
    public function getNumPanier()
    {
        return $this->numPanier;
    }

    /**
     * Set numcolis
     *
     * @param string $numcolis
     *
     * @return Job
     */
    public function setNumcolis($numcolis)
    {
        $this->numcolis = $numcolis;

        return $this;
    }

    /**
     * Get numcolis
     *
     * @return string
     */
    public function getNumcolis()
    {
        return $this->numcolis;
    }

    /**
     * Set urltracking
     *
     * @param string $urltracking
     *
     * @return Job
     */
    public function setUrltracking($urltracking)
    {
        $this->urltracking = $urltracking;

        return $this;
    }

    /**
     * Get urltracking
     *
     * @return string
     */
    public function getUrltracking()
    {
        return $this->urltracking;
    }

    /**
     * Set planified
     *
     * @param boolean $planified
     *
     * @return Job
     */
    public function setPlanified($planified)
    {
        $this->planified = $planified;

        return $this;
    }

    /**
     * Get planified
     *
     * @return boolean
     */
    public function getPlanified()
    {
        return $this->planified;
    }

    /**
     * Set delaiImperative
     *
     * @param boolean $delaiImperative
     *
     * @return Job
     */
    public function setDelaiImperative($delaiImperative)
    {
        $this->delaiImperative = $delaiImperative;

        return $this;
    }

    /**
     * Get delaiImperative
     *
     * @return boolean
     */
    public function getDelaiImperative()
    {
        return $this->delaiImperative;
    }

    /**
     * Set isPrintflux
     *
     * @param boolean $isPrintflux
     *
     * @return Job
     */
    public function setIsPrintflux($isPrintflux)
    {
        $this->isPrintflux = $isPrintflux;

        return $this;
    }

    /**
     * Get isPrintflux
     *
     * @return boolean
     */
    public function getIsPrintflux()
    {
        return $this->isPrintflux;
    }

    /**
     * Set notifmailexpedition
     *
     * @param boolean $notifmailexpedition
     *
     * @return Job
     */
    public function setNotifmailexpedition($notifmailexpedition)
    {
        $this->notifmailexpedition = $notifmailexpedition;

        return $this;
    }

    /**
     * Get notifmailexpedition
     *
     * @return boolean
     */
    public function getNotifmailexpedition()
    {
        return $this->notifmailexpedition;
    }

    /**
     * Set jobnumberPrintflux
     *
     * @param string $jobnumberPrintflux
     *
     * @return Job
     */
    public function setJobnumberPrintflux($jobnumberPrintflux)
    {
        $this->jobnumberPrintflux = $jobnumberPrintflux;

        return $this;
    }

    /**
     * Get jobnumberPrintflux
     *
     * @return string
     */
    public function getJobnumberPrintflux()
    {
        return $this->jobnumberPrintflux;
    }

    /**
     * Set orderPrinflux
     *
     * @param string $orderPrinflux
     *
     * @return Job
     */
    public function setOrderPrinflux($orderPrinflux)
    {
        $this->orderPrinflux = $orderPrinflux;

        return $this;
    }

    /**
     * Get orderPrinflux
     *
     * @return string
     */
    public function getOrderPrinflux()
    {
        return $this->orderPrinflux;
    }

    /**
     * Set idAmalgame
     *
     * @param string $idAmalgame
     *
     * @return Job
     */
    public function setIdAmalgame($idAmalgame)
    {
        $this->idAmalgame = $idAmalgame;

        return $this;
    }

    /**
     * Get idAmalgame
     *
     * @return string
     */
    public function getIdAmalgame()
    {
        return $this->idAmalgame;
    }

    /**
     * Set idclientpintflux
     *
     * @param string $idclientpintflux
     *
     * @return Job
     */
    public function setIdclientpintflux($idclientpintflux)
    {
        $this->idclientpintflux = $idclientpintflux;

        return $this;
    }

    /**
     * Get idclientpintflux
     *
     * @return string
     */
    public function getIdclientpintflux()
    {
        return $this->idclientpintflux;
    }

    /**
     * Set identifiantproduit
     *
     * @param string $identifiantproduit
     *
     * @return Job
     */
    public function setIdentifiantproduit($identifiantproduit)
    {
        $this->identifiantproduit = $identifiantproduit;

        return $this;
    }

    /**
     * Get identifiantproduit
     *
     * @return string
     */
    public function getIdentifiantproduit()
    {
        return $this->identifiantproduit;
    }

    /**
     * Set formatpf
     *
     * @param string $formatpf
     *
     * @return Job
     */
    public function setFormatpf($formatpf)
    {
        $this->formatpf = $formatpf;

        return $this;
    }

    /**
     * Get formatpf
     *
     * @return string
     */
    public function getFormatpf()
    {
        return $this->formatpf;
    }

    /**
     * Set profilpf
     *
     * @param string $profilpf
     *
     * @return Job
     */
    public function setProfilpf($profilpf)
    {
        $this->profilpf = $profilpf;

        return $this;
    }

    /**
     * Get profilpf
     *
     * @return string
     */
    public function getProfilpf()
    {
        return $this->profilpf;
    }

    /**
     * Set paperpf
     *
     * @param string $paperpf
     *
     * @return Job
     */
    public function setPaperpf($paperpf)
    {
        $this->paperpf = $paperpf;

        return $this;
    }

    /**
     * Get paperpf
     *
     * @return string
     */
    public function getPaperpf()
    {
        return $this->paperpf;
    }

    /**
     * Set manuelle
     *
     * @param boolean $manuelle
     *
     * @return Job
     */
    public function setManuelle($manuelle)
    {
        $this->manuelle = $manuelle;

        return $this;
    }

    /**
     * Get manuelle
     *
     * @return boolean
     */
    public function getManuelle()
    {
        return $this->manuelle;
    }

    /**
     * Set idexport
     *
     * @param string $idexport
     *
     * @return Job
     */
    public function setIdexport($idexport)
    {
        $this->idexport = $idexport;

        return $this;
    }

    /**
     * Get idexport
     *
     * @return string
     */
    public function getIdexport()
    {
        return $this->idexport;
    }

    /**
     * Set idlogpf
     *
     * @param string $idlogpf
     *
     * @return Job
     */
    public function setIdlogpf($idlogpf)
    {
        $this->idlogpf = $idlogpf;

        return $this;
    }

    /**
     * Get idlogpf
     *
     * @return string
     */
    public function getIdlogpf()
    {
        return $this->idlogpf;
    }

    /**
     * Set exportid
     *
     * @param integer $exportid
     *
     * @return Job
     */
    public function setExportid($exportid)
    {
        $this->exportid = $exportid;

        return $this;
    }

    /**
     * Get exportid
     *
     * @return integer
     */
    public function getExportid()
    {
        return $this->exportid;
    }

    /**
     * Set dateEtatCmd
     *
     * @param \DateTime $dateEtatCmd
     *
     * @return Job
     */
    public function setDateEtatCmd($dateEtatCmd)
    {
        $this->dateEtatCmd = $dateEtatCmd;

        return $this;
    }

    /**
     * Get dateEtatCmd
     *
     * @return \DateTime
     */
    public function getDateEtatCmd()
    {
        return $this->dateEtatCmd;
    }

    /**
     * Set numCommandeExterne
     *
     * @param string $numCommandeExterne
     *
     * @return Job
     */
    public function setNumCommandeExterne($numCommandeExterne)
    {
        $this->numCommandeExterne = $numCommandeExterne;

        return $this;
    }

    /**
     * Get numCommandeExterne
     *
     * @return string
     */
    public function getNumCommandeExterne()
    {
        return $this->numCommandeExterne;
    }

    /**
     * Set delaisouhaiteab
     *
     * @param integer $delaisouhaiteab
     *
     * @return Job
     */
    public function setDelaisouhaiteab($delaisouhaiteab)
    {
        $this->delaisouhaiteab = $delaisouhaiteab;

        return $this;
    }

    /**
     * Get delaisouhaiteab
     *
     * @return integer
     */
    public function getDelaisouhaiteab()
    {
        return $this->delaisouhaiteab;
    }

    /**
     * Set isMyhdcommande
     *
     * @param boolean $isMyhdcommande
     *
     * @return Job
     */
    public function setIsMyhdcommande($isMyhdcommande)
    {
        $this->isMyhdcommande = $isMyhdcommande;

        return $this;
    }

    /**
     * Get isMyhdcommande
     *
     * @return boolean
     */
    public function getIsMyhdcommande()
    {
        return $this->isMyhdcommande;
    }

    /**
     * Set revised
     *
     * @param boolean $revised
     *
     * @return Job
     */
    public function setRevised($revised)
    {
        $this->revised = $revised;

        return $this;
    }

    /**
     * Get revised
     *
     * @return boolean
     */
    public function getRevised()
    {
        return $this->revised;
    }

    /**
     * Set selected
     *
     * @param boolean $selected
     *
     * @return Job
     */
    public function setSelected($selected)
    {
        $this->selected = $selected;

        return $this;
    }

    /**
     * Get selected
     *
     * @return boolean
     */
    public function getSelected()
    {
        return $this->selected;
    }

    /**
     * Set delailivraisonfr
     *
     * @param integer $delailivraisonfr
     *
     * @return Job
     */
    public function setDelailivraisonfr($delailivraisonfr)
    {
        $this->delailivraisonfr = $delailivraisonfr;

        return $this;
    }

    /**
     * Get delailivraisonfr
     *
     * @return integer
     */
    public function getDelailivraisonfr()
    {
        return $this->delailivraisonfr;
    }

    /**
     * Set quantiteExpedieJob
     *
     * @param integer $quantiteExpedieJob
     *
     * @return Job
     */
    public function setQuantiteExpedieJob($quantiteExpedieJob)
    {
        $this->quantiteExpedieJob = $quantiteExpedieJob;

        return $this;
    }

    /**
     * Get quantiteExpedieJob
     *
     * @return integer
     */
    public function getQuantiteExpedieJob()
    {
        return $this->quantiteExpedieJob;
    }

    /**
     * Set linkvisualsm
     *
     * @param string $linkvisualsm
     *
     * @return Job
     */
    public function setLinkvisualsm($linkvisualsm)
    {
        $this->linkvisualsm = $linkvisualsm;

        return $this;
    }

    /**
     * Get linkvisualsm
     *
     * @return string
     */
    public function getLinkvisualsm()
    {
        return $this->linkvisualsm;
    }

    /**
     * Set linkvisualmd
     *
     * @param string $linkvisualmd
     *
     * @return Job
     */
    public function setLinkvisualmd($linkvisualmd)
    {
        $this->linkvisualmd = $linkvisualmd;

        return $this;
    }

    /**
     * Get linkvisualmd
     *
     * @return string
     */
    public function getLinkvisualmd()
    {
        return $this->linkvisualmd;
    }

    /**
     * Set linkvisuallg
     *
     * @param string $linkvisuallg
     *
     * @return Job
     */
    public function setLinkvisuallg($linkvisuallg)
    {
        $this->linkvisuallg = $linkvisuallg;

        return $this;
    }

    /**
     * Get linkvisuallg
     *
     * @return string
     */
    public function getLinkvisuallg()
    {
        return $this->linkvisuallg;
    }

    /**
     * Set linkvisualpdf
     *
     * @param string $linkvisualpdf
     *
     * @return Job
     */
    public function setLinkvisualpdf($linkvisualpdf)
    {
        $this->linkvisualpdf = $linkvisualpdf;

        return $this;
    }

    /**
     * Get linkvisualpdf
     *
     * @return string
     */
    public function getLinkvisualpdf()
    {
        return $this->linkvisualpdf;
    }

    /**
     * Set numbdcexterne
     *
     * @param string $numbdcexterne
     *
     * @return Job
     */
    public function setNumbdcexterne($numbdcexterne)
    {
        $this->numbdcexterne = $numbdcexterne;

        return $this;
    }

    /**
     * Get numbdcexterne
     *
     * @return string
     */
    public function getNumbdcexterne()
    {
        return $this->numbdcexterne;
    }

    /**
     * Set codeimputation
     *
     * @param string $codeimputation
     *
     * @return Job
     */
    public function setCodeimputation($codeimputation)
    {
        $this->codeimputation = $codeimputation;

        return $this;
    }

    /**
     * Get codeimputation
     *
     * @return string
     */
    public function getCodeimputation()
    {
        return $this->codeimputation;
    }

    /**
     * Set comment
     *
     * @param string $comment
     *
     * @return Job
     */
    public function setComment($comment)
    {
        $this->comment = $comment;

        return $this;
    }

    /**
     * Get comment
     *
     * @return string
     */
    public function getComment()
    {
        return $this->comment;
    }

    /**
     * Set prixlivraison
     *
     * @param string $prixlivraison
     *
     * @return Job
     */
    public function setPrixlivraison($prixlivraison)
    {
        $this->prixlivraison = $prixlivraison;

        return $this;
    }

    /**
     * Get prixlivraison
     *
     * @return string
     */
    public function getPrixlivraison()
    {
        return $this->prixlivraison;
    }

    /**
     * Set linkpdfbat
     *
     * @param string $linkpdfbat
     *
     * @return Job
     */
    public function setLinkpdfbat($linkpdfbat)
    {
        $this->linkpdfbat = $linkpdfbat;

        return $this;
    }

    /**
     * Get linkpdfbat
     *
     * @return string
     */
    public function getLinkpdfbat()
    {
        return $this->linkpdfbat;
    }

    /**
     * Set datemodifsynchrowtp
     *
     * @param \DateTime $datemodifsynchrowtp
     *
     * @return Job
     */
    public function setDatemodifsynchrowtp($datemodifsynchrowtp)
    {
        $this->datemodifsynchrowtp = $datemodifsynchrowtp;

        return $this;
    }

    /**
     * Get datemodifsynchrowtp
     *
     * @return \DateTime
     */
    public function getDatemodifsynchrowtp()
    {
        return $this->datemodifsynchrowtp;
    }

    /**
     * Set commercialcode
     *
     * @param integer $commercialcode
     *
     * @return Job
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
     * Set commercialname
     *
     * @param string $commercialname
     *
     * @return Job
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
     * Set idfab
     *
     * @param integer $idfab
     *
     * @return Job
     */
    public function setIdfab($idfab)
    {
        $this->idfab = $idfab;

        return $this;
    }

    /**
     * Get idfab
     *
     * @return integer
     */
    public function getIdfab()
    {
        return $this->idfab;
    }

    /**
     * Set isactiveCmd
     *
     * @param boolean $isactiveCmd
     *
     * @return Job
     */
    public function setIsactiveCmd($isactiveCmd)
    {
        $this->isactiveCmd = $isactiveCmd;

        return $this;
    }

    /**
     * Get isactiveCmd
     *
     * @return boolean
     */
    public function getIsactiveCmd()
    {
        return $this->isactiveCmd;
    }

    /**
     * Set priseencharge
     *
     * @param boolean $priseencharge
     *
     * @return Job
     */
    public function setPriseencharge($priseencharge)
    {
        $this->priseencharge = $priseencharge;

        return $this;
    }

    /**
     * Get priseencharge
     *
     * @return boolean
     */
    public function getPriseencharge()
    {
        return $this->priseencharge;
    }

    /**
     * Set priseenchargefrs
     *
     * @param string $priseenchargefrs
     *
     * @return Job
     */
    public function setPriseenchargefrs($priseenchargefrs)
    {
        $this->priseenchargefrs = $priseenchargefrs;

        return $this;
    }

    /**
     * Get priseenchargefrs
     *
     * @return string
     */
    public function getPriseenchargefrs()
    {
        return $this->priseenchargefrs;
    }

    /**
     * Set priseenchargedate
     *
     * @param \DateTime $priseenchargedate
     *
     * @return Job
     */
    public function setPriseenchargedate($priseenchargedate)
    {
        $this->priseenchargedate = $priseenchargedate;

        return $this;
    }

    /**
     * Get priseenchargedate
     *
     * @return \DateTime
     */
    public function getPriseenchargedate()
    {
        return $this->priseenchargedate;
    }

    /**
     * Set frsname
     *
     * @param string $frsname
     *
     * @return Job
     */
    public function setFrsname($frsname)
    {
        $this->frsname = $frsname;

        return $this;
    }

    /**
     * Get frsname
     *
     * @return string
     */
    public function getFrsname()
    {
        return $this->frsname;
    }

    /**
     * Set isassociedwithfacturefromxls
     *
     * @param boolean $isassociedwithfacturefromxls
     *
     * @return Job
     */
    public function setIsassociedwithfacturefromxls($isassociedwithfacturefromxls)
    {
        $this->isassociedwithfacturefromxls = $isassociedwithfacturefromxls;

        return $this;
    }

    /**
     * Get isassociedwithfacturefromxls
     *
     * @return boolean
     */
    public function getIsassociedwithfacturefromxls()
    {
        return $this->isassociedwithfacturefromxls;
    }

    /**
     * Set currencyId
     *
     * @param integer $currencyId
     *
     * @return Job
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
     * @return Job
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
     * Set packingid
     *
     * @param \Admin\Entity\Packing $packingid
     *
     * @return Job
     */
    public function setPackingid(\Admin\Entity\Packing $packingid = null)
    {
        $this->packingid = $packingid;

        return $this;
    }

    /**
     * Get packingid
     *
     * @return \Admin\Entity\Packing
     */
    public function getPackingid()
    {
        return $this->packingid;
    }

    /**
     * Set prepressid
     *
     * @param \Admin\Entity\Prepress $prepressid
     *
     * @return Job
     */
    public function setPrepressid(\Admin\Entity\Prepress $prepressid = null)
    {
        $this->prepressid = $prepressid;

        return $this;
    }

    /**
     * Get prepressid
     *
     * @return \Admin\Entity\Prepress
     */
    public function getPrepressid()
    {
        return $this->prepressid;
    }

    /**
     * Set productid
     *
     * @param \Admin\Entity\Product $productid
     *
     * @return Job
     */
    public function setProductid(\Admin\Entity\Product $productid = null)
    {
        $this->productid = $productid;

        return $this;
    }

    /**
     * Get productid
     *
     * @return \Admin\Entity\Product
     */
    public function getProductid()
    {
        return $this->productid;
    }

    /**
     * Set jobstatesid
     *
     * @param \Admin\Entity\Jobstate $jobstatesid
     *
     * @return Job
     */
    public function setJobstatesid(\Admin\Entity\Jobstate $jobstatesid = null)
    {
        $this->jobstatesid = $jobstatesid;

        return $this;
    }

    /**
     * Get jobstatesid
     *
     * @return \Admin\Entity\Jobstate
     */
    public function getJobstatesid()
    {
        return $this->jobstatesid;
    }

    /**
     * Set jobstatusid
     *
     * @param \Admin\Entity\Jobstatus $jobstatusid
     *
     * @return Job
     */
    public function setJobstatusid(\Admin\Entity\Jobstatus $jobstatusid = null)
    {
        $this->jobstatusid = $jobstatusid;

        return $this;
    }

    /**
     * Get jobstatusid
     *
     * @return \Admin\Entity\Jobstatus
     */
    public function getJobstatusid()
    {
        return $this->jobstatusid;
    }

    /**
     * Set idfksupplier
     *
     * @param \Admin\Entity\HdSupplier $idfksupplier
     *
     * @return Job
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

    /**
     * Set idJobstatusproduction
     *
     * @param \Admin\Entity\Jobstatusproduction $idJobstatusproduction
     *
     * @return Job
     */
    public function setIdJobstatusproduction(\Admin\Entity\Jobstatusproduction $idJobstatusproduction = null)
    {
        $this->idJobstatusproduction = $idJobstatusproduction;

        return $this;
    }

    /**
     * Get idJobstatusproduction
     *
     * @return \Admin\Entity\Jobstatusproduction
     */
    public function getIdJobstatusproduction()
    {
        return $this->idJobstatusproduction;
    }

    /**
     * Set ifkquote
     *
     * @param \Admin\Entity\HdQuote $ifkquote
     *
     * @return Job
     */
    public function setIfkquote(\Admin\Entity\HdQuote $ifkquote = null)
    {
        $this->ifkquote = $ifkquote;

        return $this;
    }

    /**
     * Get ifkquote
     *
     * @return \Admin\Entity\HdQuote
     */
    public function getIfkquote()
    {
        return $this->ifkquote;
    }

    /**
     * Set idfacture
     *
     * @param \Admin\Entity\HdFacture $idfacture
     *
     * @return Job
     */
    public function setIdfacture(\Admin\Entity\HdFacture $idfacture = null)
    {
        $this->idfacture = $idfacture;

        return $this;
    }

    /**
     * Get idfacture
     *
     * @return \Admin\Entity\HdFacture
     */
    public function getIdfacture()
    {
        return $this->idfacture;
    }

    /**
     * Set idfkuser
     *
     * @param \Admin\Entity\User $idfkuser
     *
     * @return Job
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
