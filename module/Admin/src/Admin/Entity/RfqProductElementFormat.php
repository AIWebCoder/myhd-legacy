<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * RfqProductElementFormat
 *
 * @ORM\Table(name="rfq_product_element_format", indexes={@ORM\Index(name="fk_product_element_format_product_quote_element1_idx", columns={"idFkProductElement"}), @ORM\Index(name="fk_product_element_format_product_quote_element_format1_idx", columns={"idFKRfqformat"})})
 * @ORM\Entity
 */
class RfqProductElementFormat
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idproduct_element_format", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idproductElementFormat;

    /**
     * @var boolean
     *
     * @ORM\Column(name="selected", type="boolean", nullable=true)
     */
    private $selected;

    /**
     * @var boolean
     *
     * @ORM\Column(name="enabled", type="boolean", nullable=true)
     */
    private $enabled;

    /**
     * @var integer
     *
     * @ORM\Column(name="orderConfigFormat", type="bigint", nullable=true)
     */
    private $orderconfigformat;

    /**
     * @var \Admin\Entity\RfqProductElement
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\RfqProductElement")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idFkProductElement", referencedColumnName="idProductElement")
     * })
     */
    private $idfkproductelement;

    /**
     * @var \Admin\Entity\RfqFormat
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\RfqFormat")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idFKRfqformat", referencedColumnName="idformat")
     * })
     */
    private $idfkrfqformat;



    /**
     * Get idproductElementFormat
     *
     * @return integer
     */
    public function getIdproductElementFormat()
    {
        return $this->idproductElementFormat;
    }

    /**
     * Set selected
     *
     * @param boolean $selected
     *
     * @return RfqProductElementFormat
     */
    public function setSelected($selected)
    {
        $this->selected = $selected;

        return $this;
    }

    /**
     * Get selected
     *
     * @return boolean
     */
    public function getSelected()
    {
        return $this->selected;
    }

    /**
     * Set enabled
     *
     * @param boolean $enabled
     *
     * @return RfqProductElementFormat
     */
    public function setEnabled($enabled)
    {
        $this->enabled = $enabled;

        return $this;
    }

    /**
     * Get enabled
     *
     * @return boolean
     */
    public function getEnabled()
    {
        return $this->enabled;
    }

    /**
     * Set orderconfigformat
     *
     * @param integer $orderconfigformat
     *
     * @return RfqProductElementFormat
     */
    public function setOrderconfigformat($orderconfigformat)
    {
        $this->orderconfigformat = $orderconfigformat;

        return $this;
    }

    /**
     * Get orderconfigformat
     *
     * @return integer
     */
    public function getOrderconfigformat()
    {
        return $this->orderconfigformat;
    }

    /**
     * Set idfkproductelement
     *
     * @param \Admin\Entity\RfqProductElement $idfkproductelement
     *
     * @return RfqProductElementFormat
     */
    public function setIdfkproductelement(\Admin\Entity\RfqProductElement $idfkproductelement = null)
    {
        $this->idfkproductelement = $idfkproductelement;

        return $this;
    }

    /**
     * Get idfkproductelement
     *
     * @return \Admin\Entity\RfqProductElement
     */
    public function getIdfkproductelement()
    {
        return $this->idfkproductelement;
    }

    /**
     * Set idfkrfqformat
     *
     * @param \Admin\Entity\RfqFormat $idfkrfqformat
     *
     * @return RfqProductElementFormat
     */
    public function setIdfkrfqformat(\Admin\Entity\RfqFormat $idfkrfqformat = null)
    {
        $this->idfkrfqformat = $idfkrfqformat;

        return $this;
    }

    /**
     * Get idfkrfqformat
     *
     * @return \Admin\Entity\RfqFormat
     */
    public function getIdfkrfqformat()
    {
        return $this->idfkrfqformat;
    }
}
