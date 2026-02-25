<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * RfqFamilyProduct
 *
 * @ORM\Table(name="rfq_family_product", indexes={@ORM\Index(name="fk_product_family_product_product_family1_idx", columns={"idFkFamily"}), @ORM\Index(name="fk_product_family_product_product_quote1_idx", columns={"idFkProduct"})})
 * @ORM\Entity
 */
class RfqFamilyProduct
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idFamily_product", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idfamilyProduct;

    /**
     * @var integer
     *
     * @ORM\Column(name="idFkFamily", type="bigint", nullable=true)
     */
    private $idfkfamily;

    /**
     * @var integer
     *
     * @ORM\Column(name="idFkProduct", type="bigint", nullable=false)
     */
    private $idfkproduct;



    /**
     * Get idfamilyProduct
     *
     * @return integer
     */
    public function getIdfamilyProduct()
    {
        return $this->idfamilyProduct;
    }

    /**
     * Set idfkfamily
     *
     * @param integer $idfkfamily
     *
     * @return RfqFamilyProduct
     */
    public function setIdfkfamily($idfkfamily)
    {
        $this->idfkfamily = $idfkfamily;

        return $this;
    }

    /**
     * Get idfkfamily
     *
     * @return integer
     */
    public function getIdfkfamily()
    {
        return $this->idfkfamily;
    }

    /**
     * Set idfkproduct
     *
     * @param integer $idfkproduct
     *
     * @return RfqFamilyProduct
     */
    public function setIdfkproduct($idfkproduct)
    {
        $this->idfkproduct = $idfkproduct;

        return $this;
    }

    /**
     * Get idfkproduct
     *
     * @return integer
     */
    public function getIdfkproduct()
    {
        return $this->idfkproduct;
    }
}
