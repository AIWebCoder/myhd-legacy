<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * User
 *
 * @ORM\Table(name="user", indexes={@ORM\Index(name="FK_userHasLang", columns={"langIdlang"}), @ORM\Index(name="profileid", columns={"profileid"}), @ORM\Index(name="idContactUser", columns={"idContactUser"})})
 * @ORM\Entity
 */
class User
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idUser", type="integer", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $iduser;

    /**
     * @var string
     *
     * @ORM\Column(name="firstnameUser", type="string", length=50, nullable=false)
     */
    private $firstnameuser;

    /**
     * @var string
     *
     * @ORM\Column(name="lastnameUser", type="string", length=50, nullable=false)
     */
    private $lastnameuser;

    /**
     * @var string
     *
     * @ORM\Column(name="emailUser", type="string", length=250, nullable=false)
     */
    private $emailuser;

    /**
     * @var string
     *
     * @ORM\Column(name="loginUser", type="string", length=250, nullable=false)
     */
    private $loginuser;

    /**
     * @var string
     *
     * @ORM\Column(name="passwordUser", type="string", length=250, nullable=false)
     */
    private $passworduser;

    /**
     * @var string
     *
     * @ORM\Column(name="barcodeUser", type="string", length=255, nullable=true)
     */
    private $barcodeuser;

    /**
     * @var string
     *
     * @ORM\Column(name="rankUser", type="decimal", precision=8, scale=0, nullable=false)
     */
    private $rankuser;

    /**
     * @var boolean
     *
     * @ORM\Column(name="isActiveUser", type="boolean", nullable=false)
     */
    private $isactiveuser;

    /**
     * @var string
     *
     * @ORM\Column(name="dateRegisterUser", type="decimal", precision=11, scale=0, nullable=false)
     */
    private $dateregisteruser;

    /**
     * @var string
     *
     * @ORM\Column(name="dateLastLoginUser", type="decimal", precision=11, scale=0, nullable=true)
     */
    private $datelastloginuser;

    /**
     * @var string
     *
     * @ORM\Column(name="ipUser", type="string", length=250, nullable=false)
     */
    private $ipuser;

    /**
     * @var string
     *
     * @ORM\Column(name="lastloginUser", type="decimal", precision=11, scale=0, nullable=true)
     */
    private $lastloginuser;

    /**
     * @var string
     *
     * @ORM\Column(name="genderUser", type="string", length=4, nullable=false)
     */
    private $genderuser;

    /**
     * @var string
     *
     * @ORM\Column(name="token", type="string", length=255, nullable=true)
     */
    private $token;

    /**
     * @var string
     *
     * @ORM\Column(name="notecolor", type="string", length=45, nullable=true)
     */
    private $notecolor;

    /**
     * @var string
     *
     * @ORM\Column(name="tokenBat", type="string", length=255, nullable=true)
     */
    private $tokenbat;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="tokenBatDate", type="datetime", nullable=true)
     */
    private $tokenbatdate;

    /**
     * @var boolean
     *
     * @ORM\Column(name="isFirstVisit", type="boolean", nullable=true)
     */
    private $isfirstvisit = '0';

    /**
     * @var integer
     *
     * @ORM\Column(name="representativeCode", type="integer", nullable=true)
     */
    private $representativecode;

    /**
     * @var string
     *
     * @ORM\Column(name="userDevisCode", type="string", length=25, nullable=true)
     */
    private $userdeviscode;

    /**
     * @var integer
     *
     * @ORM\Column(name="idCustomer", type="bigint", nullable=false)
     */
    private $idcustomer;

    /**
     * @var integer
     *
     * @ORM\Column(name="idContactUser", type="bigint", nullable=true)
     */
    private $idcontactuser;

    /**
     * @var boolean
     *
     * @ORM\Column(name="isAutorisedToAddPapers", type="boolean", nullable=false)
     */
    private $isautorisedtoaddpapers = '0';

    /**
     * @var boolean
     *
     * @ORM\Column(name="autoPrintLetterDevis", type="boolean", nullable=false)
     */
    private $autoprintletterdevis = '0';

    /**
     * @var boolean
     *
     * @ORM\Column(name="isResponsable", type="boolean", nullable=false)
     */
    private $isresponsable = '0';

    /**
     * @var boolean
     *
     * @ORM\Column(name="clientAutorizedRfq", type="boolean", nullable=false)
     */
    private $clientautorizedrfq = '0';

    /**
     * @var integer
     *
     * @ORM\Column(name="idFkSupplier", type="bigint", nullable=true)
     */
    private $idfksupplier;

    /**
     * @var integer
     *
     * @ORM\Column(name="idContactSupplier", type="bigint", nullable=true)
     */
    private $idcontactsupplier;

    /**
     * @var string
     *
     * @ORM\Column(name="userAvatarPath", type="text", length=65535, nullable=true)
     */
    private $useravatarpath;

    /**
     * @var \Admin\Entity\Lang
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\Lang")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="langIdlang", referencedColumnName="idLang")
     * })
     */
    private $langidlang;

    /**
     * @var \Admin\Entity\Profile
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\Profile")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="profileid", referencedColumnName="idProfile")
     * })
     */
    private $profileid;



    /**
     * Get iduser
     *
     * @return integer
     */
    public function getIduser()
    {
        return $this->iduser;
    }

    /**
     * Set firstnameuser
     *
     * @param string $firstnameuser
     *
     * @return User
     */
    public function setFirstnameuser($firstnameuser)
    {
        $this->firstnameuser = $firstnameuser;

        return $this;
    }

    /**
     * Get firstnameuser
     *
     * @return string
     */
    public function getFirstnameuser()
    {
        return $this->firstnameuser;
    }

    /**
     * Set lastnameuser
     *
     * @param string $lastnameuser
     *
     * @return User
     */
    public function setLastnameuser($lastnameuser)
    {
        $this->lastnameuser = $lastnameuser;

        return $this;
    }

    /**
     * Get lastnameuser
     *
     * @return string
     */
    public function getLastnameuser()
    {
        return $this->lastnameuser;
    }

    /**
     * Set emailuser
     *
     * @param string $emailuser
     *
     * @return User
     */
    public function setEmailuser($emailuser)
    {
        $this->emailuser = $emailuser;

        return $this;
    }

    /**
     * Get emailuser
     *
     * @return string
     */
    public function getEmailuser()
    {
        return $this->emailuser;
    }

    /**
     * Set loginuser
     *
     * @param string $loginuser
     *
     * @return User
     */
    public function setLoginuser($loginuser)
    {
        $this->loginuser = $loginuser;

        return $this;
    }

    /**
     * Get loginuser
     *
     * @return string
     */
    public function getLoginuser()
    {
        return $this->loginuser;
    }

    /**
     * Set passworduser
     *
     * @param string $passworduser
     *
     * @return User
     */
    public function setPassworduser($passworduser)
    {
        $this->passworduser = $passworduser;

        return $this;
    }

    /**
     * Get passworduser
     *
     * @return string
     */
    public function getPassworduser()
    {
        return $this->passworduser;
    }

    /**
     * Set barcodeuser
     *
     * @param string $barcodeuser
     *
     * @return User
     */
    public function setBarcodeuser($barcodeuser)
    {
        $this->barcodeuser = $barcodeuser;

        return $this;
    }

    /**
     * Get barcodeuser
     *
     * @return string
     */
    public function getBarcodeuser()
    {
        return $this->barcodeuser;
    }

    /**
     * Set rankuser
     *
     * @param string $rankuser
     *
     * @return User
     */
    public function setRankuser($rankuser)
    {
        $this->rankuser = $rankuser;

        return $this;
    }

    /**
     * Get rankuser
     *
     * @return string
     */
    public function getRankuser()
    {
        return $this->rankuser;
    }

    /**
     * Set isactiveuser
     *
     * @param boolean $isactiveuser
     *
     * @return User
     */
    public function setIsactiveuser($isactiveuser)
    {
        $this->isactiveuser = $isactiveuser;

        return $this;
    }

    /**
     * Get isactiveuser
     *
     * @return boolean
     */
    public function getIsactiveuser()
    {
        return $this->isactiveuser;
    }

    /**
     * Set dateregisteruser
     *
     * @param string $dateregisteruser
     *
     * @return User
     */
    public function setDateregisteruser($dateregisteruser)
    {
        $this->dateregisteruser = $dateregisteruser;

        return $this;
    }

    /**
     * Get dateregisteruser
     *
     * @return string
     */
    public function getDateregisteruser()
    {
        return $this->dateregisteruser;
    }

    /**
     * Set datelastloginuser
     *
     * @param string $datelastloginuser
     *
     * @return User
     */
    public function setDatelastloginuser($datelastloginuser)
    {
        $this->datelastloginuser = $datelastloginuser;

        return $this;
    }

    /**
     * Get datelastloginuser
     *
     * @return string
     */
    public function getDatelastloginuser()
    {
        return $this->datelastloginuser;
    }

    /**
     * Set ipuser
     *
     * @param string $ipuser
     *
     * @return User
     */
    public function setIpuser($ipuser)
    {
        $this->ipuser = $ipuser;

        return $this;
    }

    /**
     * Get ipuser
     *
     * @return string
     */
    public function getIpuser()
    {
        return $this->ipuser;
    }

    /**
     * Set lastloginuser
     *
     * @param string $lastloginuser
     *
     * @return User
     */
    public function setLastloginuser($lastloginuser)
    {
        $this->lastloginuser = $lastloginuser;

        return $this;
    }

    /**
     * Get lastloginuser
     *
     * @return string
     */
    public function getLastloginuser()
    {
        return $this->lastloginuser;
    }

    /**
     * Set genderuser
     *
     * @param string $genderuser
     *
     * @return User
     */
    public function setGenderuser($genderuser)
    {
        $this->genderuser = $genderuser;

        return $this;
    }

    /**
     * Get genderuser
     *
     * @return string
     */
    public function getGenderuser()
    {
        return $this->genderuser;
    }

    /**
     * Set token
     *
     * @param string $token
     *
     * @return User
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
     * Set notecolor
     *
     * @param string $notecolor
     *
     * @return User
     */
    public function setNotecolor($notecolor)
    {
        $this->notecolor = $notecolor;

        return $this;
    }

    /**
     * Get notecolor
     *
     * @return string
     */
    public function getNotecolor()
    {
        return $this->notecolor;
    }

    /**
     * Set tokenbat
     *
     * @param string $tokenbat
     *
     * @return User
     */
    public function setTokenbat($tokenbat)
    {
        $this->tokenbat = $tokenbat;

        return $this;
    }

    /**
     * Get tokenbat
     *
     * @return string
     */
    public function getTokenbat()
    {
        return $this->tokenbat;
    }

    /**
     * Set tokenbatdate
     *
     * @param \DateTime $tokenbatdate
     *
     * @return User
     */
    public function setTokenbatdate($tokenbatdate)
    {
        $this->tokenbatdate = $tokenbatdate;

        return $this;
    }

    /**
     * Get tokenbatdate
     *
     * @return \DateTime
     */
    public function getTokenbatdate()
    {
        return $this->tokenbatdate;
    }

    /**
     * Set isfirstvisit
     *
     * @param boolean $isfirstvisit
     *
     * @return User
     */
    public function setIsfirstvisit($isfirstvisit)
    {
        $this->isfirstvisit = $isfirstvisit;

        return $this;
    }

    /**
     * Get isfirstvisit
     *
     * @return boolean
     */
    public function getIsfirstvisit()
    {
        return $this->isfirstvisit;
    }

    /**
     * Set representativecode
     *
     * @param integer $representativecode
     *
     * @return User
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
     * Set userdeviscode
     *
     * @param string $userdeviscode
     *
     * @return User
     */
    public function setUserdeviscode($userdeviscode)
    {
        $this->userdeviscode = $userdeviscode;

        return $this;
    }

    /**
     * Get userdeviscode
     *
     * @return string
     */
    public function getUserdeviscode()
    {
        return $this->userdeviscode;
    }

    /**
     * Set idcustomer
     *
     * @param integer $idcustomer
     *
     * @return User
     */
    public function setIdcustomer($idcustomer)
    {
        $this->idcustomer = $idcustomer;

        return $this;
    }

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
     * Set idcontactuser
     *
     * @param integer $idcontactuser
     *
     * @return User
     */
    public function setIdcontactuser($idcontactuser)
    {
        $this->idcontactuser = $idcontactuser;

        return $this;
    }

    /**
     * Get idcontactuser
     *
     * @return integer
     */
    public function getIdcontactuser()
    {
        return $this->idcontactuser;
    }

    /**
     * Set isautorisedtoaddpapers
     *
     * @param boolean $isautorisedtoaddpapers
     *
     * @return User
     */
    public function setIsautorisedtoaddpapers($isautorisedtoaddpapers)
    {
        $this->isautorisedtoaddpapers = $isautorisedtoaddpapers;

        return $this;
    }

    /**
     * Get isautorisedtoaddpapers
     *
     * @return boolean
     */
    public function getIsautorisedtoaddpapers()
    {
        return $this->isautorisedtoaddpapers;
    }

    /**
     * Set autoprintletterdevis
     *
     * @param boolean $autoprintletterdevis
     *
     * @return User
     */
    public function setAutoprintletterdevis($autoprintletterdevis)
    {
        $this->autoprintletterdevis = $autoprintletterdevis;

        return $this;
    }

    /**
     * Get autoprintletterdevis
     *
     * @return boolean
     */
    public function getAutoprintletterdevis()
    {
        return $this->autoprintletterdevis;
    }

    /**
     * Set isresponsable
     *
     * @param boolean $isresponsable
     *
     * @return User
     */
    public function setIsresponsable($isresponsable)
    {
        $this->isresponsable = $isresponsable;

        return $this;
    }

    /**
     * Get isresponsable
     *
     * @return boolean
     */
    public function getIsresponsable()
    {
        return $this->isresponsable;
    }

    /**
     * Set clientautorizedrfq
     *
     * @param boolean $clientautorizedrfq
     *
     * @return User
     */
    public function setClientautorizedrfq($clientautorizedrfq)
    {
        $this->clientautorizedrfq = $clientautorizedrfq;

        return $this;
    }

    /**
     * Get clientautorizedrfq
     *
     * @return boolean
     */
    public function getClientautorizedrfq()
    {
        return $this->clientautorizedrfq;
    }

    /**
     * Set idfksupplier
     *
     * @param integer $idfksupplier
     *
     * @return User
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
     * Set idcontactsupplier
     *
     * @param integer $idcontactsupplier
     *
     * @return User
     */
    public function setIdcontactsupplier($idcontactsupplier)
    {
        $this->idcontactsupplier = $idcontactsupplier;

        return $this;
    }

    /**
     * Get idcontactsupplier
     *
     * @return integer
     */
    public function getIdcontactsupplier()
    {
        return $this->idcontactsupplier;
    }

    /**
     * Set useravatarpath
     *
     * @param string $useravatarpath
     *
     * @return User
     */
    public function setUseravatarpath($useravatarpath)
    {
        $this->useravatarpath = $useravatarpath;

        return $this;
    }

    /**
     * Get useravatarpath
     *
     * @return string
     */
    public function getUseravatarpath()
    {
        return $this->useravatarpath;
    }

    /**
     * Set langidlang
     *
     * @param \Admin\Entity\Lang $langidlang
     *
     * @return User
     */
    public function setLangidlang(\Admin\Entity\Lang $langidlang = null)
    {
        $this->langidlang = $langidlang;

        return $this;
    }

    /**
     * Get langidlang
     *
     * @return \Admin\Entity\Lang
     */
    public function getLangidlang()
    {
        return $this->langidlang;
    }

    /**
     * Set profileid
     *
     * @param \Admin\Entity\Profile $profileid
     *
     * @return User
     */
    public function setProfileid(\Admin\Entity\Profile $profileid = null)
    {
        $this->profileid = $profileid;

        return $this;
    }

    /**
     * Get profileid
     *
     * @return \Admin\Entity\Profile
     */
    public function getProfileid()
    {
        return $this->profileid;
    }
}
