<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * HdAppHistory
 *
 * @ORM\Table(name="hd_app_history")
 * @ORM\Entity
 */
class HdAppHistory
{
    /**
     * @var integer
     *
     * @ORM\Column(name="id", type="integer", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $id;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="creationDate", type="datetime", nullable=false)
     */
    private $creationdate;

    /**
     * @var string
     *
     * @ORM\Column(name="appName", type="string", length=255, nullable=true)
     */
    private $appname;

    /**
     * @var string
     *
     * @ORM\Column(name="ipAdress", type="string", length=255, nullable=true)
     */
    private $ipadress;

    /**
     * @var string
     *
     * @ORM\Column(name="userSociety", type="string", length=255, nullable=true)
     */
    private $usersociety;

    /**
     * @var string
     *
     * @ORM\Column(name="firstnameUser", type="string", length=255, nullable=true)
     */
    private $firstnameuser;

    /**
     * @var string
     *
     * @ORM\Column(name="lastnameUser", type="string", length=255, nullable=true)
     */
    private $lastnameuser;

    /**
     * @var string
     *
     * @ORM\Column(name="phoneUser", type="string", length=255, nullable=true)
     */
    private $phoneuser;

    /**
     * @var string
     *
     * @ORM\Column(name="mailTo", type="string", length=255, nullable=true)
     */
    private $mailto;

    /**
     * @var string
     *
     * @ORM\Column(name="mailSubject", type="text", length=65535, nullable=true)
     */
    private $mailsubject;

    /**
     * @var string
     *
     * @ORM\Column(name="mailBody", type="text", length=65535, nullable=true)
     */
    private $mailbody;

    /**
     * @var string
     *
     * @ORM\Column(name="format", type="string", length=255, nullable=true)
     */
    private $format;

    /**
     * @var string
     *
     * @ORM\Column(name="unite", type="string", length=45, nullable=true)
     */
    private $unite;

    /**
     * @var string
     *
     * @ORM\Column(name="largeur", type="string", length=45, nullable=true)
     */
    private $largeur;

    /**
     * @var string
     *
     * @ORM\Column(name="longeur", type="string", length=45, nullable=true)
     */
    private $longeur;

    /**
     * @var string
     *
     * @ORM\Column(name="quantite", type="string", length=45, nullable=true)
     */
    private $quantite;

    /**
     * @var string
     *
     * @ORM\Column(name="gInterieur", type="string", length=45, nullable=true)
     */
    private $ginterieur;

    /**
     * @var integer
     *
     * @ORM\Column(name="gExterieur", type="integer", nullable=true)
     */
    private $gexterieur;

    /**
     * @var string
     *
     * @ORM\Column(name="couverture", type="string", length=45, nullable=true)
     */
    private $couverture;

    /**
     * @var string
     *
     * @ORM\Column(name="nbrPages", type="string", length=45, nullable=true)
     */
    private $nbrpages;

    /**
     * @var string
     *
     * @ORM\Column(name="poidUnite", type="string", length=45, nullable=true)
     */
    private $poidunite;

    /**
     * @var string
     *
     * @ORM\Column(name="poidQuantite", type="string", length=45, nullable=true)
     */
    private $poidquantite;

    /**
     * @var integer
     *
     * @ORM\Column(name="idContact", type="bigint", nullable=true)
     */
    private $idcontact;

    /**
     * @var integer
     *
     * @ORM\Column(name="idClient", type="bigint", nullable=true)
     */
    private $idclient;

    /**
     * @var integer
     *
     * @ORM\Column(name="isSatisfaction", type="integer", nullable=false)
     */
    private $issatisfaction = '0';

    /**
     * @var boolean
     *
     * @ORM\Column(name="isSendMail", type="boolean", nullable=false)
     */
    private $issendmail = '0';

    /**
     * @var integer
     *
     * @ORM\Column(name="idTache", type="bigint", nullable=true)
     */
    private $idtache;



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
     * Set creationdate
     *
     * @param \DateTime $creationdate
     *
     * @return HdAppHistory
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
     * Set appname
     *
     * @param string $appname
     *
     * @return HdAppHistory
     */
    public function setAppname($appname)
    {
        $this->appname = $appname;

        return $this;
    }

