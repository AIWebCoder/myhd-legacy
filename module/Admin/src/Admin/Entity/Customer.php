<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Customer
 *
 * @ORM\Table(name="customer", uniqueConstraints={@ORM\UniqueConstraint(name="id_UNIQUE", columns={"idCustomer"})})
 * @ORM\Entity
 */
class Customer
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idCustomer", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idcustomer;

    /**
     * @var string
     *
     * @ORM\Column(name="intraprintcode", type="string", length=10, nullable=true)
     */
    private $intraprintcode;

    /**
     * @var string
     *
     * @ORM\Column(name="old_customer_code", type="string", length=10, nullable=true)
     */
    private $oldCustomerCode;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="creationDate", type="datetime", nullable=true)
     */
    private $creationdate;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="updateDate", type="datetime", nullable=true)
     */
    private $updatedate;

    /**
     * @var string
     *
     * @ORM\Column(name="fabname", type="string", length=45, nullable=true)
     */
    private $fabname;

    /**
     * @var string
     *
     * @ORM\Column(name="namecustomer", type="string", length=45, nullable=true)
     */
    private $namecustomer;

    /**
     * @var string
     *
     * @ORM\Column(name="siret", type="string", length=255, nullable=true)
     */
    private $siret;

    /**
     * @var string
     *
     * @ORM\Column(name="siren", type="string", length=45, nullable=true)
     */
    private $siren;

    /**
     * @var string
     *
     * @ORM\Column(name="adresse", type="text", nullable=true)
     */
    private $adresse;

    /**
     * @var string
     *
     * @ORM\Column(name="secteurGeo", type="string", length=255, nullable=true)
     */
    private $secteurgeo;

    /**
     * @var string
     *
     * @ORM\Column(name="codeApe", type="string", length=45, nullable=true)
     */
    private $codeape;

    /**
     * @var string
     *
     * @ORM\Column(name="city", type="string", length=45, nullable=true)
     */
    private $city;

    /**
     * @var string
     *
     * @ORM\Column(name="zipcode", type="string", length=45, nullable=true)
     */
    private $zipcode;

    /**
     * @var string
     *
     * @ORM\Column(name="country", type="string", length=45, nullable=true)
     */
    private $country;

    /**
     * @var string
     *
     * @ORM\Column(name="phone", type="string", length=45, nullable=true)
     */
    private $phone;

    /**
     * @var string
     *
     * @ORM\Column(name="fax", type="string", length=45, nullable=true)
     */
    private $fax;

    /**
     * @var string
     *
     * @ORM\Column(name="siteWeb", type="string", length=255, nullable=true)
     */
    private $siteweb;

    /**
     * @var string
     *
     * @ORM\Column(name="emailPrincipal", type="string", length=255, nullable=true)
     */
    private $emailprincipal;

    /**
     * @var string
     *
     * @ORM\Column(name="secteur", type="string", length=45, nullable=true)
     */
    private $secteur;

    /**
     * @var string
     *
     * @ORM\Column(name="effectif", type="string", length=45, nullable=true)
     */
    private $effectif;

    /**
     * @var string
     *
     * @ORM\Column(name="formSociete", type="string", length=45, nullable=true)
     */
    private $formsociete;

    /**
     * @var string
     *
     * @ORM\Column(name="caAnnuel", type="string", length=45, nullable=true)
     */
    private $caannuel;

    /**
     * @var integer
     *
     * @ORM\Column(name="representative", type="bigint", nullable=true)
     */
    private $representative;

    /**
     * @var string
     *
     * @ORM\Column(name="expert", type="string", length=255, nullable=true)
     */
    private $expert;

    /**
     * @var string
     *
     * @ORM\Column(name="typeClient", type="string", length=45, nullable=true)
     */
    private $typeclient;

    /**
     * @var string
     *
     * @ORM\Column(name="domaineActivites", type="string", length=255, nullable=true)
     */
    private $domaineactivites;

    /**
     * @var string
     *
     * @ORM\Column(name="filiale", type="string", length=45, nullable=true)
     */
    private $filiale;

    /**
     * @var boolean
     *
     * @ORM\Column(name="enabled", type="boolean", nullable=true)
     */
    private $enabled = '0';

    /**
     * @var integer
     *
     * @ORM\Column(name="nb_old_devis", type="integer", nullable=true)
     */
    private $nbOldDevis;

    /**
     * @var integer
     *
     * @ORM\Column(name="nb_old_commande", type="integer", nullable=true)
     */
    private $nbOldCommande;

    /**
     * @var boolean
     *
     * @ORM\Column(name="isDealer", type="boolean", nullable=true)
     */
    private $isdealer;

    /**
     * @var boolean
     *
     * @ORM\Column(name="isActiveWebToPrint", type="boolean", nullable=true)
     */
    private $isactivewebtoprint = '0';

    /**
     * @var string
     *
     * @ORM\Column(name="urlWebToPrint", type="text", length=65535, nullable=true)
     */
    private $urlwebtoprint;

    /**
     * @var string
     *
     * @ORM\Column(name="tvaInra", type="string", length=255, nullable=true)
     */
    private $tvainra;

    /**
     * @var string
     *
     * @ORM\Column(name="gender_contact_facturation", type="string", length=45, nullable=true)
     */
    private $genderContactFacturation;

    /**
     * @var string
     *
     * @ORM\Column(name="name_contact_facturation", type="string", length=255, nullable=true)
     */
    private $nameContactFacturation;

    /**
     * @var string
     *
     * @ORM\Column(name="firstname_contact_facturation", type="string", length=255, nullable=true)
     */
    private $firstnameContactFacturation;

    /**
     * @var string
     *
     * @ORM\Column(name="lastname_contact_facturation", type="string", length=255, nullable=true)
     */
    private $lastnameContactFacturation;

    /**
     * @var string
     *
     * @ORM\Column(name="tel_contact_facturation", type="string", length=45, nullable=true)
     */
    private $telContactFacturation;

    /**
     * @var string
     *
     * @ORM\Column(name="mail_contact_facturation", type="string", length=255, nullable=true)
     */
    private $mailContactFacturation;

    /**
     * @var string
     *
     * @ORM\Column(name="seq_contact_facturation", type="string", length=45, nullable=true)
     */
    private $seqContactFacturation;

    /**
     * @var string
     *
     * @ORM\Column(name="adresse_facturation", type="text", length=65535, nullable=true)
     */
    private $adresseFacturation;

    /**
     * @var string
     *
     * @ORM\Column(name="city_facturation", type="string", length=255, nullable=true)
     */
    private $cityFacturation;

    /**
     * @var string
     *
     * @ORM\Column(name="zipcode_facturation", type="string", length=255, nullable=true)
     */
    private $zipcodeFacturation;

    /**
     * @var string
     *
     * @ORM\Column(name="country_facturation", type="string", length=255, nullable=true)
     */
    private $countryFacturation;

    /**
     * @var float
     *
     * @ORM\Column(name="limit_coface", type="float", precision=10, scale=0, nullable=true)
     */
    private $limitCoface;

    /**
     * @var float
     *
     * @ORM\Column(name="limit_csafe", type="float", precision=10, scale=0, nullable=true)
     */
    private $limitCsafe;

    /**
     * @var integer
     *
     * @ORM\Column(name="noteCreditSafe", type="integer", nullable=true)
     */
    private $notecreditsafe;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="dateCreditSafe", type="date", nullable=true)
     */
    private $datecreditsafe;

    /**
     * @var string
     *
     * @ORM\Column(name="tva", type="string", length=255, nullable=true)
     */
    private $tva;

    /**
     * @var string
     *
     * @ORM\Column(name="methodeReglement", type="string", length=45, nullable=true)
     */
    private $methodereglement;

    /**
     * @var string
     *
     * @ORM\Column(name="modeReglement", type="string", length=45, nullable=true)
     */
    private $modereglement;

    /**
     * @var string
     *
     * @ORM\Column(name="delaiReglement", type="string", length=45, nullable=true)
     */
    private $delaireglement;

    /**
     * @var boolean
     *
     * @ORM\Column(name="is_auto", type="boolean", nullable=false)
     */
    private $isAuto = '1';

    /**
     * @var boolean
     *
     * @ORM\Column(name="is_relance_blocked", type="boolean", nullable=false)
     */
    private $isRelanceBlocked = '0';

    /**
     * @var string
     *
     * @ORM\Column(name="customerMarginCode", type="string", length=45, nullable=true)
     */
    private $customermargincode;

    /**
     * @var boolean
     *
     * @ORM\Column(name="notifExpedition", type="boolean", nullable=false)
     */
    private $notifexpedition = '0';

    /**
     * @var integer
     *
     * @ORM\Column(name="idFkDealerConfiguration", type="bigint", nullable=true)
     */
    private $idfkdealerconfiguration;

    /**
     * @var integer
     *
     * @ORM\Column(name="nbVisites", type="integer", nullable=true)
     */
    private $nbvisites;

    /**
     * @var integer
     *
     * @ORM\Column(name="nbVisitesArealise", type="integer", nullable=true)
     */
    private $nbvisitesarealise;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="lastVisite", type="date", nullable=true)
     */
    private $lastvisite;

    /**
     * @var integer
     *
     * @ORM\Column(name="tauxMarge", type="integer", nullable=true)
     */
    private $tauxmarge;

    /**
     * @var integer
     *
     * @ORM\Column(name="noteGenerale", type="integer", nullable=true)
     */
    private $notegenerale;

    /**
     * @var string
     *
     * @ORM\Column(name="codeBp", type="string", length=45, nullable=true)
     */
    private $codebp;

    /**
     * @var string
     *
     * @ORM\Column(name="numeroCpt", type="string", length=255, nullable=true)
     */
    private $numerocpt;

    /**
     * @var string
     *
     * @ORM\Column(name="domiciliation", type="string", length=255, nullable=true)
     */
    private $domiciliation;

    /**
     * @var string
     *
     * @ORM\Column(name="codeGuichet", type="string", length=45, nullable=true)
     */
    private $codeguichet;

    /**
     * @var string
     *
     * @ORM\Column(name="cleRib", type="string", length=45, nullable=true)
     */
    private $clerib;

    /**
     * @var string
     *
     * @ORM\Column(name="domiciliationIBAN", type="string", length=255, nullable=true)
     */
    private $domiciliationiban;

    /**
     * @var string
     *
     * @ORM\Column(name="descGeneral", type="text", length=65535, nullable=true)
     */
    private $descgeneral;

    /**
     * @var string
     *
     * @ORM\Column(name="caPrevisionnel", type="string", length=255, nullable=true)
     */
    private $caprevisionnel;

    /**
     * @var string
     *
     * @ORM\Column(name="remFinancier", type="text", length=65535, nullable=true)
     */
    private $remfinancier;

    /**
     * @var string
     *
     * @ORM\Column(name="metiersMyhd", type="string", length=255, nullable=true)
     */
    private $metiersmyhd;

    /**
     * @var boolean
     *
     * @ORM\Column(name="isGlobalBlocked", type="boolean", nullable=false)
     */
    private $isglobalblocked = '0';

    /**
     * @var integer
     *
     * @ORM\Column(name="currency_id", type="integer", nullable=true)
     */
    private $currencyId = '1';

    /**
     * @var boolean
     *
     * @ORM\Column(name="isactive", type="boolean", nullable=false)
     */
    private $isactive = '1';



    /**
     * Get idcustomer
     *
     * @return integer
     */
    public function getIdcustomer()
    {
        return $this->idcustomer;
    }

    /**
     * Set intraprintcode
     *
     * @param string $intraprintcode
     *
     * @return Customer
     */
    public function setIntraprintcode($intraprintcode)
    {
        $this->intraprintcode = $intraprintcode;

        return $this;
    }

    /**
     * Get intraprintcode
     *
     * @return string
     */
    public function getIntraprintcode()
    {
        return $this->intraprintcode;
    }

    /**
     * Set oldCustomerCode
     *
     * @param string $oldCustomerCode
     *
     * @return Customer
     */
    public function setOldCustomerCode($oldCustomerCode)
    {
        $this->oldCustomerCode = $oldCustomerCode;

        return $this;
    }

    /**
     * Get oldCustomerCode
     *
     * @return string
     */
    public function getOldCustomerCode()
    {
        return $this->oldCustomerCode;
    }

    /**
     * Set creationdate
     *
     * @param \DateTime $creationdate
     *
     * @return Customer
     */
    public function setCreationdate($creationdate)
    {
        $this->creationdate = $creationdate;

        return $this;
    }

    /**
     * Get creationdate
     *
     * @return \DateTime
     */
    public function getCreationdate()
    {
        return $this->creationdate;
    }

    /**
     * Set updatedate
     *
     * @param \DateTime $updatedate
     *
     * @return Customer
     */
    public function setUpdatedate($updatedate)
    {
        $this->updatedate = $updatedate;

        return $this;
    }

    /**
     * Get updatedate
     *
     * @return \DateTime
     */
    public function getUpdatedate()
    {
        return $this->updatedate;
    }

    /**
     * Set fabname
     *
     * @param string $fabname
     *
     * @return Customer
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
     * Set namecustomer
     *
     * @param string $namecustomer
     *
     * @return Customer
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

    public function getFirstname()
    { 
        $result_array = explode(" ",$this->namecustomer);
        return $result_array[0];
    }

    public function getLastname()
    { 
        $result_array1 = explode(" ",$this->namecustomer);
        return $result_array1[1];
    }

    /**
     * Set siret
     *
     * @param string $siret
     *
     * @return Customer
     */
    public function setSiret($siret)
    {
        $this->siret = $siret;

        return $this;
    }

    /**
     * Get siret
     *
     * @return string
     */
    public function getSiret()
    {
        return $this->siret;
    }

    /**
     * Set siren
     *
     * @param string $siren
     *
     * @return Customer
     */
    public function setSiren($siren)
    {
        $this->siren = $siren;

        return $this;
    }

    /**
     * Get siren
     *
     * @return string
     */
    public function getSiren()
    {
        return $this->siren;
    }

    /**
     * Set adresse
     *
     * @param string $adresse
     *
     * @return Customer
     */
    public function setAdresse($adresse)
    {
        $this->adresse = $adresse;

        return $this;
    }

    /**
     * Get adresse
     *
     * @return string
     */
    public function getAdresse()
    {
        return $this->adresse;
    }

    /**
     * Set secteurgeo
     *
     * @param string $secteurgeo
     *
     * @return Customer
     */
    public function setSecteurgeo($secteurgeo)
    {
        $this->secteurgeo = $secteurgeo;

        return $this;
    }

    /**
     * Get secteurgeo
     *
     * @return string
     */
    public function getSecteurgeo()
    {
        return $this->secteurgeo;
    }

    /**
     * Set codeape
     *
     * @param string $codeape
     *
     * @return Customer
     */
    public function setCodeape($codeape)
    {
        $this->codeape = $codeape;

        return $this;
    }

    /**
     * Get codeape
     *
     * @return string
     */
    public function getCodeape()
    {
        return $this->codeape;
    }

    /**
     * Set city
     *
     * @param string $city
     *
     * @return Customer
     */
    public function setCity($city)
    {
        $this->city = $city;

        return $this;
    }

    /**
     * Get city
     *
     * @return string
     */
    public function getCity()
    {
        return $this->city;
    }

    /**
     * Set zipcode
     *
     * @param string $zipcode
     *
     * @return Customer
     */
    public function setZipcode($zipcode)
    {
        $this->zipcode = $zipcode;

        return $this;
    }

    /**
     * Get zipcode
     *
     * @return string
     */
    public function getZipcode()
    {
        return $this->zipcode;
    }

    /**
     * Set country
     *
     * @param string $country
     *
     * @return Customer
     */
    public function setCountry($country)
    {
        $this->country = $country;

        return $this;
    }

    /**
     * Get country
     *
     * @return string
     */
    public function getCountry()
    {
        return $this->country;
    }

    /**
     * Set phone
     *
     * @param string $phone
     *
     * @return Customer
     */
    public function setPhone($phone)
    {
        $this->phone = $phone;

        return $this;
    }

    /**
     * Get phone
     *
     * @return string
     */
    public function getPhone()
    {
        return $this->phone;
    }

    /**
     * Set fax
     *
     * @param string $fax
     *
     * @return Customer
     */
    public function setFax($fax)
    {
        $this->fax = $fax;

        return $this;
    }

    /**
     * Get fax
     *
     * @return string
     */
    public function getFax()
    {
        return $this->fax;
    }

    /**
     * Set siteweb
     *
     * @param string $siteweb
     *
     * @return Customer
     */
    public function setSiteweb($siteweb)
    {
        $this->siteweb = $siteweb;

        return $this;
    }

    /**
     * Get siteweb
     *
     * @return string
     */
    public function getSiteweb()
    {
        return $this->siteweb;
    }

    /**
     * Set emailprincipal
     *
     * @param string $emailprincipal
     *
     * @return Customer
     */
    public function setEmailprincipal($emailprincipal)
    {
        $this->emailprincipal = $emailprincipal;

        return $this;
    }

    /**
     * Get emailprincipal
     *
     * @return string
     */
    public function getEmailprincipal()
    {
        return $this->emailprincipal;
    }

    /**
     * Set secteur
     *
     * @param string $secteur
     *
     * @return Customer
     */
    public function setSecteur($secteur)
    {
        $this->secteur = $secteur;

        return $this;
    }

    /**
     * Get secteur
     *
     * @return string
     */
    public function getSecteur()
    {
        return $this->secteur;
    }

    /**
     * Set effectif
     *
     * @param string $effectif
     *
     * @return Customer
     */
    public function setEffectif($effectif)
    {
        $this->effectif = $effectif;

        return $this;
    }

    /**
     * Get effectif
     *
     * @return string
     */
    public function getEffectif()
    {
        return $this->effectif;
    }

    /**
     * Set formsociete
     *
     * @param string $formsociete
     *
     * @return Customer
     */
    public function setFormsociete($formsociete)
    {
        $this->formsociete = $formsociete;

        return $this;
    }

    /**
     * Get formsociete
     *
     * @return string
     */
    public function getFormsociete()
    {
        return $this->formsociete;
    }

    /**
     * Set caannuel
     *
     * @param string $caannuel
     *
     * @return Customer
     */
    public function setCaannuel($caannuel)
    {
        $this->caannuel = $caannuel;

        return $this;
    }

    /**
     * Get caannuel
     *
     * @return string
     */
    public function getCaannuel()
    {
        return $this->caannuel;
    }

    /**
     * Set representative
     *
     * @param integer $representative
     *
     * @return Customer
     */
    public function setRepresentative($representative)
    {
        $this->representative = $representative;

        return $this;
    }

    /**
     * Get representative
     *
     * @return integer
     */
    public function getRepresentative()
    {
        return $this->representative;
    }

    /**
     * Set expert
     *
     * @param string $expert
     *
     * @return Customer
     */
    public function setExpert($expert)
    {
        $this->expert = $expert;

        return $this;
    }

    /**
     * Get expert
     *
     * @return string
     */
    public function getExpert()
    {
        return $this->expert;
    }

    /**
     * Set typeclient
     *
     * @param string $typeclient
     *
     * @return Customer
     */
    public function setTypeclient($typeclient)
    {
        $this->typeclient = $typeclient;

        return $this;
    }

    /**
     * Get typeclient
     *
     * @return string
     */
    public function getTypeclient()
    {
        return $this->typeclient;
    }

    /**
     * Set domaineactivites
     *
     * @param string $domaineactivites
     *
     * @return Customer
     */
    public function setDomaineactivites($domaineactivites)
    {
        $this->domaineactivites = $domaineactivites;

        return $this;
    }

    /**
     * Get domaineactivites
     *
     * @return string
     */
    public function getDomaineactivites()
    {
        return $this->domaineactivites;
    }

    /**
     * Set filiale
     *
     * @param string $filiale
     *
     * @return Customer
     */
    public function setFiliale($filiale)
    {
        $this->filiale = $filiale;

        return $this;
    }

    /**
     * Get filiale
     *
     * @return string
     */
    public function getFiliale()
    {
        return $this->filiale;
    }

    /**
     * Set enabled
     *
     * @param boolean $enabled
     *
     * @return Customer
     */
    public function setEnabled($enabled)
    {
        $this->enabled = $enabled;

        return $this;
    }

    /**
     * Get enabled
     *
     * @return boolean
     */
    public function getEnabled()
    {
        return $this->enabled;
    }

    /**
     * Set nbOldDevis
     *
     * @param integer $nbOldDevis
     *
     * @return Customer
     */
    public function setNbOldDevis($nbOldDevis)
    {
        $this->nbOldDevis = $nbOldDevis;

        return $this;
    }

    /**
     * Get nbOldDevis
     *
     * @return integer
     */
    public function getNbOldDevis()
    {
        return $this->nbOldDevis;
    }

    /**
     * Set nbOldCommande
     *
     * @param integer $nbOldCommande
     *
     * @return Customer
     */
    public function setNbOldCommande($nbOldCommande)
    {
        $this->nbOldCommande = $nbOldCommande;

        return $this;
    }

    /**
     * Get nbOldCommande
     *
     * @return integer
     */
    public function getNbOldCommande()
    {
        return $this->nbOldCommande;
    }

    /**
     * Set isdealer
     *
     * @param boolean $isdealer
     *
     * @return Customer
     */
    public function setIsdealer($isdealer)
    {
        $this->isdealer = $isdealer;

        return $this;
    }

    /**
     * Get isdealer
     *
     * @return boolean
     */
    public function getIsdealer()
    {
        return $this->isdealer;
    }

    /**
     * Set isactivewebtoprint
     *
     * @param boolean $isactivewebtoprint
     *
     * @return Customer
     */
    public function setIsactivewebtoprint($isactivewebtoprint)
    {
        $this->isactivewebtoprint = $isactivewebtoprint;

        return $this;
    }

    /**
     * Get isactivewebtoprint
     *
     * @return boolean
     */
    public function getIsactivewebtoprint()
    {
        return $this->isactivewebtoprint;
    }

    /**
     * Set urlwebtoprint
     *
     * @param string $urlwebtoprint
     *
     * @return Customer
     */
    public function setUrlwebtoprint($urlwebtoprint)
    {
        $this->urlwebtoprint = $urlwebtoprint;

        return $this;
    }

    /**
     * Get urlwebtoprint
     *
     * @return string
     */
    public function getUrlwebtoprint()
    {
        return $this->urlwebtoprint;
    }

    /**
     * Set tvainra
     *
     * @param string $tvainra
     *
     * @return Customer
     */
    public function setTvainra($tvainra)
    {
        $this->tvainra = $tvainra;

        return $this;
    }

    /**
     * Get tvainra
     *
     * @return string
     */
    public function getTvainra()
    {
        return $this->tvainra;
    }

    /**
     * Set genderContactFacturation
     *
     * @param string $genderContactFacturation
     *
     * @return Customer
     */
    public function setGenderContactFacturation($genderContactFacturation)
    {
        $this->genderContactFacturation = $genderContactFacturation;

        return $this;
    }

    /**
     * Get genderContactFacturation
     *
     * @return string
     */
    public function getGenderContactFacturation()
    {
        return $this->genderContactFacturation;
    }

    /**
     * Set nameContactFacturation
     *
     * @param string $nameContactFacturation
     *
     * @return Customer
     */
    public function setNameContactFacturation($nameContactFacturation)
    {
        $this->nameContactFacturation = $nameContactFacturation;

        return $this;
    }

    /**
     * Get nameContactFacturation
     *
     * @return string
     */
    public function getNameContactFacturation()
    {
        return $this->nameContactFacturation;
    }

    /**
     * Set firstnameContactFacturation
     *
     * @param string $firstnameContactFacturation
     *
     * @return Customer
     */
    public function setFirstnameContactFacturation($firstnameContactFacturation)
    {
        $this->firstnameContactFacturation = $firstnameContactFacturation;

        return $this;
    }

    /**
     * Get firstnameContactFacturation
     *
     * @return string
     */
    public function getFirstnameContactFacturation()
    {
        return $this->firstnameContactFacturation;
    }

    /**
     * Set lastnameContactFacturation
     *
     * @param string $lastnameContactFacturation
     *
     * @return Customer
     */
    public function setLastnameContactFacturation($lastnameContactFacturation)
    {
        $this->lastnameContactFacturation = $lastnameContactFacturation;

        return $this;
    }

    /**
     * Get lastnameContactFacturation
     *
     * @return string
     */
    public function getLastnameContactFacturation()
    {
        return $this->lastnameContactFacturation;
    }

    /**
     * Set telContactFacturation
     *
     * @param string $telContactFacturation
     *
     * @return Customer
     */
    public function setTelContactFacturation($telContactFacturation)
    {
        $this->telContactFacturation = $telContactFacturation;

        return $this;
    }

    /**
     * Get telContactFacturation
     *
     * @return string
     */
    public function getTelContactFacturation()
    {
        return $this->telContactFacturation;
    }

    /**
     * Set mailContactFacturation
     *
     * @param string $mailContactFacturation
     *
     * @return Customer
     */
    public function setMailContactFacturation($mailContactFacturation)
    {
        $this->mailContactFacturation = $mailContactFacturation;

        return $this;
    }

    /**
     * Get mailContactFacturation
     *
     * @return string
     */
    public function getMailContactFacturation()
    {
        return $this->mailContactFacturation;
    }

    /**
     * Set seqContactFacturation
     *
     * @param string $seqContactFacturation
     *
     * @return Customer
     */
    public function setSeqContactFacturation($seqContactFacturation)
    {
        $this->seqContactFacturation = $seqContactFacturation;

        return $this;
    }

    /**
     * Get seqContactFacturation
     *
     * @return string
     */
    public function getSeqContactFacturation()
    {
        return $this->seqContactFacturation;
    }

    /**
     * Set adresseFacturation
     *
     * @param string $adresseFacturation
     *
     * @return Customer
     */
    public function setAdresseFacturation($adresseFacturation)
    {
        $this->adresseFacturation = $adresseFacturation;

        return $this;
    }

    /**
     * Get adresseFacturation
     *
     * @return string
     */
    public function getAdresseFacturation()
    {
        return $this->adresseFacturation;
    }

    /**
     * Set cityFacturation
     *
     * @param string $cityFacturation
     *
     * @return Customer
     */
    public function setCityFacturation($cityFacturation)
    {
        $this->cityFacturation = $cityFacturation;

        return $this;
    }

    /**
     * Get cityFacturation
     *
     * @return string
     */
    public function getCityFacturation()
    {
        return $this->cityFacturation;
    }

    /**
     * Set zipcodeFacturation
     *
     * @param string $zipcodeFacturation
     *
     * @return Customer
     */
    public function setZipcodeFacturation($zipcodeFacturation)
    {
        $this->zipcodeFacturation = $zipcodeFacturation;

        return $this;
    }

    /**
     * Get zipcodeFacturation
     *
     * @return string
     */
    public function getZipcodeFacturation()
    {
        return $this->zipcodeFacturation;
    }

    /**
     * Set countryFacturation
     *
     * @param string $countryFacturation
     *
     * @return Customer
     */
    public function setCountryFacturation($countryFacturation)
    {
        $this->countryFacturation = $countryFacturation;

        return $this;
    }

    /**
     * Get countryFacturation
     *
     * @return string
     */
    public function getCountryFacturation()
    {
        return $this->countryFacturation;
    }

    /**
     * Set limitCoface
     *
     * @param float $limitCoface
     *
     * @return Customer
     */
    public function setLimitCoface($limitCoface)
    {
        $this->limitCoface = $limitCoface;

        return $this;
    }

    /**
     * Get limitCoface
     *
     * @return float
     */
    public function getLimitCoface()
    {
        return $this->limitCoface;
    }

    /**
     * Set limitCsafe
     *
     * @param float $limitCsafe
     *
     * @return Customer
     */
    public function setLimitCsafe($limitCsafe)
    {
        $this->limitCsafe = $limitCsafe;

        return $this;
    }

    /**
     * Get limitCsafe
     *
     * @return float
     */
    public function getLimitCsafe()
    {
        return $this->limitCsafe;
    }

    /**
     * Set notecreditsafe
     *
     * @param integer $notecreditsafe
     *
     * @return Customer
     */
    public function setNotecreditsafe($notecreditsafe)
    {
        $this->notecreditsafe = $notecreditsafe;

        return $this;
    }

    /**
     * Get notecreditsafe
     *
     * @return integer
     */
    public function getNotecreditsafe()
    {
        return $this->notecreditsafe;
    }

    /**
     * Set datecreditsafe
     *
     * @param \DateTime $datecreditsafe
     *
     * @return Customer
     */
    public function setDatecreditsafe($datecreditsafe)
    {
        $this->datecreditsafe = $datecreditsafe;

        return $this;
    }

    /**
     * Get datecreditsafe
     *
     * @return \DateTime
     */
    public function getDatecreditsafe()
    {
        return $this->datecreditsafe;
    }

    /**
     * Set tva
     *
     * @param string $tva
     *
     * @return Customer
     */
    public function setTva($tva)
    {
        $this->tva = $tva;

        return $this;
    }

    /**
     * Get tva
     *
     * @return string
     */
    public function getTva()
    {
        return $this->tva;
    }

    /**
     * Set methodereglement
     *
     * @param string $methodereglement
     *
     * @return Customer
     */
    public function setMethodereglement($methodereglement)
    {
        $this->methodereglement = $methodereglement;

        return $this;
    }

    /**
     * Get methodereglement
     *
     * @return string
     */
    public function getMethodereglement()
    {
        return $this->methodereglement;
    }

    /**
     * Set modereglement
     *
     * @param string $modereglement
     *
     * @return Customer
     */
    public function setModereglement($modereglement)
    {
        $this->modereglement = $modereglement;

        return $this;
    }

    /**
     * Get modereglement
     *
     * @return string
     */
    public function getModereglement()
    {
        return $this->modereglement;
    }

    /**
     * Set delaireglement
     *
     * @param string $delaireglement
     *
     * @return Customer
     */
    public function setDelaireglement($delaireglement)
    {
        $this->delaireglement = $delaireglement;

        return $this;
    }

    /**
     * Get delaireglement
     *
     * @return string
     */
    public function getDelaireglement()
    {
        return $this->delaireglement;
    }

    /**
     * Set isAuto
     *
     * @param boolean $isAuto
     *
     * @return Customer
     */
    public function setIsAuto($isAuto)
    {
        $this->isAuto = $isAuto;

        return $this;
    }

    /**
     * Get isAuto
     *
     * @return boolean
     */
    public function getIsAuto()
    {
        return $this->isAuto;
    }

    /**
     * Set isRelanceBlocked
     *
     * @param boolean $isRelanceBlocked
     *
     * @return Customer
     */
    public function setIsRelanceBlocked($isRelanceBlocked)
    {
        $this->isRelanceBlocked = $isRelanceBlocked;

        return $this;
    }

    /**
     * Get isRelanceBlocked
     *
     * @return boolean
     */
    public function getIsRelanceBlocked()
    {
        return $this->isRelanceBlocked;
    }

    /**
     * Set customermargincode
     *
     * @param string $customermargincode
     *
     * @return Customer
     */
    public function setCustomermargincode($customermargincode)
    {
        $this->customermargincode = $customermargincode;

        return $this;
    }

    /**
     * Get customermargincode
     *
     * @return string
     */
    public function getCustomermargincode()
    {
        return $this->customermargincode;
    }

    /**
     * Set notifexpedition
     *
     * @param boolean $notifexpedition
     *
     * @return Customer
     */
    public function setNotifexpedition($notifexpedition)
    {
        $this->notifexpedition = $notifexpedition;

        return $this;
    }

    /**
     * Get notifexpedition
     *
     * @return boolean
     */
    public function getNotifexpedition()
    {
        return $this->notifexpedition;
    }

    /**
     * Set idfkdealerconfiguration
     *
     * @param integer $idfkdealerconfiguration
     *
     * @return Customer
     */
    public function setIdfkdealerconfiguration($idfkdealerconfiguration)
    {
        $this->idfkdealerconfiguration = $idfkdealerconfiguration;

        return $this;
    }

    /**
     * Get idfkdealerconfiguration
     *
     * @return integer
     */
    public function getIdfkdealerconfiguration()
    {
        return $this->idfkdealerconfiguration;
    }

    /**
     * Set nbvisites
     *
     * @param integer $nbvisites
     *
     * @return Customer
     */
    public function setNbvisites($nbvisites)
    {
        $this->nbvisites = $nbvisites;

        return $this;
    }

    /**
     * Get nbvisites
     *
     * @return integer
     */
    public function getNbvisites()
    {
        return $this->nbvisites;
    }

    /**
     * Set nbvisitesarealise
     *
     * @param integer $nbvisitesarealise
     *
     * @return Customer
     */
    public function setNbvisitesarealise($nbvisitesarealise)
    {
        $this->nbvisitesarealise = $nbvisitesarealise;

        return $this;
    }

    /**
     * Get nbvisitesarealise
     *
     * @return integer
     */
    public function getNbvisitesarealise()
    {
        return $this->nbvisitesarealise;
    }

    /**
     * Set lastvisite
     *
     * @param \DateTime $lastvisite
     *
     * @return Customer
     */
    public function setLastvisite($lastvisite)
    {
        $this->lastvisite = $lastvisite;

        return $this;
    }

    /**
     * Get lastvisite
     *
     * @return \DateTime
     */
    public function getLastvisite()
    {
        return $this->lastvisite;
    }

    /**
     * Set tauxmarge
     *
     * @param integer $tauxmarge
     *
     * @return Customer
     */
    public function setTauxmarge($tauxmarge)
    {
        $this->tauxmarge = $tauxmarge;

        return $this;
    }

    /**
     * Get tauxmarge
     *
     * @return integer
     */
    public function getTauxmarge()
    {
        return $this->tauxmarge;
    }

    /**
     * Set notegenerale
     *
     * @param integer $notegenerale
     *
     * @return Customer
     */
    public function setNotegenerale($notegenerale)
    {
        $this->notegenerale = $notegenerale;

        return $this;
    }

    /**
     * Get notegenerale
     *
     * @return integer
     */
    public function getNotegenerale()
    {
        return $this->notegenerale;
    }

    /**
     * Set codebp
     *
     * @param string $codebp
     *
     * @return Customer
     */
    public function setCodebp($codebp)
    {
        $this->codebp = $codebp;

        return $this;
    }

    /**
     * Get codebp
     *
     * @return string
     */
    public function getCodebp()
    {
        return $this->codebp;
    }

    /**
     * Set numerocpt
     *
     * @param string $numerocpt
     *
     * @return Customer
     */
    public function setNumerocpt($numerocpt)
    {
        $this->numerocpt = $numerocpt;

        return $this;
    }

    /**
     * Get numerocpt
     *
     * @return string
     */
    public function getNumerocpt()
    {
        return $this->numerocpt;
    }

    /**
     * Set domiciliation
     *
     * @param string $domiciliation
     *
     * @return Customer
     */
    public function setDomiciliation($domiciliation)
    {
        $this->domiciliation = $domiciliation;

        return $this;
    }

    /**
     * Get domiciliation
     *
     * @return string
     */
    public function getDomiciliation()
    {
        return $this->domiciliation;
    }

    /**
     * Set codeguichet
     *
     * @param string $codeguichet
     *
     * @return Customer
     */
    public function setCodeguichet($codeguichet)
    {
        $this->codeguichet = $codeguichet;

        return $this;
    }

    /**
     * Get codeguichet
     *
     * @return string
     */
    public function getCodeguichet()
    {
        return $this->codeguichet;
    }

    /**
     * Set clerib
     *
     * @param string $clerib
     *
     * @return Customer
     */
    public function setClerib($clerib)
    {
        $this->clerib = $clerib;

        return $this;
    }

    /**
     * Get clerib
     *
     * @return string
     */
    public function getClerib()
    {
        return $this->clerib;
    }

    /**
     * Set domiciliationiban
     *
     * @param string $domiciliationiban
     *
     * @return Customer
     */
    public function setDomiciliationiban($domiciliationiban)
    {
        $this->domiciliationiban = $domiciliationiban;

        return $this;
    }

    /**
     * Get domiciliationiban
     *
     * @return string
     */
    public function getDomiciliationiban()
    {
        return $this->domiciliationiban;
    }

    /**
     * Set descgeneral
     *
     * @param string $descgeneral
     *
     * @return Customer
     */
    public function setDescgeneral($descgeneral)
    {
        $this->descgeneral = $descgeneral;

        return $this;
    }

    /**
     * Get descgeneral
     *
     * @return string
     */
    public function getDescgeneral()
    {
        return $this->descgeneral;
    }

    /**
     * Set caprevisionnel
     *
     * @param string $caprevisionnel
     *
     * @return Customer
     */
    public function setCaprevisionnel($caprevisionnel)
    {
        $this->caprevisionnel = $caprevisionnel;

        return $this;
    }

    /**
     * Get caprevisionnel
     *
     * @return string
     */
    public function getCaprevisionnel()
    {
        return $this->caprevisionnel;
    }

    /**
     * Set remfinancier
     *
     * @param string $remfinancier
     *
     * @return Customer
     */
    public function setRemfinancier($remfinancier)
    {
        $this->remfinancier = $remfinancier;

        return $this;
    }

    /**
     * Get remfinancier
     *
     * @return string
     */
    public function getRemfinancier()
    {
        return $this->remfinancier;
    }

    /**
     * Set metiersmyhd
     *
     * @param string $metiersmyhd
     *
     * @return Customer
     */
    public function setMetiersmyhd($metiersmyhd)
    {
        $this->metiersmyhd = $metiersmyhd;

        return $this;
    }

    /**
     * Get metiersmyhd
     *
     * @return string
     */
    public function getMetiersmyhd()
    {
        return $this->metiersmyhd;
    }

    /**
     * Set isglobalblocked
     *
     * @param boolean $isglobalblocked
     *
     * @return Customer
     */
    public function setIsglobalblocked($isglobalblocked)
    {
        $this->isglobalblocked = $isglobalblocked;

        return $this;
    }

    /**
     * Get isglobalblocked
     *
     * @return boolean
     */
    public function getIsglobalblocked()
    {
        return $this->isglobalblocked;
    }

    /**
     * Set currencyId
     *
     * @param integer $currencyId
     *
     * @return Customer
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
     * Set isactive
     *
     * @param boolean $isactive
     *
     * @return Customer
     */
    public function setIsactive($isactive)
    {
        $this->isactive = $isactive;

        return $this;
    }

    /**
     * Get isactive
     *
     * @return boolean
     */
    public function getIsactive()
    {
        return $this->isactive;
    }
}
