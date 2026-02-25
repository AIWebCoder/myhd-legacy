<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Contact
 *
 * @ORM\Table(name="contact", indexes={@ORM\Index(name="FK_Contact", columns={"customerid"})})
 * @ORM\Entity
 */
class Contact
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idContact", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idcontact;

    /**
     * @var string
     *
     * @ORM\Column(name="genderContact", type="string", length=255, nullable=true)
     */
    private $gendercontact;

    /**
     * @var string
     *
     * @ORM\Column(name="firstname", type="string", length=255, nullable=true)
     */
    private $firstname;

    /**
     * @var string
     *
     * @ORM\Column(name="lastname", type="string", length=255, nullable=true)
     */
    private $lastname;

    /**
     * @var string
     *
     * @ORM\Column(name="emailContact", type="string", length=250, nullable=false)
     */
    private $emailcontact;

    /**
     * @var string
     *
     * @ORM\Column(name="metiersMyhd", type="string", length=55, nullable=true)
     */
    private $metiersmyhd;
    
    /**
     * @var string
     *
     * @ORM\Column(name="linkedin", type="string", length=255, nullable=true)
     */
    private $linkedin;

    /**
     * @var boolean
     *
     * @ORM\Column(name="statusContact", type="boolean", nullable=false)
     */
    private $statuscontact;

    /**
     * @var string
     *
     * @ORM\Column(name="phone", type="string", length=45, nullable=true)
     */
    private $phone;

    /**
     * @var string
     *
     * @ORM\Column(name="mobile", type="string", length=45, nullable=true)
     */
    private $mobile;

    /**
     * @var string
     *
     * @ORM\Column(name="fax", type="string", length=255, nullable=true)
     */
    private $fax;

    /**
     * @var string
     *
     * @ORM\Column(name="adress", type="text", length=65535, nullable=true)
     */
    private $adress;

    /**
     * @var string
     *
     * @ORM\Column(name="zipcode", type="string", length=45, nullable=true)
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
     * @var integer
     *
     * @ORM\Column(name="isFirst", type="integer", nullable=true)
     */
    private $isfirst;

    /**
     * @var integer
     *
     * @ORM\Column(name="emailnotification", type="integer", nullable=true)
     */
    private $emailnotification;

    /**
     * @var integer
     *
     * @ORM\Column(name="batnotification", type="integer", nullable=true)
     */
    private $batnotification;

    /**
     * @var integer
     *
     * @ORM\Column(name="contactseq", type="integer", nullable=true)
     */
    private $contactseq;

    /**
     * @var boolean
     *
     * @ORM\Column(name="is_contact_webtoprint", type="boolean", nullable=true)
     */
    private $isContactWebtoprint = '0';

    /**
     * @var boolean
     *
     * @ORM\Column(name="is_active", type="boolean", nullable=false)
     */
    private $isActive = '1';

    /**
     * @var integer
     *
     * @ORM\Column(name="customerid", type="bigint", nullable=true)
     */
    private $customerid;

    /**
     * @var string
     *
     * @ORM\Column(name="fonction", type="string", length=255, nullable=true)
     */
    private $fonction;

    /**
     * @var string
     *
     * @ORM\Column(name="typeContact", type="string", length=255, nullable=true)
     */
    private $typecontact;

    /**
     * @var integer
     *
     * @ORM\Column(name="idFkSupplier", type="bigint", nullable=true)
     */
    private $idfksupplier;

    /**
     * @var boolean
     *
     * @ORM\Column(name="islivraison", type="boolean", nullable=true)
     */
    private $islivraison;



    /**
     * Get idcontact
     *
     * @return integer
     */
    public function getIdcontact()
    {
        return $this->idcontact;
    }

    /**
     * Set gendercontact
     *
     * @param string $gendercontact
     *
     * @return Contact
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
     * Set firstname
     *
     * @param string $firstname
     *
     * @return Contact
     */
    public function setFirstname($firstname)
    {
        $this->firstname = $firstname;

        return $this;
    }

    /**
     * Get firstname
     *
     * @return string
     */
    public function getFirstname()
    {
        return $this->firstname;
    }

    /**
     * Set lastname
     *
     * @param string $lastname
     *
     * @return Contact
     */
    public function setLastname($lastname)
    {
        $this->lastname = $lastname;

        return $this;
    }

    /**
     * Get lastname
     *
     * @return string
     */
    public function getLastname()
    {
        return $this->lastname;
    }

    /**
     * Set emailcontact
     *
     * @param string $emailcontact
     *
     * @return Contact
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
     * Set metiersmyhd
     *
     * @param string $metiersmyhd
     * @return Contact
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
     * Set linkedin
     *
     * @param string $linkedin
     *
     * @return Contact
     */
    public function setLinkedin($linkedin)
    {
        $this->linkedin = $linkedin;

        return $this;
    }

    /**
     * Get linkedin
     *
     * @return string
     */
    public function getLinkedin()
    {
        return $this->linkedin;
    }

    /**
     * Set statuscontact
     *
     * @param boolean $statuscontact
     *
     * @return Contact
     */
    public function setStatuscontact($statuscontact)
    {
        $this->statuscontact = $statuscontact;

        return $this;
    }

    /**
     * Get statuscontact
     *
     * @return boolean
     */
    public function getStatuscontact()
    {
        return $this->statuscontact;
    }

    /**
     * Set phone
     *
     * @param string $phone
     *
     * @return Contact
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
     * Set mobile
     *
     * @param string $mobile
     *
     * @return Contact
     */
    public function setMobile($mobile)
    {
        $this->mobile = $mobile;

        return $this;
    }

    /**
     * Get mobile
     *
     * @return string
     */
    public function getMobile()
    {
        return $this->mobile;
    }

    /**
     * Set fax
     *
     * @param string $fax
     *
     * @return Contact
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
     * Set adress
     *
     * @param string $adress
     *
     * @return Contact
     */
    public function setAdress($adress)
    {
        $this->adress = $adress;

        return $this;
    }

    /**
     * Get adress
     *
     * @return string
     */
    public function getAdress()
    {
        return $this->adress;
    }

    /**
     * Set zipcode
     *
     * @param string $zipcode
     *
     * @return Contact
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
     * @return Contact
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
     * @return Contact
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
     * Set isfirst
     *
     * @param integer $isfirst
     *
     * @return Contact
     */
    public function setIsfirst($isfirst)
    {
        $this->isfirst = $isfirst;

        return $this;
    }

    /**
     * Get isfirst
     *
     * @return integer
     */
    public function getIsfirst()
    {
        return $this->isfirst;
    }

    /**
     * Set emailnotification
     *
     * @param integer $emailnotification
     *
     * @return Contact
     */
    public function setEmailnotification($emailnotification)
    {
        $this->emailnotification = $emailnotification;

        return $this;
    }

    /**
     * Get emailnotification
     *
     * @return integer
     */
    public function getEmailnotification()
    {
        return $this->emailnotification;
    }

    /**
     * Set batnotification
     *
     * @param integer $batnotification
     *
     * @return Contact
     */
    public function setBatnotification($batnotification)
    {
        $this->batnotification = $batnotification;

        return $this;
    }

    /**
     * Get batnotification
     *
     * @return integer
     */
    public function getBatnotification()
    {
        return $this->batnotification;
    }

    /**
     * Set contactseq
     *
     * @param integer $contactseq
     *
     * @return Contact
     */
    public function setContactseq($contactseq)
    {
        $this->contactseq = $contactseq;

        return $this;
    }

    /**
     * Get contactseq
     *
     * @return integer
     */
    public function getContactseq()
    {
        return $this->contactseq;
    }

    /**
     * Set isContactWebtoprint
     *
     * @param boolean $isContactWebtoprint
     *
     * @return Contact
     */
    public function setIsContactWebtoprint($isContactWebtoprint)
    {
        $this->isContactWebtoprint = $isContactWebtoprint;

        return $this;
    }

    /**
     * Get isContactWebtoprint
     *
     * @return boolean
     */
    public function getIsContactWebtoprint()
    {
        return $this->isContactWebtoprint;
    }

    /**
     * Set isActive
     *
     * @param boolean $isActive
     *
     * @return Contact
     */
    public function setIsActive($isActive)
    {
        $this->isActive = $isActive;

        return $this;
    }

    /**
     * Get isActive
     *
     * @return boolean
     */
    public function getIsActive()
    {
        return $this->isActive;
    }

    /**
     * Set customerid
     *
     * @param integer $customerid
     *
     * @return Contact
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
     * Set fonction
     *
     * @param string $fonction
     *
     * @return Contact
     */
    public function setFonction($fonction)
    {
        $this->fonction = $fonction;

        return $this;
    }

    /**
     * Get fonction
     *
     * @return string
     */
    public function getFonction()
    {
        return $this->fonction;
    }

    /**
     * Set typecontact
     *
     * @param string $typecontact
     *
     * @return Contact
     */
    public function setTypecontact($typecontact)
    {
        $this->typecontact = $typecontact;

        return $this;
    }

    /**
     * Get typecontact
     *
     * @return string
     */
    public function getTypecontact()
    {
        return $this->typecontact;
    }

    /**
     * Set idfksupplier
     *
     * @param integer $idfksupplier
     *
     * @return Contact
     */
    public function setIdfksupplier($idfksupplier)
    {
        $this->idfksupplier = $idfksupplier;

        return $this;
    }

    /**
     * Get idfksupplier
     *
     * @return integer
     */
    public function getIdfksupplier()
    {
        return $this->idfksupplier;
    }

    /**
     * Set islivraison
     *
     * @param boolean $islivraison
     *
     * @return Contact
     */
    public function setIslivraison($islivraison)
    {
        $this->islivraison = $islivraison;

        return $this;
    }

    /**
     * Get islivraison
     *
     * @return boolean
     */
    public function getIslivraison()
    {
        return $this->islivraison;
    }
}