    /**
     * Get appname
     *
     * @return string
     */
    public function getAppname()
    {
        return $this->appname;
    }

    /**
     * Set ipadress
     *
     * @param string $ipadress
     *
     * @return HdAppHistory
     */
    public function setIpadress($ipadress)
    {
        $this->ipadress = $ipadress;

        return $this;
    }

    /**
     * Get ipadress
     *
     * @return string
     */
    public function getIpadress()
    {
        return $this->ipadress;
    }

    /**
     * Set usersociety
     *
     * @param string $usersociety
     *
     * @return HdAppHistory
     */
    public function setUsersociety($usersociety)
    {
        $this->usersociety = $usersociety;

        return $this;
    }

    /**
     * Get usersociety
     *
     * @return string
     */
    public function getUsersociety()
    {
        return $this->usersociety;
    }

    /**
     * Set firstnameuser
     *
     * @param string $firstnameuser
     *
     * @return HdAppHistory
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
     * @return HdAppHistory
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
     * Set phoneuser
     *
     * @param string $phoneuser
     *
     * @return HdAppHistory
     */
    public function setPhoneuser($phoneuser)
    {
        $this->phoneuser = $phoneuser;

        return $this;
    }

    /**
     * Get phoneuser
     *
     * @return string
     */
    public function getPhoneuser()
    {
        return $this->phoneuser;
    }

    /**
     * Set mailto
     *
     * @param string $mailto
     *
     * @return HdAppHistory
     */
    public function setMailto($mailto)
    {
        $this->mailto = $mailto;

        return $this;
    }

    /**
     * Get mailto
     *
     * @return string
     */
    public function getMailto()
    {
        return $this->mailto;
    }

    /**
     * Set mailsubject
     *
     * @param string $mailsubject
     *
     * @return HdAppHistory
     */
    public function setMailsubject($mailsubject)
    {
        $this->mailsubject = $mailsubject;

        return $this;
    }

    /**
     * Get mailsubject
     *
     * @return string
     */
    public function getMailsubject()
    {
        return $this->mailsubject;
    }

    /**
     * Set mailbody
     *
     * @param string $mailbody
     *
     * @return HdAppHistory
     */
    public function setMailbody($mailbody)
    {
        $this->mailbody = $mailbody;

        return $this;
    }

    /**
     * Get mailbody
     *
     * @return string
     */
    public function getMailbody()
    {
        return $this->mailbody;
    }

    /**
     * Set format
     *
     * @param string $format
     *
     * @return HdAppHistory
     */
    public function setFormat($format)
    {
        $this->format = $format;

        return $this;
    }

    /**
     * Get format
     *
     * @return string
     */
    public function getFormat()
    {
        return $this->format;
    }

    /**
     * Set unite
     *
     * @param string $unite
     *
     * @return HdAppHistory
     */
    public function setUnite($unite)
    {
        $this->unite = $unite;

        return $this;
    }

    /**
     * Get unite
     *
     * @return string
     */
    public function getUnite()
    {
        return $this->unite;
    }

    /**
     * Set largeur
     *
     * @param string $largeur
     *
     * @return HdAppHistory
     */
    public function setLargeur($largeur)
    {
        $this->largeur = $largeur;

        return $this;
    }

    /**
     * Get largeur
     *
     * @return string
     */
    public function getLargeur()
    {
        return $this->largeur;
    }

    /**
     * Set longeur
     *
     * @param string $longeur
     *
     * @return HdAppHistory
     */
    public function setLongeur($longeur)
    {
        $this->longeur = $longeur;

        return $this;
    }

    /**
     * Get longeur
     *
     * @return string
     */
    public function getLongeur()
    {
        return $this->longeur;
    }

    /**
     * Set quantite
     *
     * @param string $quantite
     *
     * @return HdAppHistory
     */
    public function setQuantite($quantite)
    {
        $this->quantite = $quantite;

        return $this;
    }

