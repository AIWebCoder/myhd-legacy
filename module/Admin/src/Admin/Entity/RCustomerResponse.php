<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * RCustomerResponse
 *
 * @ORM\Table(name="r_customer_response")
 * @ORM\Entity
 */
class RCustomerResponse
{
    /**
     * @var integer
     *
     * @ORM\Column(name="id_cr", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idCr;

    /**
     * @var string
     *
     * @ORM\Column(name="label", type="string", length=255, nullable=true)
     */
    private $label;



    /**
     * Get idCr
     *
     * @return integer
     */
    public function getIdCr()
    {
        return $this->idCr;
    }

    /**
     * Set label
     *
     * @param string $label
     *
     * @return RCustomerResponse
     */
    public function setLabel($label)
    {
        $this->label = $label;

        return $this;
    }

    /**
     * Get label
     *
     * @return string
     */
    public function getLabel()
    {
        return $this->label;
    }
}
