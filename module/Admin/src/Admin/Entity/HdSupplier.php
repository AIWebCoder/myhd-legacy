<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * HdSupplier
 *
 * @ORM\Table(name="hd_supplier")
 * @ORM\Entity
 */
class HdSupplier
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
     * @var integer
     *
     * @ORM\Column(name="ordre", type="integer", nullable=false)
     */
    private $ordre = '0';

    /**
     * @var string
     *
     * @ORM\Column(name="code", type="string", length=45, nullable=true)
     */
    private $code;

    /**
     * @var string
     *
     * @ORM\Column(name="typeFrs", type="string", length=255, nullable=true)
     */
    private $typefrs;

    /**
     * @var string
     *
     * @ORM\Column(name="name", type="string", length=255, nullable=false)
     */
    private $name;

    /**
     * @var string
     *
     * @ORM\Column(name="siret", type="string", length=255, nullable=true)
     */
    private $siret;

    /**
     * @var string
     *
     * @ORM\Column(name="siren", type="string", length=255, nullable=true)
     */
    private $siren;

    /**
     * @var string
     *
     * @ORM\Column(name="tva", type="string", length=45, nullable=true)
     */
    private $tva;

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
     * @ORM\Column(name="genderContact", type="string", length=255, nullable=true)
     */
    private $gendercontact;

    /**
     * @var string
     *
     * @ORM\Column(name="firstnameContact", type="string", length=255, nullable=true)
     */
    private $firstnamecontact;

    /**
     * @var string
     *
     * @ORM\Column(name="lastnameContact", type="string", length=45, nullable=true)
     */
    private $lastnamecontact;

    /**
     * @var string
     *
     * @ORM\Column(name="emailContact", type="string", length=255, nullable=true)
     */
    private $emailcontact;

    /**
     * @var string
     *
     * @ORM\Column(name="adressOne", type="text", length=65535, nullable=true)
     */
    private $adressone;

    /**
     * @var string
     *
     * @ORM\Column(name="adressTwo", type="text", length=65535, nullable=true)
     */
    private $adresstwo;

    /**
     * @var string
     *
     * @ORM\Column(name="adressThree", type="text", length=65535, nullable=true)
     */
    private $adressthree;

    /**
     * @var string
     *
     * @ORM\Column(name="zipCode", type="string", length=45, nullable=true)
     */
    private $zipcode;

    /**
     * @var string
     *
     * @ORM\Column(name="city", type="string", length=45, nullable=true)
     */
    private $city;

    /**
     * @var string
     *
     * @ORM\Column(name="country", type="string", length=45, nullable=true)
     */
    private $country;

    /**
     * @var string
     *
     * @ORM\Column(name="tel", type="string", length=45, nullable=true)
     */
    private $tel;

    /**
     * @var string
     *
     * @ORM\Column(name="portable", type="string", length=45, nullable=true)
     */
    private $portable;

    /**
     * @var string
     *
     * @ORM\Column(name="fax", type="string", length=45, nullable=true)
     */
    private $fax;

    /**
     * @var string
     *
     * @ORM\Column(name="websiteAdress", type="string", length=255, nullable=true)
     */
    private $websiteadress;

    /**
     * @var boolean
     *
     * @ORM\Column(name="isActive", type="boolean", nullable=false)
     */
    private $isactive = '1';

    /**
     * @var boolean
     *
     * @ORM\Column(name="archived", type="boolean", nullable=false)
     */
    private $archived = '0';

    /**
     * @var boolean
     *
     * @ORM\Column(name="isSynchronisedCrm", type="boolean", nullable=false)
     */
    private $issynchronisedcrm = '0';

    /**
     * @var boolean
     *
     * @ORM\Column(name="isSynchronisedWtp", type="boolean", nullable=false)
     */
    private $issynchronisedwtp = '0';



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
     * Set ordre
     *
     * @param integer $ordre
     *
     * @return HdSupplier
     */
    public function setOrdre($ordre)
    {
        $this->ordre = $ordre;

        return $this;
    }

    /**
     * Get ordre
     *
     * @return integer
     */
    public function getOrdre()
    {
        return $this->ordre;
    }

    /**
     * Set code
     *
     * @param string $code
     *
     * @return HdSupplier
     */
    public function setCode($code)
    {
        $this->code = $code;

        return $this;
    }

    /**
     * Get code
     *
     * @return string
     */
    public function getCode()
    {
        return $this->code;
    }

    /**
     * Set typefrs
     *
     * @param string $typefrs
     *
     * @return HdSupplier
     */
    public function setTypefrs($typefrs)
    {
        $this->typefrs = $typefrs;

        return $this;
    }

    /**
     * Get typefrs
     *
     * @return string
     */
    public function getTypefrs()
    {
        return $this->typefrs;
    }

    /**
     * Set name
     *
     * @param string $name
     *
     * @return HdSupplier
     */
    public function setName($name)
    {
        $this->name = $name;

        return $this;
    }

    /**
     * Get name
     *
     * @return string
     */
    public function getName()
    {
        return $this->name;
    }

    /**
     * Set siret
     *
     * @param string $siret
     *
     * @return HdSupplier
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
     * @return HdSupplier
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
     * Set tva
     *
     * @param string $tva
     *
     * @return HdSupplier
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
     * Set creationdate
     *
     * @param \DateTime $creationdate
     *
     * @return HdSupplier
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
     * @return HdSupplier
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
     * Set gendercontact
     *
     * @param string $gendercontact
     *
     * @return HdSupplier
     */
    public function setGendercontact($gendercontact)
    {
        $this->gendercontact = $gendercontact;

        return $this;
    }

    /**
     * Get gendercontact
     *
     * @return string
     */
    public function getGendercontact()
    {
        return $this->gendercontact;
    }

    /**
     * Set firstnamecontact
     *
     * @param string $firstnamecontact
     *
     * @return HdSupplier
     */
    public function setFirstnamecontact($firstnamecontact)
    {
        $this->firstnamecontact = $firstnamecontact;

        return $this;
    }

    /**
     * Get firstnamecontact
     *
     * @return string
     */
    public function getFirstnamecontact()
    {
        return $this->firstnamecontact;
    }

    /**
     * Set lastnamecontact
     *
     * @param string $lastnamecontact
     *
     * @return HdSupplier
     */
    public function setLastnamecontact($lastnamecontact)
    {
        $this->lastnamecontact = $lastnamecontact;

        return $this;
    }

    /**
     * Get lastnamecontact
     *
     * @return string
     */
    public function getLastnamecontact()
    {
        return $this->lastnamecontact;
    }

    /**
     * Set emailcontact
     *
     * @param string $emailcontact
     *
     * @return HdSupplier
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
     * Set adressone
     *
     * @param string $adressone
     *
     * @return HdSupplier
     */
    public function setAdressone($adressone)
    {
        $this->adressone = $adressone;

        return $this;
    }

    /**
     * Get adressone
     *
     * @return string
     */
    public function getAdressone()
    {
        return $this->adressone;
    }

    /**
     * Set adresstwo
     *
     * @param string $adresstwo
     *
     * @return HdSupplier
     */
    public function setAdresstwo($adresstwo)
    {
        $this->adresstwo = $adresstwo;

        return $this;
    }

    /**
     * Get adresstwo
     *
     * @return string
     */
    public function getAdresstwo()
    {
        return $this->adresstwo;
    }

    /**
     * Set adressthree
     *
     * @param string $adressthree
     *
     * @return HdSupplier
     */
    public function setAdressthree($adressthree)
    {
        $this->adressthree = $adressthree;

        return $this;
    }

    /**
     * Get adressthree
     *
     * @return string
     */
    public function getAdressthree()
    {
        return $this->adressthree;
    }

    /**
     * Set zipcode
     *
     * @param string $zipcode
     *
     * @return HdSupplier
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
     * Set city
     *
     * @param string $city
     *
     * @return HdSupplier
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
     * Set country
     *
     * @param string $country
     *
     * @return HdSupplier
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
     * Set tel
     *
     * @param string $tel
     *
     * @return HdSupplier
     */
    public function setTel($tel)
    {
        $this->tel = $tel;

        return $this;
    }

    /**
     * Get tel
     *
     * @return string
     */
    public function getTel()
    {
        return $this->tel;
    }


    /**
     * Set portable
     *
     * @param string $portable
     *
     * @return HdSupplier
     */
    public function setPortable($portable)
    {
        $this->portable = $portable;

        return $this;
    }

    /**
     * Get portable
     *
     * @return string
     */
    public function getPortable()
    {
        return $this->portable;
    }


    /**
     * Set fax
     *
     * @param string $fax
     *
     * @return HdSupplier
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
     * Set websiteadress
     *
     * @param string $websiteadress
     *
     * @return HdSupplier
     */
    public function setWebsiteadress($websiteadress)
    {
        $this->websiteadress = $websiteadress;

        return $this;
    }

    /**
     * Get websiteadress
     *
     * @return string
     */
    public function getWebsiteadress()
    {
        return $this->websiteadress;
    }

    /**
     * Set isactive
     *
     * @param boolean $isactive
     *
     * @return HdSupplier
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

    /**
     * Set archived
     *
     * @param boolean $archived
     *
     * @return HdSupplier
     */
    public function setArchived($archived)
    {
        $this->archived = $archived;

        return $this;
    }

    /**
     * Get archived
     *
     * @return boolean
     */
    public function getArchived()
    {
        return $this->archived;
    }

    /**
     * Set issynchronisedcrm
     *
     * @param boolean $issynchronisedcrm
     *
     * @return HdSupplier
     */
    public function setIssynchronisedcrm($issynchronisedcrm)
    {
        $this->issynchronisedcrm = $issynchronisedcrm;

        return $this;
    }

    /**
     * Get issynchronisedcrm
     *
     * @return boolean
     */
    public function getIssynchronisedcrm()
    {
        return $this->issynchronisedcrm;
    }

    /**
     * Set issynchronisedwtp
     *
     * @param boolean $issynchronisedwtp
     *
     * @return HdSupplier
     */
    public function setIssynchronisedwtp($issynchronisedwtp)
    {
        $this->issynchronisedwtp = $issynchronisedwtp;

        return $this;
    }

    /**
     * Get issynchronisedwtp
     *
     * @return boolean
     */
    public function getIssynchronisedwtp()
    {
        return $this->issynchronisedwtp;
    }
}
