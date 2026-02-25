<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * RfqProductQuantity
 *
 * @ORM\Table(name="rfq_product_quantity")
 * @ORM\Entity
 */
class RfqProductQuantity
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idQuantity", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idquantity;

    /**
     * @var string
     *
     * @ORM\Column(name="labelQuantity", type="string", length=255, nullable=false)
     */
    private $labelquantity;



    /**
     * Get idquantity
     *
     * @return integer
     */
    public function getIdquantity()
    {
        return $this->idquantity;
    }

    /**
     * Set labelquantity
     *
     * @param string $labelquantity
     *
     * @return RfqProductQuantity
     */
    public function setLabelquantity($labelquantity)
    {
        $this->labelquantity = $labelquantity;

        return $this;
    }

    /**
     * Get labelquantity
     *
     * @return string
     */
    public function getLabelquantity()
    {
        return $this->labelquantity;
    }
}
