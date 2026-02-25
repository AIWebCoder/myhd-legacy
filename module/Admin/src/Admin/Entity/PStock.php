<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * PStock
 *
 * @ORM\Table(name="p_stock")
 * @ORM\Entity
 */
class PStock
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
     * @var integer
     *
     * @ORM\Column(name="quantite", type="integer", nullable=true)
     */
    private $quantite;

    /**
     * @var string
     *
     * @ORM\Column(name="produit", type="string", length=245, nullable=true)
     */
    private $produit;

    /**
     * @var integer
     *
     * @ORM\Column(name="seuil", type="integer", nullable=true)
     */
    private $seuil;

    /**
     * @var integer
     *
     * @ORM\Column(name="qte_affectee", type="integer", nullable=true)
     */
    private $qteAffectee;

    /**
     * @var integer
     *
     * @ORM\Column(name="qte_non_affectee", type="integer", nullable=true)
     */
    private $qteNonAffectee;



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
     * Set quantite
     *
     * @param integer $quantite
     *
     * @return PStock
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
     * Set produit
     *
     * @param string $produit
     *
     * @return PStock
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
     * Set seuil
     *
     * @param integer $seuil
     *
     * @return PStock
     */
    public function setSeuil($seuil)
    {
        $this->seuil = $seuil;

        return $this;
    }

    /**
     * Get seuil
     *
     * @return integer
     */
    public function getSeuil()
    {
        return $this->seuil;
    }

    /**
     * Set qteAffectee
     *
     * @param integer $qteAffectee
     *
     * @return PStock
     */
    public function setQteAffectee($qteAffectee)
    {
        $this->qteAffectee = $qteAffectee;

        return $this;
    }

    /**
     * Get qteAffectee
     *
     * @return integer
     */
    public function getQteAffectee()
    {
        return $this->qteAffectee;
    }

    /**
     * Set qteNonAffectee
     *
     * @param integer $qteNonAffectee
     *
     * @return PStock
     */
    public function setQteNonAffectee($qteNonAffectee)
    {
        $this->qteNonAffectee = $qteNonAffectee;

        return $this;
    }

    /**
     * Get qteNonAffectee
     *
     * @return integer
     */
    public function getQteNonAffectee()
    {
        return $this->qteNonAffectee;
    }
}
