<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * PfCommandeUrgentM
 *
 * @ORM\Table(name="pf_commande_urgent_m")
 * @ORM\Entity
 */
class PfCommandeUrgentM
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
     * @var float
     *
     * @ORM\Column(name="commande", type="float", precision=10, scale=0, nullable=true)
     */
    private $commande;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="date_de_validation", type="datetime", nullable=true)
     */
    private $dateDeValidation;

    /**
     * @var string
     *
     * @ORM\Column(name="quantite", type="string", length=245, nullable=true)
     */
    private $quantite;

    /**
     * @var boolean
     *
     * @ORM\Column(name="urgence", type="boolean", nullable=false)
     */
    private $urgence = '0';

    /**
     * @var string
     *
     * @ORM\Column(name="prix_ht", type="string", length=245, nullable=true)
     */
    private $prixHt;

    /**
     * @var string
     *
     * @ORM\Column(name="profil", type="string", length=245, nullable=true)
     */
    private $profil;

    /**
     * @var string
     *
     * @ORM\Column(name="produit", type="string", length=245, nullable=true)
     */
    private $produit;

    /**
     * @var float
     *
     * @ORM\Column(name="job", type="float", precision=10, scale=0, nullable=true)
     */
    private $job;

    /**
     * @var string
     *
     * @ORM\Column(name="client", type="string", length=245, nullable=true)
     */
    private $client;

    /**
     * @var string
     *
     * @ORM\Column(name="imprime", type="string", length=245, nullable=false)
     */
    private $imprime = 'non';

    /**
     * @var string
     *
     * @ORM\Column(name="titreproduit", type="string", length=255, nullable=true)
     */
    private $titreproduit;

    /**
     * @var string
     *
     * @ORM\Column(name="refproduit", type="string", length=255, nullable=true)
     */
    private $refproduit;

    /**
     * @var string
     *
     * @ORM\Column(name="prenom", type="string", length=255, nullable=true)
     */
    private $prenom;

    /**
     * @var string
     *
     * @ORM\Column(name="nom", type="string", length=255, nullable=true)
     */
    private $nom;

    /**
     * @var string
     *
     * @ORM\Column(name="raisonsociale", type="string", length=255, nullable=true)
     */
    private $raisonsociale;

    /**
     * @var string
     *
     * @ORM\Column(name="poids", type="string", length=255, nullable=true)
     */
    private $poids;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="dateimporter", type="datetime", nullable=true)
     */
    private $dateimporter;

    /**
     * @var string
     *
     * @ORM\Column(name="idjobpf", type="string", length=255, nullable=true)
     */
    private $idjobpf;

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
     * Set commande
     *
     * @param float $commande
     *
     * @return PfCommandeUrgentM
     */
    public function setCommande($commande)
    {
        $this->commande = $commande;

        return $this;
    }

    /**
     * Get commande
     *
     * @return float
     */
    public function getCommande()
    {
        return $this->commande;
    }

    /**
     * Set dateDeValidation
     *
     * @param \DateTime $dateDeValidation
     *
     * @return PfCommandeUrgentM
     */
    public function setDateDeValidation($dateDeValidation)
    {
        $this->dateDeValidation = $dateDeValidation;

        return $this;
    }

    /**
     * Get dateDeValidation
     *
     * @return \DateTime
     */
    public function getDateDeValidation()
    {
        return $this->dateDeValidation;
    }

    /**
     * Set quantite
     *
     * @param string $quantite
     *
     * @return PfCommandeUrgentM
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
     * Set urgence
     *
     * @param boolean $urgence
     *
     * @return PfCommandeUrgentM
     */
    public function setUrgence($urgence)
    {
        $this->urgence = $urgence;

        return $this;
    }

    /**
     * Get urgence
     *
     * @return boolean
     */
    public function getUrgence()
    {
        return $this->urgence;
    }

    /**
     * Set prixHt
     *
     * @param string $prixHt
     *
     * @return PfCommandeUrgentM
     */
    public function setPrixHt($prixHt)
    {
        $this->prixHt = $prixHt;

        return $this;
    }

    /**
     * Get prixHt
     *
     * @return string
     */
    public function getPrixHt()
    {
        return $this->prixHt;
    }

    /**
     * Set profil
     *
     * @param string $profil
     *
     * @return PfCommandeUrgentM
     */
    public function setProfil($profil)
    {
        $this->profil = $profil;

        return $this;
    }

    /**
     * Get profil
     *
     * @return string
     */
    public function getProfil()
    {
        return $this->profil;
    }

    /**
     * Set produit
     *
     * @param string $produit
     *
     * @return PfCommandeUrgentM
     */
    public function setProduit($produit)
    {
        $this->produit = $produit;

        return $this;
    }

    /**
     * Get produit
     *
     * @return string
     */
    public function getProduit()
    {
        return $this->produit;
    }

    /**
     * Set job
     *
     * @param float $job
     *
     * @return PfCommandeUrgentM
     */
    public function setJob($job)
    {
        $this->job = $job;

        return $this;
    }

    /**
     * Get job
     *
     * @return float
     */
    public function getJob()
    {
        return $this->job;
    }

    /**
     * Set client
     *
     * @param string $client
     *
     * @return PfCommandeUrgentM
     */
    public function setClient($client)
    {
        $this->client = $client;

        return $this;
    }

    /**
     * Get client
     *
     * @return string
     */
    public function getClient()
    {
        return $this->client;
    }

    /**
     * Set imprime
     *
     * @param string $imprime
     *
     * @return PfCommandeUrgentM
     */
    public function setImprime($imprime)
    {
        $this->imprime = $imprime;

        return $this;
    }

    /**
     * Get imprime
     *
     * @return string
     */
    public function getImprime()
    {
        return $this->imprime;
    }

    /**
     * Set titreproduit
     *
     * @param string $titreproduit
     *
     * @return PfCommandeUrgentM
     */
    public function setTitreproduit($titreproduit)
    {
        $this->titreproduit = $titreproduit;

        return $this;
    }

    /**
     * Get titreproduit
     *
     * @return string
     */
    public function getTitreproduit()
    {
        return $this->titreproduit;
    }

    /**
     * Set refproduit
     *
     * @param string $refproduit
     *
     * @return PfCommandeUrgentM
     */
    public function setRefproduit($refproduit)
    {
        $this->refproduit = $refproduit;

        return $this;
    }

    /**
     * Get refproduit
     *
     * @return string
     */
    public function getRefproduit()
    {
        return $this->refproduit;
    }

    /**
     * Set prenom
     *
     * @param string $prenom
     *
     * @return PfCommandeUrgentM
     */
    public function setPrenom($prenom)
    {
        $this->prenom = $prenom;

        return $this;
    }

    /**
     * Get prenom
     *
     * @return string
     */
    public function getPrenom()
    {
        return $this->prenom;
    }

    /**
     * Set nom
     *
     * @param string $nom
     *
     * @return PfCommandeUrgentM
     */
    public function setNom($nom)
    {
        $this->nom = $nom;

        return $this;
    }

    /**
     * Get nom
     *
     * @return string
     */
    public function getNom()
    {
        return $this->nom;
    }

    /**
     * Set raisonsociale
     *
     * @param string $raisonsociale
     *
     * @return PfCommandeUrgentM
     */
    public function setRaisonsociale($raisonsociale)
    {
        $this->raisonsociale = $raisonsociale;

        return $this;
    }

    /**
     * Get raisonsociale
     *
     * @return string
     */
    public function getRaisonsociale()
    {
        return $this->raisonsociale;
    }

    /**
     * Set poids
     *
     * @param string $poids
     *
     * @return PfCommandeUrgentM
     */
    public function setPoids($poids)
    {
        $this->poids = $poids;

        return $this;
    }

    /**
     * Get poids
     *
     * @return string
     */
    public function getPoids()
    {
        return $this->poids;
    }

    /**
     * Set dateimporter
     *
     * @param \DateTime $dateimporter
     *
     * @return PfCommandeUrgentM
     */
    public function setDateimporter($dateimporter)
    {
        $this->dateimporter = $dateimporter;

        return $this;
    }

    /**
     * Get dateimporter
     *
     * @return \DateTime
     */
    public function getDateimporter()
    {
        return $this->dateimporter;
    }

    /**
     * Set idjobpf
     *
     * @param string $idjobpf
     *
     * @return PfCommandeUrgentM
     */
    public function setIdjobpf($idjobpf)
    {
        $this->idjobpf = $idjobpf;

        return $this;
    }

    /**
     * Get idjobpf
     *
     * @return string
     */
    public function getIdjobpf()
    {
        return $this->idjobpf;
    }

    /**
     * Set dateforcage
     *
     * @param \DateTime $dateforcage
     *
     * @return PfCommandeUrgentM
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
