<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * HdCustomerOptions
 *
 * @ORM\Table(name="hd_customer_options")
 * @ORM\Entity
 */
class HdCustomerOptions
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
     * @var string
     *
     * @ORM\Column(name="typeOption", type="string", length=45, nullable=false)
     */
    private $typeoption;

    /**
     * @var integer
     *
     * @ORM\Column(name="orderShow", type="integer", nullable=false)
     */
    private $ordershow = '0';

    /**
     * @var string
     *
     * @ORM\Column(name="codeOption", type="string", length=45, nullable=true)
     */
    private $codeoption;

    /**
     * @var string
     *
     * @ORM\Column(name="valeurOption", type="text", length=65535, nullable=true)
     */
    private $valeuroption;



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
     * Set typeoption
     *
     * @param string $typeoption
     *
     * @return HdCustomerOptions
     */
    public function setTypeoption($typeoption)
    {
        $this->typeoption = $typeoption;

        return $this;
    }

    /**
     * Get typeoption
     *
     * @return string
     */
    public function getTypeoption()
    {
        return $this->typeoption;
    }

    /**
     * Set ordershow
     *
     * @param integer $ordershow
     *
     * @return HdCustomerOptions
     */
    public function setOrdershow($ordershow)
    {
        $this->ordershow = $ordershow;

        return $this;
    }

    /**
     * Get ordershow
     *
     * @return integer
     */
    public function getOrdershow()
    {
        return $this->ordershow;
    }

    /**
     * Set codeoption
     *
     * @param string $codeoption
     *
     * @return HdCustomerOptions
     */
    public function setCodeoption($codeoption)
    {
        $this->codeoption = $codeoption;

        return $this;
    }

    /**
     * Get codeoption
     *
     * @return string
     */
    public function getCodeoption()
    {
        return $this->codeoption;
    }

    /**
     * Set valeuroption
     *
     * @param string $valeuroption
     *
     * @return HdCustomerOptions
     */
    public function setValeuroption($valeuroption)
    {
        $this->valeuroption = $valeuroption;

        return $this;
    }

    /**
     * Get valeuroption
     *
     * @return string
     */
    public function getValeuroption()
    {
        return $this->valeuroption;
    }
}
