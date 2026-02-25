<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * PfEtiquettes
 *
 * @ORM\Table(name="pf_etiquettes")
 * @ORM\Entity
 */
class PfEtiquettes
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
     * @ORM\Column(name="num_commande", type="string", length=254, nullable=true)
     */
    private $numCommande;

    /**
     * @var string
     *
     * @ORM\Column(name="num_job", type="string", length=254, nullable=true)
     */
    private $numJob;

    /**
     * @var string
     *
     * @ORM\Column(name="num_contrat", type="string", length=254, nullable=true)
     */
    private $numContrat;

    /**
     * @var string
     *
     * @ORM\Column(name="raison_sociale", type="string", length=254, nullable=true)
     */
    private $raisonSociale;

    /**
     * @var string
     *
     * @ORM\Column(name="type_contrat", type="string", length=254, nullable=true)
     */
    private $typeContrat;

    /**
     * @var string
     *
     * @ORM\Column(name="poids", type="string", length=254, nullable=true)
     */
    private $poids;

    /**
     * @var string
     *
     * @ORM\Column(name="nb_exemple", type="string", length=254, nullable=true)
     */
    private $nbExemple;

    /**
     * @var integer
     *
     * @ORM\Column(name="orderetq", type="integer", nullable=true)
     */
    private $orderetq;

    /**
     * @var string
     *
     * @ORM\Column(name="message_compagne", type="string", length=255, nullable=true)
     */
    private $messageCompagne;

    /**
     * @var string
     *
     * @ORM\Column(name="quantite", type="string", length=255, nullable=true)
     */
    private $quantite;

    /**
     * @var string
     *
     * @ORM\Column(name="quantiteex", type="string", length=255, nullable=true)
     */
    private $quantiteex;

    /**
     * @var string
     *
     * @ORM\Column(name="etiq_exp", type="string", length=255, nullable=false)
     */
    private $etiqExp = '0';

    /**
     * @var boolean
     *
     * @ORM\Column(name="etiq_imp", type="boolean", nullable=false)
     */
    private $etiqImp = '0';

    /**
     * @var string
     *
     * @ORM\Column(name="id_amalgame", type="string", length=255, nullable=true)
     */
    private $idAmalgame;

    /**
     * @var string
     *
     * @ORM\Column(name="produit", type="string", length=255, nullable=true)
     */
    private $produit;

    /**
     * @var string
     *
     * @ORM\Column(name="flux", type="string", length=255, nullable=true)
     */
    private $flux;

    /**
     * @var string
     *
     * @ORM\Column(name="format", type="string", length=255, nullable=true)
     */
    private $format;

    /**
     * @var string
     *
     * @ORM\Column(name="profil", type="string", length=255, nullable=true)
     */
    private $profil;

    /**
     * @var string
     *
     * @ORM\Column(name="nb_exemple_total", type="string", length=255, nullable=true)
     */
    private $nbExempleTotal;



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
     * Set numCommande
     *
     * @param string $numCommande
     *
     * @return PfEtiquettes
     */
    public function setNumCommande($numCommande)
    {
        $this->numCommande = $numCommande;

        return $this;
    }

    /**
     * Get numCommande
     *
     * @return string
     */
    public function getNumCommande()
    {
        return $this->numCommande;
    }

    /**
     * Set numJob
     *
     * @param string $numJob
     *
     * @return PfEtiquettes
     */
    public function setNumJob($numJob)
    {
        $this->numJob = $numJob;

        return $this;
    }

    /**
     * Get numJob
     *
     * @return string
     */
    public function getNumJob()
    {
        return $this->numJob;
    }

    /**
     * Set numContrat
     *
     * @param string $numContrat
     *
     * @return PfEtiquettes
     */
    public function setNumContrat($numContrat)
    {
        $this->numContrat = $numContrat;

        return $this;
    }

    /**
     * Get numContrat
     *
     * @return string
     */
    public function getNumContrat()
    {
        return $this->numContrat;
    }

    /**
     * Set raisonSociale
     *
     * @param string $raisonSociale
     *
     * @return PfEtiquettes
     */
    public function setRaisonSociale($raisonSociale)
    {
        $this->raisonSociale = $raisonSociale;

        return $this;
    }

    /**
     * Get raisonSociale
     *
     * @return string
     */
    public function getRaisonSociale()
    {
        return $this->raisonSociale;
    }

    /**
     * Set typeContrat
     *
     * @param string $typeContrat
     *
     * @return PfEtiquettes
     */
    public function setTypeContrat($typeContrat)
    {
        $this->typeContrat = $typeContrat;

        return $this;
    }

    /**
     * Get typeContrat
     *
     * @return string
     */
    public function getTypeContrat()
    {
        return $this->typeContrat;
    }

    /**
     * Set poids
     *
     * @param string $poids
     *
     * @return PfEtiquettes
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
     * Set nbExemple
     *
     * @param string $nbExemple
     *
     * @return PfEtiquettes
     */
    public function setNbExemple($nbExemple)
    {
        $this->nbExemple = $nbExemple;

        return $this;
    }

    /**
     * Get nbExemple
     *
     * @return string
     */
    public function getNbExemple()
    {
        return $this->nbExemple;
    }

    /**
     * Set orderetq
     *
     * @param integer $orderetq
     *
     * @return PfEtiquettes
     */
    public function setOrderetq($orderetq)
    {
        $this->orderetq = $orderetq;

        return $this;
    }

    /**
     * Get orderetq
     *
     * @return integer
     */
    public function getOrderetq()
    {
        return $this->orderetq;
    }

    /**
     * Set messageCompagne
     *
     * @param string $messageCompagne
     *
     * @return PfEtiquettes
     */
    public function setMessageCompagne($messageCompagne)
    {
        $this->messageCompagne = $messageCompagne;

        return $this;
    }

    /**
     * Get messageCompagne
     *
     * @return string
     */
    public function getMessageCompagne()
    {
        return $this->messageCompagne;
    }

    /**
     * Set quantite
     *
     * @param string $quantite
     *
     * @return PfEtiquettes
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
     * Set quantiteex
     *
     * @param string $quantiteex
     *
     * @return PfEtiquettes
     */
    public function setQuantiteex($quantiteex)
    {
        $this->quantiteex = $quantiteex;

        return $this;
    }

    /**
     * Get quantiteex
     *
     * @return string
     */
    public function getQuantiteex()
    {
        return $this->quantiteex;
    }

    /**
     * Set etiqExp
     *
     * @param string $etiqExp
     *
     * @return PfEtiquettes
     */
    public function setEtiqExp($etiqExp)
    {
        $this->etiqExp = $etiqExp;

        return $this;
    }

    /**
     * Get etiqExp
     *
     * @return string
     */
    public function getEtiqExp()
    {
        return $this->etiqExp;
    }

    /**
     * Set etiqImp
     *
     * @param boolean $etiqImp
     *
     * @return PfEtiquettes
     */
    public function setEtiqImp($etiqImp)
    {
        $this->etiqImp = $etiqImp;

        return $this;
    }

    /**
     * Get etiqImp
     *
     * @return boolean
     */
    public function getEtiqImp()
    {
        return $this->etiqImp;
    }

    /**
     * Set idAmalgame
     *
     * @param string $idAmalgame
     *
     * @return PfEtiquettes
     */
    public function setIdAmalgame($idAmalgame)
    {
        $this->idAmalgame = $idAmalgame;

        return $this;
    }

    /**
     * Get idAmalgame
     *
     * @return string
     */
    public function getIdAmalgame()
    {
        return $this->idAmalgame;
    }

    /**
     * Set produit
     *
     * @param string $produit
     *
     * @return PfEtiquettes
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
     * Set flux
     *
     * @param string $flux
     *
     * @return PfEtiquettes
     */
    public function setFlux($flux)
    {
        $this->flux = $flux;

        return $this;
    }

    /**
     * Get flux
     *
     * @return string
     */
    public function getFlux()
    {
        return $this->flux;
    }

    /**
     * Set format
     *
     * @param string $format
     *
     * @return PfEtiquettes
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
     * Set profil
     *
     * @param string $profil
     *
     * @return PfEtiquettes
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
     * Set nbExempleTotal
     *
     * @param string $nbExempleTotal
     *
     * @return PfEtiquettes
     */
    public function setNbExempleTotal($nbExempleTotal)
    {
        $this->nbExempleTotal = $nbExempleTotal;

        return $this;
    }

    /**
     * Get nbExempleTotal
     *
     * @return string
     */
    public function getNbExempleTotal()
    {
        return $this->nbExempleTotal;
    }
}
