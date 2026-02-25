<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * HdTypeRefusQuote
 *
 * @ORM\Table(name="hd_type_refus_quote")
 * @ORM\Entity
 */
class HdTypeRefusQuote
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
     * @ORM\Column(name="code", type="string", length=255, nullable=true)
     */
    private $code;

    /**
     * @var string
     *
     * @ORM\Column(name="label", type="string", length=255, nullable=true)
     */
    private $label;

    /**
     * @var integer
     *
     * @ORM\Column(name="orderShow", type="integer", nullable=true)
     */
    private $ordershow;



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
     * Set code
     *
     * @param string $code
     *
     * @return HdTypeRefusQuote
     */
    public function setCode($code)
    {
        $this->code = $code;

        return $this;
    }

    /**
     * Get code
     *
     * @return string
     */
    public function getCode()
    {
        return $this->code;
    }

    /**
     * Set label
     *
     * @param string $label
     *
     * @return HdTypeRefusQuote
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

    /**
     * Set ordershow
     *
     * @param integer $ordershow
     *
     * @return HdTypeRefusQuote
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
}
