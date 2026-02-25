<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * RfqProductElementPaper
 *
 * @ORM\Table(name="rfq_product_element_paper", indexes={@ORM\Index(name="fk_product_element_paper_product_quote_element1_idx", columns={"idFkProductElement"}), @ORM\Index(name="fk_product_element_paper_paper1_idx", columns={"idFkRfqPaper"})})
 * @ORM\Entity
 */
class RfqProductElementPaper
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idproduct_element_paper", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idproductElementPaper;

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
     * @var integer
     *
     * @ORM\Column(name="orderConfigPaper", type="bigint", nullable=true)
     */
    private $orderconfigpaper;

    /**
     * @var \Admin\Entity\RfqPaper
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\RfqPaper")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idFkRfqPaper", referencedColumnName="idPaper")
     * })
     */
    private $idfkrfqpaper;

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
     * Get idproductElementPaper
     *
     * @return integer
     */
    public function getIdproductElementPaper()
    {
        return $this->idproductElementPaper;
    }

    /**
     * Set selected
     *
     * @param boolean $selected
     *
     * @return RfqProductElementPaper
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
     * @return RfqProductElementPaper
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
     * @return RfqProductElementPaper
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
     * Set orderconfigpaper
     *
     * @param integer $orderconfigpaper
     *
     * @return RfqProductElementPaper
     */
    public function setOrderconfigpaper($orderconfigpaper)
    {
        $this->orderconfigpaper = $orderconfigpaper;

        return $this;
    }

    /**
     * Get orderconfigpaper
     *
     * @return integer
     */
    public function getOrderconfigpaper()
    {
        return $this->orderconfigpaper;
    }

    /**
     * Set idfkrfqpaper
     *
     * @param \Admin\Entity\RfqPaper $idfkrfqpaper
     *
     * @return RfqProductElementPaper
     */
    public function setIdfkrfqpaper(\Admin\Entity\RfqPaper $idfkrfqpaper = null)
    {
        $this->idfkrfqpaper = $idfkrfqpaper;

        return $this;
    }

    /**
     * Get idfkrfqpaper
     *
     * @return \Admin\Entity\RfqPaper
     */
    public function getIdfkrfqpaper()
    {
        return $this->idfkrfqpaper;
    }

    /**
     * Set idfkproductelement
     *
     * @param \Admin\Entity\RfqProductElement $idfkproductelement
     *
     * @return RfqProductElementPaper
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
}
