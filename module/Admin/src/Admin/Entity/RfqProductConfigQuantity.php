<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * RfqProductConfigQuantity
 *
 * @ORM\Table(name="rfq_product_config_quantity", indexes={@ORM\Index(name="idFkProduct", columns={"idFkProduct"}), @ORM\Index(name="idFkQuantity", columns={"idFkQuantity"})})
 * @ORM\Entity
 */
class RfqProductConfigQuantity
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idProductConfigQuantity", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idproductconfigquantity;

    /**
     * @var \Admin\Entity\RfqProduct
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\RfqProduct")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idFkProduct", referencedColumnName="idProduct")
     * })
     */
    private $idfkproduct;

    /**
     * @var \Admin\Entity\RfqProductQuantity
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\RfqProductQuantity")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idFkQuantity", referencedColumnName="idQuantity")
     * })
     */
    private $idfkquantity;



    /**
     * Get idproductconfigquantity
     *
     * @return integer
     */
    public function getIdproductconfigquantity()
    {
        return $this->idproductconfigquantity;
    }

    /**
     * Set idfkproduct
     *
     * @param \Admin\Entity\RfqProduct $idfkproduct
     *
     * @return RfqProductConfigQuantity
     */
    public function setIdfkproduct(\Admin\Entity\RfqProduct $idfkproduct = null)
    {
        $this->idfkproduct = $idfkproduct;

        return $this;
    }

    /**
     * Get idfkproduct
     *
     * @return \Admin\Entity\RfqProduct
     */
    public function getIdfkproduct()
    {
        return $this->idfkproduct;
    }

    /**
     * Set idfkquantity
     *
     * @param \Admin\Entity\RfqProductQuantity $idfkquantity
     *
     * @return RfqProductConfigQuantity
     */
    public function setIdfkquantity(\Admin\Entity\RfqProductQuantity $idfkquantity = null)
    {
        $this->idfkquantity = $idfkquantity;

        return $this;
    }

    /**
     * Get idfkquantity
     *
     * @return \Admin\Entity\RfqProductQuantity
     */
    public function getIdfkquantity()
    {
        return $this->idfkquantity;
    }
}
