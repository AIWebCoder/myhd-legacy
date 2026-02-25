<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Representative
 *
 * @ORM\Table(name="representative")
 * @ORM\Entity
 */
class Representative
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idRepresentative", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idrepresentative;

    /**
     * @var integer
     *
     * @ORM\Column(name="representativeseq", type="integer", nullable=true)
     */
    private $representativeseq;

    /**
     * @var integer
     *
     * @ORM\Column(name="representativecode", type="integer", nullable=false)
     */
    private $representativecode;

    /**
     * @var string
     *
     * @ORM\Column(name="gender", type="string", length=45, nullable=true)
     */
    private $gender;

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
     * @ORM\Column(name="representativename", type="string", length=45, nullable=false)
     */
    private $representativename;

    /**
     * @var string
     *
     * @ORM\Column(name="representativemail", type="string", length=255, nullable=true)
     */
    private $representativemail;

    /**
     * @var boolean
     *
     * @ORM\Column(name="representativeactive", type="boolean", nullable=true)
     */
    private $representativeactive = '1';

    /**
     * @var boolean
     *
     * @ORM\Column(name="auto_send_mail", type="boolean", nullable=false)
     */
    private $autoSendMail = '0';

    /**
     * @var string
     *
     * @ORM\Column(name="adress", type="text", nullable=true)
     */
    private $adress;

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
     * @var integer
     *
     * @ORM\Column(name="fax", type="integer", nullable=true)
     */
    private $fax;

    /**
     * @var string
     *
     * @ORM\Column(name="company", type="string", length=45, nullable=true)
     */
    private $company;

    /**
     * @var string
     *
     * @ORM\Column(name="establishment", type="string", length=45, nullable=true)
     */
    private $establishment;

    /**
     * @var integer
     *
     * @ORM\Column(name="repComm", type="integer", nullable=true)
     */
    private $repcomm;

    /**
     * @var string
     *
     * @ORM\Column(name="idCrm", type="string", length=45, nullable=true)
     */
    private $idcrm;

    /**
     * @var integer
     *
     * @ORM\Column(name="tcxCode", type="integer", nullable=true)
     */
    private $tcxcode;

    /**
     * @var boolean
     *
     * @ORM\Column(name="isExpert", type="boolean", nullable=false)
     */
    private $isexpert = '0';



    /**
     * Get idrepresentative
     *
     * @return integer
     */
    public function getIdrepresentative()
    {
        return $this->idrepresentative;
    }

    /**
     * Set representativeseq
     *
     * @param integer $representativeseq
     *
     * @return Representative
     */
    public function setRepresentativeseq($representativeseq)
    {
        $this->representativeseq = $representativeseq;

        return $this;
    }

    /**
     * Get representativeseq
     *
     * @return integer
     */
    public function getRepresentativeseq()
    {
        return $this->representativeseq;
    }

    /**
     * Set representativecode
     *
     * @param integer $representativecode
     *
     * @return Representative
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
     * Set gender
     *
     * @param string $gender
     *
     * @return Representative
     */
    public function setGender($gender)
    {
        $this->gender = $gender;

        return $this;
    }

    /**
     * Get gender
     *
     * @return string
     */
    public function getGender()
    {
        return $this->gender;
    }

    /**
     * Set firstname
     *
     * @param string $firstname
     *
     * @return Representative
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
     * @return Representative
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
     * Set representativename
     *
     * @param string $representativename
     *
     * @return Representative
     */
    public function setRepresentativename($representativename)
    {
        $this->representativename = $representativename;

        return $this;
    }

    /**
     * Get representativename
     *
     * @return string
     */
    public function getRepresentativename()
    {
        return $this->representativename;
    }

    /**
     * Set representativemail
     *
     * @param string $representativemail
     *
     * @return Representative
     */
    public function setRepresentativemail($representativemail)
    {
        $this->representativemail = $representativemail;

        return $this;
    }

    /**
     * Get representativemail
     *
     * @return string
     */
    public function getRepresentativemail()
    {
        return $this->representativemail;
    }

    /**
     * Set representativeactive
     *
     * @param boolean $representativeactive
     *
     * @return Representative
     */
    public function setRepresentativeactive($representativeactive)
    {
        $this->representativeactive = $representativeactive;

        return $this;
    }

    /**
     * Get representativeactive
     *
     * @return boolean
     */
    public function getRepresentativeactive()
    {
        return $this->representativeactive;
    }

    /**
     * Set autoSendMail
     *
     * @param boolean $autoSendMail
     *
     * @return Representative
     */
    public function setAutoSendMail($autoSendMail)
    {
        $this->autoSendMail = $autoSendMail;

        return $this;
    }

    /**
     * Get autoSendMail
     *
     * @return boolean
     */
    public function getAutoSendMail()
    {
        return $this->autoSendMail;
    }

    /**
     * Set adress
     *
     * @param string $adress
     *
     * @return Representative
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
     * Set city
     *
     * @param string $city
     *
     * @return Representative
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
     * @return Representative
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
     * @return Representative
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
     * @return Representative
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
     * @param integer $fax
     *
     * @return Representative
     */
    public function setFax($fax)
    {
        $this->fax = $fax;

        return $this;
    }

    /**
     * Get fax
     *
     * @return integer
     */
    public function getFax()
    {
        return $this->fax;
    }

    /**
     * Set company
     *
     * @param string $company
     *
     * @return Representative
     */
    public function setCompany($company)
    {
        $this->company = $company;

        return $this;
    }

    /**
     * Get company
     *
     * @return string
     */
    public function getCompany()
    {
        return $this->company;
    }

    /**
     * Set establishment
     *
     * @param string $establishment
     *
     * @return Representative
     */
    public function setEstablishment($establishment)
    {
        $this->establishment = $establishment;

        return $this;
    }

    /**
     * Get establishment
     *
     * @return string
     */
    public function getEstablishment()
    {
        return $this->establishment;
    }

    /**
     * Set repcomm
     *
     * @param integer $repcomm
     *
     * @return Representative
     */
    public function setRepcomm($repcomm)
    {
        $this->repcomm = $repcomm;

        return $this;
    }

    /**
     * Get repcomm
     *
     * @return integer
     */
    public function getRepcomm()
    {
        return $this->repcomm;
    }

    /**
     * Set idcrm
     *
     * @param string $idcrm
     *
     * @return Representative
     */
    public function setIdcrm($idcrm)
    {
        $this->idcrm = $idcrm;

        return $this;
    }

    /**
     * Get idcrm
     *
     * @return string
     */
    public function getIdcrm()
    {
        return $this->idcrm;
    }

    /**
     * Set tcxcode
     *
     * @param integer $tcxcode
     *
     * @return Representative
     */
    public function setTcxcode($tcxcode)
    {
        $this->tcxcode = $tcxcode;

        return $this;
    }

    /**
     * Get tcxcode
     *
     * @return integer
     */
    public function getTcxcode()
    {
        return $this->tcxcode;
    }

    /**
     * Set isexpert
     *
     * @param boolean $isexpert
     *
     * @return Representative
     */
    public function setIsexpert($isexpert)
    {
        $this->isexpert = $isexpert;

        return $this;
    }

    /**
     * Get isexpert
     *
     * @return boolean
     */
    public function getIsexpert()
    {
        return $this->isexpert;
    }
}