    /**
     * Get quantite
     *
     * @return string
     */
    public function getQuantite()
    {
        return $this->quantite;
    }

    /**
     * Set ginterieur
     *
     * @param string $ginterieur
     *
     * @return HdAppHistory
     */
    public function setGinterieur($ginterieur)
    {
        $this->ginterieur = $ginterieur;

        return $this;
    }

    /**
     * Get ginterieur
     *
     * @return string
     */
    public function getGinterieur()
    {
        return $this->ginterieur;
    }

    /**
     * Set gexterieur
     *
     * @param integer $gexterieur
     *
     * @return HdAppHistory
     */
    public function setGexterieur($gexterieur)
    {
        $this->gexterieur = $gexterieur;

        return $this;
    }

    /**
     * Get gexterieur
     *
     * @return integer
     */
    public function getGexterieur()
    {
        return $this->gexterieur;
    }

    /**
     * Set couverture
     *
     * @param string $couverture
     *
     * @return HdAppHistory
     */
    public function setCouverture($couverture)
    {
        $this->couverture = $couverture;

        return $this;
    }

    /**
     * Get couverture
     *
     * @return string
     */
    public function getCouverture()
    {
        return $this->couverture;
    }

    /**
     * Set nbrpages
     *
     * @param string $nbrpages
     *
     * @return HdAppHistory
     */
    public function setNbrpages($nbrpages)
    {
        $this->nbrpages = $nbrpages;

        return $this;
    }

    /**
     * Get nbrpages
     *
     * @return string
     */
    public function getNbrpages()
    {
        return $this->nbrpages;
    }

    /**
     * Set poidunite
     *
     * @param string $poidunite
     *
     * @return HdAppHistory
     */
    public function setPoidunite($poidunite)
    {
        $this->poidunite = $poidunite;

        return $this;
    }

    /**
     * Get poidunite
     *
     * @return string
     */
    public function getPoidunite()
    {
        return $this->poidunite;
    }

    /**
     * Set poidquantite
     *
     * @param string $poidquantite
     *
     * @return HdAppHistory
     */
    public function setPoidquantite($poidquantite)
    {
        $this->poidquantite = $poidquantite;

        return $this;
    }

    /**
     * Get poidquantite
     *
     * @return string
     */
    public function getPoidquantite()
    {
        return $this->poidquantite;
    }

    /**
     * Set idcontact
     *
     * @param integer $idcontact
     *
     * @return HdAppHistory
     */
    public function setIdcontact($idcontact)
    {
        $this->idcontact = $idcontact;

        return $this;
    }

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
     * Set idclient
     *
     * @param integer $idclient
     *
     * @return HdAppHistory
     */
    public function setIdclient($idclient)
    {
        $this->idclient = $idclient;

        return $this;
    }

    /**
     * Get idclient
     *
     * @return integer
     */
    public function getIdclient()
    {
        return $this->idclient;
    }

    /**
     * Set issatisfaction
     *
     * @param integer $issatisfaction
     *
     * @return HdAppHistory
     */
    public function setIssatisfaction($issatisfaction)
    {
        $this->issatisfaction = $issatisfaction;

        return $this;
    }

    /**
     * Get issatisfaction
     *
     * @return integer
     */
    public function getIssatisfaction()
    {
        return $this->issatisfaction;
    }

    /**
     * Set issendmail
     *
     * @param boolean $issendmail
     *
     * @return HdAppHistory
     */
    public function setIssendmail($issendmail)
    {
        $this->issendmail = $issendmail;

        return $this;
    }

    /**
     * Get issendmail
     *
     * @return boolean
     */
    public function getIssendmail()
    {
        return $this->issendmail;
    }

    /**
     * Set idtache
     *
     * @param integer $idtache
     *
     * @return HdAppHistory
     */
    public function setIdtache($idtache)
    {
        $this->idtache = $idtache;

        return $this;
    }

    /**
     * Get idtache
     *
     * @return integer
     */
    public function getIdtache()
    {
        return $this->idtache;
    }
}
