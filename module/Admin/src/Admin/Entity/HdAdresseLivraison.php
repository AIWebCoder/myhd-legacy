<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * HdAdresseLivraison
 *
 * @ORM\Table(name="hd_adresse_livraison")
 * @ORM\Entity
 */
class HdAdresseLivraison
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
     * @var string
     *
     * @ORM\Column(name="libelle", type="string", length=255, nullable=true)
     */
    private $libelle;

    /**
     * @var string
     *
     * @ORM\Column(name="codeClient", type="string", length=255, nullable=true)
     */
    private $codeclient;

    /**
     * @var string
     *
     * @ORM\Column(name="nomClient", type="string", length=255, nullable=true)
     */
    private $nomclient;

    /**
     * @var string
     *
     * @ORM\Column(name="tvaIntraClient", type="string", length=255, nullable=true)
     */
    private $tvaintraclient;

    /**
     * @var string
     *
     * @ORM\Column(name="nomContact", type="string", length=255, nullable=true)
     */
    private $nomcontact;

    /**
     * @var string
     *
     * @ORM\Column(name="prenomContact", type="string", length=255, nullable=true)
     */
    private $prenomcontact;

    /**
     * @var string
     *
     * @ORM\Column(name="email", type="string", length=255, nullable=true)
     */
    private $email;

    /**
     * @var string
     *
     * @ORM\Column(name="adresse1", type="string", length=255, nullable=true)
     */
    private $adresse1;

    /**
     * @var string
     *
     * @ORM\Column(name="adresse2", type="string", length=255, nullable=true)
     */
    private $adresse2;

    /**
     * @var string
     *
     * @ORM\Column(name="adresse3", type="string", length=255, nullable=true)
     */
    private $adresse3;

    /**
     * @var string
     *
     * @ORM\Column(name="adresse4", type="string", length=255, nullable=true)
     */
    private $adresse4;

    /**
     * @var string
     *
     * @ORM\Column(name="code_postal", type="string", length=15, nullable=false)
     */
    private $codePostal;

    /**
     * @var string
     *
     * @ORM\Column(name="telephone", type="string", length=45, nullable=true)
     */
    private $telephone;

    /**
     * @var string
     *
     * @ORM\Column(name="fax", type="string", length=45, nullable=true)
     */
    private $fax;

    /**
     * @var string
     *
     * @ORM\Column(name="ville", type="string", length=45, nullable=true)
     */
    private $ville;

    /**
     * @var string
     *
     * @ORM\Column(name="pays", type="string", length=45, nullable=true)
     */
    private $pays;

    /**
     * @var integer
     *
     * @ORM\Column(name="id_costomer", type="integer", nullable=false)
     */
    private $idCostomer;

    /**
     * @var boolean
     *
     * @ORM\Column(name="is_default", type="boolean", nullable=true)
     */
    private $isDefault;

    /**
     * @var boolean
     *
     * @ORM\Column(name="is_adresse_facture", type="boolean", nullable=false)
     */
    private $isAdresseFacture = '0';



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
     * Set libelle
     *
     * @param string $libelle
     *
     * @return HdAdresseLivraison
     */
    public function setLibelle($libelle)
    {
        $this->libelle = $libelle;

        return $this;
    }

    /**
     * Get libelle
     *
     * @return string
     */
    public function getLibelle()
    {
        return $this->libelle;
    }

    /**
     * Set codeclient
     *
     * @param string $codeclient
     *
     * @return HdAdresseLivraison
     */
    public function setCodeclient($codeclient)
    {
        $this->codeclient = $codeclient;

        return $this;
    }

    /**
     * Get codeclient
     *
     * @return string
     */
    public function getCodeclient()
    {
        return $this->codeclient;
    }

    /**
     * Set nomclient
     *
     * @param string $nomclient
     *
     * @return HdAdresseLivraison
     */
    public function setNomclient($nomclient)
    {
        $this->nomclient = $nomclient;

        return $this;
    }

    /**
     * Get nomclient
     *
     * @return string
     */
    public function getNomclient()
    {
        return $this->nomclient;
    }

    /**
     * Set tvaintraclient
     *
     * @param string $tvaintraclient
     *
     * @return HdAdresseLivraison
     */
    public function setTvaintraclient($tvaintraclient)
    {
        $this->tvaintraclient = $tvaintraclient;

        return $this;
    }

    /**
     * Get tvaintraclient
     *
     * @return string
     */
    public function getTvaintraclient()
    {
        return $this->tvaintraclient;
    }

    /**
     * Set nomcontact
     *
     * @param string $nomcontact
     *
     * @return HdAdresseLivraison
     */
    public function setNomcontact($nomcontact)
    {
        $this->nomcontact = $nomcontact;

        return $this;
    }

    /**
     * Get nomcontact
     *
     * @return string
     */
    public function getNomcontact()
    {
        return $this->nomcontact;
    }

    /**
     * Set prenomcontact
     *
     * @param string $prenomcontact
     *
     * @return HdAdresseLivraison
     */
    public function setPrenomcontact($prenomcontact)
    {
        $this->prenomcontact = $prenomcontact;

        return $this;
    }

    /**
     * Get prenomcontact
     *
     * @return string
     */
    public function getPrenomcontact()
    {
        return $this->prenomcontact;
    }

    /**
     * Set email
     *
     * @param string $email
     *
     * @return HdAdresseLivraison
     */
    public function setEmail($email)
    {
        $this->email = $email;

        return $this;
    }

    /**
     * Get email
     *
     * @return string
     */
    public function getEmail()
    {
        return $this->email;
    }

    /**
     * Set adresse1
     *
     * @param string $adresse1
     *
     * @return HdAdresseLivraison
     */
    public function setAdresse1($adresse1)
    {
        $this->adresse1 = $adresse1;

        return $this;
    }

    /**
     * Get adresse1
     *
     * @return string
     */
    public function getAdresse1()
    {
        return $this->adresse1;
    }

    /**
     * Set adresse2
     *
     * @param string $adresse2
     *
     * @return HdAdresseLivraison
     */
    public function setAdresse2($adresse2)
    {
        $this->adresse2 = $adresse2;

        return $this;
    }

    /**
     * Get adresse2
     *
     * @return string
     */
    public function getAdresse2()
    {
        return $this->adresse2;
    }

    /**
     * Set adresse3
     *
     * @param string $adresse3
     *
     * @return HdAdresseLivraison
     */
    public function setAdresse3($adresse3)
    {
        $this->adresse3 = $adresse3;

        return $this;
    }

    /**
     * Get adresse3
     *
     * @return string
     */
    public function getAdresse3()
    {
        return $this->adresse3;
    }

    /**
     * Set adresse4
     *
     * @param string $adresse4
     *
     * @return HdAdresseLivraison
     */
    public function setAdresse4($adresse4)
    {
        $this->adresse4 = $adresse4;

        return $this;
    }

    /**
     * Get adresse4
     *
     * @return string
     */
    public function getAdresse4()
    {
        return $this->adresse4;
    }

    /**
     * Set codePostal
     *
     * @param string $codePostal
     *
     * @return HdAdresseLivraison
     */
    public function setCodePostal($codePostal)
    {
        $this->codePostal = $codePostal;

        return $this;
    }

    /**
     * Get codePostal
     *
     * @return string
     */
    public function getCodePostal()
    {
        return $this->codePostal;
    }

    /**
     * Set telephone
     *
     * @param string $telephone
     *
     * @return HdAdresseLivraison
     */
    public function setTelephone($telephone)
    {
        $this->telephone = $telephone;

        return $this;
    }

    /**
     * Get telephone
     *
     * @return string
     */
    public function getTelephone()
    {
        return $this->telephone;
    }

    /**
     * Set fax
     *
     * @param string $fax
     *
     * @return HdAdresseLivraison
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
     * Set ville
     *
     * @param string $ville
     *
     * @return HdAdresseLivraison
     */
    public function setVille($ville)
    {
        $this->ville = $ville;

        return $this;
    }

    /**
     * Get ville
     *
     * @return string
     */
    public function getVille()
    {
        return $this->ville;
    }

    /**
     * Set pays
     *
     * @param string $pays
     *
     * @return HdAdresseLivraison
     */
    public function setPays($pays)
    {
        $this->pays = $pays;

        return $this;
    }

    /**
     * Get pays
     *
     * @return string
     */
    public function getPays()
    {
        return $this->pays;
    }

    /**
     * Set idCostomer
     *
     * @param integer $idCostomer
     *
     * @return HdAdresseLivraison
     */
    public function setIdCostomer($idCostomer)
    {
        $this->idCostomer = $idCostomer;

        return $this;
    }

    /**
     * Get idCostomer
     *
     * @return integer
     */
    public function getIdCostomer()
    {
        return $this->idCostomer;
    }

    /**
     * Set isDefault
     *
     * @param boolean $isDefault
     *
     * @return HdAdresseLivraison
     */
    public function setIsDefault($isDefault)
    {
        $this->isDefault = $isDefault;

        return $this;
    }

    /**
     * Get isDefault
     *
     * @return boolean
     */
    public function getIsDefault()
    {
        return $this->isDefault;
    }

    /**
     * Set isAdresseFacture
     *
     * @param boolean $isAdresseFacture
     *
     * @return HdAdresseLivraison
     */
    public function setIsAdresseFacture($isAdresseFacture)
    {
        $this->isAdresseFacture = $isAdresseFacture;

        return $this;
    }

    /**
     * Get isAdresseFacture
     *
     * @return boolean
     */
    public function getIsAdresseFacture()
    {
        return $this->isAdresseFacture;
    }
}
