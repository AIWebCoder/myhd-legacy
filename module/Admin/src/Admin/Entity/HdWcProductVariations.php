<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * HdWcProductVariations
 *
 * @ORM\Table(name="hd_wc_product_variations")
 * @ORM\Entity
 */
class HdWcProductVariations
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
     * @ORM\Column(name="wc_id_product", type="bigint", nullable=false)
     */
    private $wcIdProduct;

    /**
     * @var string
     *
     * @ORM\Column(name="wc_name_product", type="string", length=255, nullable=true)
     */
    private $wcNameProduct;

    /**
     * @var integer
     *
     * @ORM\Column(name="quantity", type="bigint", nullable=false)
     */
    private $quantity;

    /**
     * @var string
     *
     * @ORM\Column(name="pa", type="decimal", precision=10, scale=2, nullable=false)
     */
    private $pa;

    /**
     * @var string
     *
     * @ORM\Column(name="pae", type="decimal", precision=10, scale=2, nullable=false)
     */
    private $pae;

    /**
     * @var integer
     *
     * @ORM\Column(name="currency_id", type="integer", nullable=false)
     */
    private $currencyId;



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
     * Set wcIdProduct
     *
     * @param integer $wcIdProduct
     *
     * @return HdWcProductVariations
     */
    public function setWcIdProduct($wcIdProduct)
    {
        $this->wcIdProduct = $wcIdProduct;

        return $this;
    }

    /**
     * Get wcIdProduct
     *
     * @return integer
     */
    public function getWcIdProduct()
    {
        return $this->wcIdProduct;
    }

    /**
     * Set wcNameProduct
     *
     * @param string $wcNameProduct
     *
     * @return HdWcProductVariations
     */
    public function setWcNameProduct($wcNameProduct)
    {
        $this->wcNameProduct = $wcNameProduct;

        return $this;
    }

    /**
     * Get wcNameProduct
     *
     * @return string
     */
    public function getWcNameProduct()
    {
        return $this->wcNameProduct;
    }

    /**
     * Set quantity
     *
     * @param integer $quantity
     *
     * @return HdWcProductVariations
     */
    public function setQuantity($quantity)
    {
        $this->quantity = $quantity;

        return $this;
    }

    /**
     * Get quantity
     *
     * @return integer
     */
    public function getQuantity()
    {
        return $this->quantity;
    }

    /**
     * Set pa
     *
     * @param string $pa
     *
     * @return HdWcProductVariations
     */
    public function setPa($pa)
    {
        $this->pa = $pa;

        return $this;
    }

    /**
     * Get pa
     *
     * @return string
     */
    public function getPa()
    {
        return $this->pa;
    }

    /**
     * Set pae
     *
     * @param string $pae
     *
     * @return HdWcProductVariations
     */
    public function setPae($pae)
    {
        $this->pae = $pae;

        return $this;
    }

    /**
     * Get pae
     *
     * @return string
     */
    public function getPae()
    {
        return $this->pae;
    }

    /**
     * Set currencyId
     *
     * @param integer $currencyId
     *
     * @return HdWcProductVariations
     */
    public function setCurrencyId($currencyId)
    {
        $this->currencyId = $currencyId;

        return $this;
    }

    /**
     * Get currencyId
     *
     * @return integer
     */
    public function getCurrencyId()
    {
        return $this->currencyId;
    }
}
