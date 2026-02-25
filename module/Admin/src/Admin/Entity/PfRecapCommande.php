<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * PfRecapCommande
 *
 * @ORM\Table(name="pf_recap_commande")
 * @ORM\Entity
 */
class PfRecapCommande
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
     * @ORM\Column(name="idcommande", type="string", length=254, nullable=true)
     */
    private $idcommande;

    /**
     * @var string
     *
     * @ORM\Column(name="idjob", type="string", length=254, nullable=true)
     */
    private $idjob;

    /**
     * @var string
     *
     * @ORM\Column(name="produit", type="string", length=254, nullable=true)
     */
    private $produit;

    /**
     * @var string
     *
     * @ORM\Column(name="flux", type="string", length=254, nullable=true)
     */
    private $flux;

    /**
     * @var string
     *
     * @ORM\Column(name="amalgame", type="string", length=254, nullable=true)
     */
    private $amalgame;

    /**
     * @var string
     *
     * @ORM\Column(name="format", type="string", length=254, nullable=true)
     */
    private $format;

    /**
     * @var string
     *
     * @ORM\Column(name="traiter", type="string", length=254, nullable=true)
     */
    private $traiter;

    /**
     * @var string
     *
     * @ORM\Column(name="profil", type="string", length=255, nullable=true)
     */
    private $profil;

    /**
     * @var string
     *
     * @ORM\Column(name="quantite", type="string", length=255, nullable=true)
     */
    private $quantite;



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
     * Set idcommande
     *
     * @param string $idcommande
     *
     * @return PfRecapCommande
     */
    public function setIdcommande($idcommande)
    {
        $this->idcommande = $idcommande;

        return $this;
    }

    /**
     * Get idcommande
     *
     * @return string
     */
    public function getIdcommande()
    {
        return $this->idcommande;
    }

    /**
     * Set idjob
     *
     * @param string $idjob
     *
     * @return PfRecapCommande
     */
    public function setIdjob($idjob)
    {
        $this->idjob = $idjob;

        return $this;
    }

    /**
     * Get idjob
     *
     * @return string
     */
    public function getIdjob()
    {
        return $this->idjob;
    }

    /**
     * Set produit
     *
     * @param string $produit
     *
     * @return PfRecapCommande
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
     * @return PfRecapCommande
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
     * Set amalgame
     *
     * @param string $amalgame
     *
     * @return PfRecapCommande
     */
    public function setAmalgame($amalgame)
    {
        $this->amalgame = $amalgame;

        return $this;
    }

    /**
     * Get amalgame
     *
     * @return string
     */
    public function getAmalgame()
    {
        return $this->amalgame;
    }

    /**
     * Set format
     *
     * @param string $format
     *
     * @return PfRecapCommande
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
     * Set traiter
     *
     * @param string $traiter
     *
     * @return PfRecapCommande
     */
    public function setTraiter($traiter)
    {
        $this->traiter = $traiter;

        return $this;
    }

    /**
     * Get traiter
     *
     * @return string
     */
    public function getTraiter()
    {
        return $this->traiter;
    }

    /**
     * Set profil
     *
     * @param string $profil
     *
     * @return PfRecapCommande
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
     * Set quantite
     *
     * @param string $quantite
     *
     * @return PfRecapCommande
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
}
