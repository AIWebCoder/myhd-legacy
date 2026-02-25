<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * EasiAddressCommande
 *
 * @ORM\Table(name="easi_address_commande", indexes={@ORM\Index(name="idFkCommande", columns={"idFkCommande"})})
 * @ORM\Entity
 */
class EasiAddressCommande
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
     * @ORM\Column(name="ordre", type="integer", nullable=true)
     */
    private $ordre;

    /**
     * @var string
     *
     * @ORM\Column(name="libelle", type="text", length=65535, nullable=true)
     */
    private $libelle;

    /**
     * @var integer
     *
     * @ORM\Column(name="quantite", type="integer", nullable=true)
     */
    private $quantite;

    /**
     * @var string
     *
     * @ORM\Column(name="adresse1", type="text", length=65535, nullable=false)
     */
    private $adresse1;

    /**
     * @var string
     *
     * @ORM\Column(name="adresse2", type="text", length=65535, nullable=true)
     */
    private $adresse2;

    /**
     * @var string
     *
     * @ORM\Column(name="adresse3", type="text", length=65535, nullable=true)
     */
    private $adresse3;

    /**
     * @var string
     *
     * @ORM\Column(name="adresse4", type="text", length=65535, nullable=true)
     */
    private $adresse4;

    /**
     * @var string
     *
     * @ORM\Column(name="code_postal", type="string", length=15, nullable=true)
     */
    private $codePostal;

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
     * @var boolean
     *
     * @ORM\Column(name="is_adresse_facture", type="boolean", nullable=false)
     */
    private $isAdresseFacture = '0';

    /**
     * @var \Admin\Entity\EasiCommande
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\EasiCommande")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idFkCommande", referencedColumnName="id")
     * })
     */
    private $idfkcommande;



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
     * @return EasiAddressCommande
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
     * Set libelle
     *
     * @param string $libelle
     *
     * @return EasiAddressCommande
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
     * Set quantite
     *
     * @param integer $quantite
     *
     * @return EasiAddressCommande
     */
    public function setQuantite($quantite)
    {
        $this->quantite = $quantite;

        return $this;
    }

    /**
     * Get quantite
     *
     * @return integer
     */
    public function getQuantite()
    {
        return $this->quantite;
    }

    /**
     * Set adresse1
     *
     * @param string $adresse1
     *
     * @return EasiAddressCommande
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
     * @return EasiAddressCommande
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
     * @return EasiAddressCommande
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
     * @return EasiAddressCommande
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
     * @return EasiAddressCommande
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
     * Set ville
     *
     * @param string $ville
     *
     * @return EasiAddressCommande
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
     * @return EasiAddressCommande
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
     * Set isAdresseFacture
     *
     * @param boolean $isAdresseFacture
     *
     * @return EasiAddressCommande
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

    /**
     * Set idfkcommande
     *
     * @param \Admin\Entity\EasiCommande $idfkcommande
     *
     * @return EasiAddressCommande
     */
    public function setIdfkcommande(\Admin\Entity\EasiCommande $idfkcommande = null)
    {
        $this->idfkcommande = $idfkcommande;

        return $this;
    }

    /**
     * Get idfkcommande
     *
     * @return \Admin\Entity\EasiCommande
     */
    public function getIdfkcommande()
    {
        return $this->idfkcommande;
    }
}
