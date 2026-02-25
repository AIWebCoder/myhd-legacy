<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * RfqProductElementPrint
 *
 * @ORM\Table(name="rfq_product_element_print", indexes={@ORM\Index(name="fk_product_element_print_print1_idx", columns={"idFkprint"}), @ORM\Index(name="fk_product_element_print_product_quote_element1_idx", columns={"idFkRfqProductElement"})})
 * @ORM\Entity
 */
class RfqProductElementPrint
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idproduct_element_print", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idproductElementPrint;

    /**
     * @var boolean
     *
     * @ORM\Column(name="selected", type="boolean", nullable=true)
     */
    private $selected;

    /**
     * @var boolean
     *
     * @ORM\Column(name="displayType", type="boolean", nullable=true)
     */
    private $displaytype;

    /**
     * @var boolean
     *
     * @ORM\Column(name="enabled", type="boolean", nullable=true)
     */
    private $enabled;

    /**
     * @var \Admin\Entity\RfqPrint
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\RfqPrint")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idFkprint", referencedColumnName="idprint")
     * })
     */
    private $idfkprint;

    /**
     * @var \Admin\Entity\RfqProductElement
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\RfqProductElement")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idFkRfqProductElement", referencedColumnName="idProductElement")
     * })
     */
    private $idfkrfqproductelement;



    /**
     * Get idproductElementPrint
     *
     * @return integer
     */
    public function getIdproductElementPrint()
    {
        return $this->idproductElementPrint;
    }

    /**
     * Set selected
     *
     * @param boolean $selected
     *
     * @return RfqProductElementPrint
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
     * Set displaytype
     *
     * @param boolean $displaytype
     *
     * @return RfqProductElementPrint
     */
    public function setDisplaytype($displaytype)
    {
        $this->displaytype = $displaytype;

        return $this;
    }

    /**
     * Get displaytype
     *
     * @return boolean
     */
    public function getDisplaytype()
    {
        return $this->displaytype;
    }

    /**
     * Set enabled
     *
     * @param boolean $enabled
     *
     * @return RfqProductElementPrint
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
     * Set idfkprint
     *
     * @param \Admin\Entity\RfqPrint $idfkprint
     *
     * @return RfqProductElementPrint
     */
    public function setIdfkprint(\Admin\Entity\RfqPrint $idfkprint = null)
    {
        $this->idfkprint = $idfkprint;

        return $this;
    }

    /**
     * Get idfkprint
     *
     * @return \Admin\Entity\RfqPrint
     */
    public function getIdfkprint()
    {
        return $this->idfkprint;
    }

    /**
     * Set idfkrfqproductelement
     *
     * @param \Admin\Entity\RfqProductElement $idfkrfqproductelement
     *
     * @return RfqProductElementPrint
     */
    public function setIdfkrfqproductelement(\Admin\Entity\RfqProductElement $idfkrfqproductelement = null)
    {
        $this->idfkrfqproductelement = $idfkrfqproductelement;

        return $this;
    }

    /**
     * Get idfkrfqproductelement
     *
     * @return \Admin\Entity\RfqProductElement
     */
    public function getIdfkrfqproductelement()
    {
        return $this->idfkrfqproductelement;
    }
}
