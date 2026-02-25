<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * PfAmalgame
 *
 * @ORM\Table(name="pf_amalgame")
 * @ORM\Entity
 */
class PfAmalgame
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
     * @ORM\Column(name="type_produit", type="string", length=255, nullable=true)
     */
    private $typeProduit;

    /**
     * @var integer
     *
     * @ORM\Column(name="nombre_feuilles", type="integer", nullable=true)
     */
    private $nombreFeuilles;

    /**
     * @var string
     *
     * @ORM\Column(name="nom_fichier", type="string", length=245, nullable=true)
     */
    private $nomFichier;

    /**
     * @var integer
     *
     * @ORM\Column(name="nombre_serie", type="integer", nullable=true)
     */
    private $nombreSerie;

    /**
     * @var string
     *
     * @ORM\Column(name="statut", type="string", nullable=true)
     */
    private $statut;

    /**
     * @var string
     *
     * @ORM\Column(name="nom_client", type="string", length=245, nullable=true)
     */
    private $nomClient;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="date_creation", type="datetime", nullable=true)
     */
    private $dateCreation;

    /**
     * @var integer
     *
     * @ORM\Column(name="quantite", type="integer", nullable=true)
     */
    private $quantite;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="date_delai_retent", type="datetime", nullable=true)
     */
    private $dateDelaiRetent;

    /**
     * @var integer
     *
     * @ORM\Column(name="compteur", type="integer", nullable=false)
     */
    private $compteur = '0';

    /**
     * @var integer
     *
     * @ORM\Column(name="qantite_base", type="integer", nullable=false)
     */
    private $qantiteBase = '0';

    /**
     * @var string
     *
     * @ORM\Column(name="identifiantProduit", type="string", length=255, nullable=true)
     */
    private $identifiantproduit;

    /**
     * @var boolean
     *
     * @ORM\Column(name="forcage", type="boolean", nullable=false)
     */
    private $forcage = '0';

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="dateforcage", type="datetime", nullable=true)
     */
    private $dateforcage;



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
     * Set typeProduit
     *
     * @param string $typeProduit
     *
     * @return PfAmalgame
     */
    public function setTypeProduit($typeProduit)
    {
        $this->typeProduit = $typeProduit;

        return $this;
    }

    /**
     * Get typeProduit
     *
     * @return string
     */
    public function getTypeProduit()
    {
        return $this->typeProduit;
    }

    /**
     * Set nombreFeuilles
     *
     * @param integer $nombreFeuilles
     *
     * @return PfAmalgame
     */
    public function setNombreFeuilles($nombreFeuilles)
    {
        $this->nombreFeuilles = $nombreFeuilles;

        return $this;
    }

    /**
     * Get nombreFeuilles
     *
     * @return integer
     */
    public function getNombreFeuilles()
    {
        return $this->nombreFeuilles;
    }

    /**
     * Set nomFichier
     *
     * @param string $nomFichier
     *
     * @return PfAmalgame
     */
    public function setNomFichier($nomFichier)
    {
        $this->nomFichier = $nomFichier;

        return $this;
    }

    /**
     * Get nomFichier
     *
     * @return string
     */
    public function getNomFichier()
    {
        return $this->nomFichier;
    }

    /**
     * Set nombreSerie
     *
     * @param integer $nombreSerie
     *
     * @return PfAmalgame
     */
    public function setNombreSerie($nombreSerie)
    {
        $this->nombreSerie = $nombreSerie;

        return $this;
    }

    /**
     * Get nombreSerie
     *
     * @return integer
     */
    public function getNombreSerie()
    {
        return $this->nombreSerie;
    }

    /**
     * Set statut
     *
     * @param string $statut
     *
     * @return PfAmalgame
     */
    public function setStatut($statut)
    {
        $this->statut = $statut;

        return $this;
    }

    /**
     * Get statut
     *
     * @return string
     */
    public function getStatut()
    {
        return $this->statut;
    }

    /**
     * Set nomClient
     *
     * @param string $nomClient
     *
     * @return PfAmalgame
     */
    public function setNomClient($nomClient)
    {
        $this->nomClient = $nomClient;

        return $this;
    }

    /**
     * Get nomClient
     *
     * @return string
     */
    public function getNomClient()
    {
        return $this->nomClient;
    }

    /**
     * Set dateCreation
     *
     * @param \DateTime $dateCreation
     *
     * @return PfAmalgame
     */
    public function setDateCreation($dateCreation)
    {
        $this->dateCreation = $dateCreation;

        return $this;
    }

    /**
     * Get dateCreation
     *
     * @return \DateTime
     */
    public function getDateCreation()
    {
        return $this->dateCreation;
    }

    /**
     * Set quantite
     *
     * @param integer $quantite
     *
     * @return PfAmalgame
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
     * Set dateDelaiRetent
     *
     * @param \DateTime $dateDelaiRetent
     *
     * @return PfAmalgame
     */
    public function setDateDelaiRetent($dateDelaiRetent)
    {
        $this->dateDelaiRetent = $dateDelaiRetent;

        return $this;
    }

    /**
     * Get dateDelaiRetent
     *
     * @return \DateTime
     */
    public function getDateDelaiRetent()
    {
        return $this->dateDelaiRetent;
    }

    /**
     * Set compteur
     *
     * @param integer $compteur
     *
     * @return PfAmalgame
     */
    public function setCompteur($compteur)
    {
        $this->compteur = $compteur;

        return $this;
    }

    /**
     * Get compteur
     *
     * @return integer
     */
    public function getCompteur()
    {
        return $this->compteur;
    }

    /**
     * Set qantiteBase
     *
     * @param integer $qantiteBase
     *
     * @return PfAmalgame
     */
    public function setQantiteBase($qantiteBase)
    {
        $this->qantiteBase = $qantiteBase;

        return $this;
    }

    /**
     * Get qantiteBase
     *
     * @return integer
     */
    public function getQantiteBase()
    {
        return $this->qantiteBase;
    }

    /**
     * Set identifiantproduit
     *
     * @param string $identifiantproduit
     *
     * @return PfAmalgame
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
     * Set forcage
     *
     * @param boolean $forcage
     *
     * @return PfAmalgame
     */
    public function setForcage($forcage)
    {
        $this->forcage = $forcage;

        return $this;
    }

    /**
     * Get forcage
     *
     * @return boolean
     */
    public function getForcage()
    {
        return $this->forcage;
    }

    /**
     * Set dateforcage
     *
     * @param \DateTime $dateforcage
     *
     * @return PfAmalgame
     */
    public function setDateforcage($dateforcage)
    {
        $this->dateforcage = $dateforcage;

        return $this;
    }

    /**
     * Get dateforcage
     *
     * @return \DateTime
     */
    public function getDateforcage()
    {
        return $this->dateforcage;
    }
}
