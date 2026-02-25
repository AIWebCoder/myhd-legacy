<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * RCustomerDunningParams
 *
 * @ORM\Table(name="r_customer_dunning_params", indexes={@ORM\Index(name="fk_r_customer_dunning_params_r_parametres1_idx", columns={"idfk_params"}), @ORM\Index(name="idfk_customer", columns={"idfk_customer"})})
 * @ORM\Entity
 */
class RCustomerDunningParams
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
     * @var \Admin\Entity\RParametres
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\RParametres")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idfk_params", referencedColumnName="id")
     * })
     */
    private $idfkParams;

    /**
     * @var \Admin\Entity\Customer
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\Customer")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idfk_customer", referencedColumnName="idCustomer")
     * })
     */
    private $idfkCustomer;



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
     * Set idfkParams
     *
     * @param \Admin\Entity\RParametres $idfkParams
     *
     * @return RCustomerDunningParams
     */
    public function setIdfkParams(\Admin\Entity\RParametres $idfkParams = null)
    {
        $this->idfkParams = $idfkParams;

        return $this;
    }

    /**
     * Get idfkParams
     *
     * @return \Admin\Entity\RParametres
     */
    public function getIdfkParams()
    {
        return $this->idfkParams;
    }

    /**
     * Set idfkCustomer
     *
     * @param \Admin\Entity\Customer $idfkCustomer
     *
     * @return RCustomerDunningParams
     */
    public function setIdfkCustomer(\Admin\Entity\Customer $idfkCustomer = null)
    {
        $this->idfkCustomer = $idfkCustomer;

        return $this;
    }

    /**
     * Get idfkCustomer
     *
     * @return \Admin\Entity\Customer
     */
    public function getIdfkCustomer()
    {
        return $this->idfkCustomer;
    }
}
