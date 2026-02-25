<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * RfqPackinginfo
 *
 * @ORM\Table(name="rfq_packinginfo", indexes={@ORM\Index(name="fk_packingInfo_packingType1_idx", columns={"idRfqPackingType"}), @ORM\Index(name="fk_packingInfo_product_quote1_idx", columns={"idFkRfqProduct"})})
 * @ORM\Entity
 */
class RfqPackinginfo
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idPackingInfo", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idpackinginfo;

    /**
     * @var boolean
     *
     * @ORM\Column(name="selectedPackingInfo", type="boolean", nullable=false)
     */
    private $selectedpackinginfo;

    /**
     * @var boolean
     *
     * @ORM\Column(name="enabledPackingInfo", type="boolean", nullable=false)
     */
    private $enabledpackinginfo;

    /**
     * @var \Admin\Entity\RfqPackingtype
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\RfqPackingtype")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idRfqPackingType", referencedColumnName="idPackingType")
     * })
     */
    private $idrfqpackingtype;

    /**
     * @var \Admin\Entity\RfqProduct
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\RfqProduct")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idFkRfqProduct", referencedColumnName="idProduct")
     * })
     */
    private $idfkrfqproduct;



    /**
     * Get idpackinginfo
     *
     * @return integer
     */
    public function getIdpackinginfo()
    {
        return $this->idpackinginfo;
    }

    /**
     * Set selectedpackinginfo
     *
     * @param boolean $selectedpackinginfo
     *
     * @return RfqPackinginfo
     */
    public function setSelectedpackinginfo($selectedpackinginfo)
    {
        $this->selectedpackinginfo = $selectedpackinginfo;

        return $this;
    }

    /**
     * Get selectedpackinginfo
     *
     * @return boolean
     */
    public function getSelectedpackinginfo()
    {
        return $this->selectedpackinginfo;
    }

    /**
     * Set enabledpackinginfo
     *
     * @param boolean $enabledpackinginfo
     *
     * @return RfqPackinginfo
     */
    public function setEnabledpackinginfo($enabledpackinginfo)
    {
        $this->enabledpackinginfo = $enabledpackinginfo;

        return $this;
    }

    /**
     * Get enabledpackinginfo
     *
     * @return boolean
     */
    public function getEnabledpackinginfo()
    {
        return $this->enabledpackinginfo;
    }

    /**
     * Set idrfqpackingtype
     *
     * @param \Admin\Entity\RfqPackingtype $idrfqpackingtype
     *
     * @return RfqPackinginfo
     */
    public function setIdrfqpackingtype(\Admin\Entity\RfqPackingtype $idrfqpackingtype = null)
    {
        $this->idrfqpackingtype = $idrfqpackingtype;

        return $this;
    }

    /**
     * Get idrfqpackingtype
     *
     * @return \Admin\Entity\RfqPackingtype
     */
    public function getIdrfqpackingtype()
    {
        return $this->idrfqpackingtype;
    }

    /**
     * Set idfkrfqproduct
     *
     * @param \Admin\Entity\RfqProduct $idfkrfqproduct
     *
     * @return RfqPackinginfo
     */
    public function setIdfkrfqproduct(\Admin\Entity\RfqProduct $idfkrfqproduct = null)
    {
        $this->idfkrfqproduct = $idfkrfqproduct;

        return $this;
    }

    /**
     * Get idfkrfqproduct
     *
     * @return \Admin\Entity\RfqProduct
     */
    public function getIdfkrfqproduct()
    {
        return $this->idfkrfqproduct;
    }
}
