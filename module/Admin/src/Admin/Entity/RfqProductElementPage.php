<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * RfqProductElementPage
 *
 * @ORM\Table(name="rfq_product_element_page", indexes={@ORM\Index(name="idFkProductElement", columns={"idFkProductElement"}), @ORM\Index(name="idFKRfqpage", columns={"idFKRfqpage"})})
 * @ORM\Entity
 */
class RfqProductElementPage
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idproduct_element_page", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idproductElementPage;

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
     * @var \Admin\Entity\RfqPage
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\RfqPage")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idFKRfqpage", referencedColumnName="idpage")
     * })
     */
    private $idfkrfqpage;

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
     * Get idproductElementPage
     *
     * @return integer
     */
    public function getIdproductElementPage()
    {
        return $this->idproductElementPage;
    }

    /**
     * Set selected
     *
     * @param boolean $selected
     *
     * @return RfqProductElementPage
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
     * @return RfqProductElementPage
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
     * Set idfkrfqpage
     *
     * @param \Admin\Entity\RfqPage $idfkrfqpage
     *
     * @return RfqProductElementPage
     */
    public function setIdfkrfqpage(\Admin\Entity\RfqPage $idfkrfqpage = null)
    {
        $this->idfkrfqpage = $idfkrfqpage;

        return $this;
    }

    /**
     * Get idfkrfqpage
     *
     * @return \Admin\Entity\RfqPage
     */
    public function getIdfkrfqpage()
    {
        return $this->idfkrfqpage;
    }

    /**
     * Set idfkproductelement
     *
     * @param \Admin\Entity\RfqProductElement $idfkproductelement
     *
     * @return RfqProductElementPage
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
