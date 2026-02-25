<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * PZoneStock
 *
 * @ORM\Table(name="p_zone_stock", indexes={@ORM\Index(name="fk_p_zone_stock_p_stock1_idx", columns={"id_stock"})})
 * @ORM\Entity
 */
class PZoneStock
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
     * @ORM\Column(name="produit", type="string", length=245, nullable=true)
     */
    private $produit;

    /**
     * @var integer
     *
     * @ORM\Column(name="quantite", type="integer", nullable=true)
     */
    private $quantite;

    /**
     * @var string
     *
     * @ORM\Column(name="zone", type="string", length=245, nullable=true)
     */
    private $zone;

    /**
     * @var \Admin\Entity\PStock
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\PStock")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_stock", referencedColumnName="id")
     * })
     */
    private $idStock;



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
     * Set produit
     *
     * @param string $produit
     *
     * @return PZoneStock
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
     * Set quantite
     *
     * @param integer $quantite
     *
     * @return PZoneStock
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
     * Set zone
     *
     * @param string $zone
     *
     * @return PZoneStock
     */
    public function setZone($zone)
    {
        $this->zone = $zone;

        return $this;
    }

    /**
     * Get zone
     *
     * @return string
     */
    public function getZone()
    {
        return $this->zone;
    }

    /**
     * Set idStock
     *
     * @param \Admin\Entity\PStock $idStock
     *
     * @return PZoneStock
     */
    public function setIdStock(\Admin\Entity\PStock $idStock = null)
    {
        $this->idStock = $idStock;

        return $this;
    }

    /**
     * Get idStock
     *
     * @return \Admin\Entity\PStock
     */
    public function getIdStock()
    {
        return $this->idStock;
    }
}
